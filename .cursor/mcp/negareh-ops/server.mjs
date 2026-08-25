import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import dotenv from "dotenv";
import * as ftp from "basic-ftp";
import { StdioServerTransport } from "@modelcontextprotocol/sdk/server/stdio.js";
import { McpServer } from "@modelcontextprotocol/sdk/server/mcp.js";
import { z } from "zod";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const targetArg = process.argv.find((arg) => arg.startsWith("--target="));
const target = (targetArg ? targetArg.slice("--target=".length) : "negarehparsian").toLowerCase();
const targetFiles = {
	baminu: ".env.baminu",
	negarehparsian: ".env.local",
};

if (!Object.hasOwn(targetFiles, target)) {
	throw new Error("Unsupported target. Use baminu or negarehparsian.");
}

const secretsPath = path.resolve(__dirname, "../../secrets", targetFiles[target]);

if (fs.existsSync(secretsPath)) {
	dotenv.config({ path: secretsPath, override: true });
} else {
	throw new Error(`Missing credentials for target: ${target}`);
}

function requireEnv(name) {
	const value = process.env[name];
	if (!value) {
		throw new Error(`Missing required environment variable: ${name}. Configure ${secretsPath}.`);
	}
	return value;
}

function wpAuthHeader() {
	const username = requireEnv("WP_USERNAME");
	const password = requireEnv("WP_APP_PASSWORD").replace(/\s+/g, "");
	const token = Buffer.from(`${username}:${password}`, "utf8").toString("base64");
	return `Basic ${token}`;
}

function wpBaseUrl() {
	return requireEnv("WP_BASE_URL").replace(/\/+$/, "");
}

async function withFtpClient(fn) {
	const client = new ftp.Client(30000);
	client.ftp.verbose = false;
	try {
		await client.access({
			host: requireEnv("FTP_HOST"),
			port: Number(process.env.FTP_PORT || 21),
			user: requireEnv("FTP_USERNAME"),
			password: requireEnv("FTP_PASSWORD"),
			secure: String(process.env.FTP_SECURE || "false").toLowerCase() === "true",
		});
		const root = (process.env.FTP_REMOTE_ROOT || "public_html").replace(/^\/+|\/+$/g, "");
		if (root) {
			await client.cd("/");
			await client.cd(root);
		}
		return await fn(client, root);
	} finally {
		client.close();
	}
}

function normalizeRemotePath(input, root) {
	const cleaned = String(input || ".").replace(/\\/g, "/").replace(/^\/+/, "");
	if (!cleaned || cleaned === ".") {
		return ".";
	}
	if (root && cleaned.startsWith(`${root}/`)) {
		return cleaned.slice(root.length + 1);
	}
	return cleaned;
}

async function wpRequest(method, route, options = {}) {
	const base = wpBaseUrl();
	const url = route.startsWith("http") ? route : `${base}${route.startsWith("/") ? route : `/${route}`}`;
	const headers = {
		Authorization: wpAuthHeader(),
		Accept: "application/json",
		...(options.headers || {}),
	};
	if (options.body !== undefined) {
		headers["Content-Type"] = "application/json";
	}
	const response = await fetch(url, {
		method,
		headers,
		body: options.body !== undefined ? JSON.stringify(options.body) : undefined,
	});
	const text = await response.text();
	let data;
	try {
		data = text ? JSON.parse(text) : null;
	} catch {
		data = text;
	}
	return {
		ok: response.ok,
		status: response.status,
		statusText: response.statusText,
		url,
		data,
	};
}

const server = new McpServer({
	name: "negareh-ops",
	version: "1.0.0",
});

server.tool(
	"connection_status",
	"Test WordPress REST and FTP connectivity using project-local secrets.",
	{},
	async () => {
		const results = {
			wordpress: { ok: false },
			ftp: { ok: false },
		};

		try {
			const wp = await wpRequest("GET", "/wp-json/");
			results.wordpress = {
				ok: wp.ok,
				status: wp.status,
				name: wp.data?.name,
				url: wp.data?.url,
				namespaces: wp.data?.namespaces?.slice?.(0, 12),
			};
		} catch (error) {
			results.wordpress = { ok: false, error: error.message };
		}

		try {
			await withFtpClient(async (client, root) => {
				const listing = await client.list(".");
				results.ftp = {
					ok: true,
					root,
					sampleEntries: listing.slice(0, 8).map((entry) => ({
						name: entry.name,
						type: entry.isDirectory ? "dir" : "file",
						size: entry.size,
					})),
				};
			});
		} catch (error) {
			results.ftp = { ok: false, error: error.message };
		}

		return {
			content: [{ type: "text", text: JSON.stringify(results, null, 2) }],
		};
	},
);

server.tool(
	"ftp_list",
	"List files/directories on baminu.ir FTP under public_html.",
	{
		remotePath: z.string().optional().describe("Relative path under FTP_REMOTE_ROOT, e.g. wp-content/themes/enfold-child"),
	},
	async ({ remotePath }) => {
		const root = process.env.FTP_REMOTE_ROOT || "public_html";
		const target = normalizeRemotePath(remotePath, root);
		const listing = await withFtpClient(async (client) => {
			if (target !== ".") {
				await client.cd(target);
			}
			return client.list(".");
		});
		return {
			content: [{
				type: "text",
				text: JSON.stringify(
					listing.map((entry) => ({
						name: entry.name,
						type: entry.isDirectory ? "dir" : "file",
						size: entry.size,
						modifiedAt: entry.modifiedAt,
					})),
					null,
					2,
				),
			}],
		};
	},
);

server.tool(
	"ftp_read",
	"Read a text file from baminu.ir FTP (UTF-8).",
	{
		remotePath: z.string().describe("Relative file path under FTP_REMOTE_ROOT"),
		maxBytes: z.number().int().positive().optional().describe("Optional byte limit, default 512000"),
	},
	async ({ remotePath, maxBytes = 512000 }) => {
		const root = process.env.FTP_REMOTE_ROOT || "public_html";
		const target = normalizeRemotePath(remotePath, root);
		const content = await withFtpClient(async (client) => {
			const chunks = [];
			const writable = new (await import("node:stream")).Writable({
				write(chunk, _enc, cb) {
					chunks.push(chunk);
					if (Buffer.concat(chunks).length > maxBytes) {
						cb(new Error(`File exceeds maxBytes (${maxBytes})`));
						return;
					}
					cb();
				},
			});
			await client.downloadTo(writable, target);
			return Buffer.concat(chunks).toString("utf8");
		});
		return { content: [{ type: "text", text: content }] };
	},
);

server.tool(
	"ftp_write",
	"Write or replace a text file on baminu.ir FTP. Mutating tool: use only within an approved task/deployment scope; do not re-prompt per file once that scope is approved.",
	{
		remotePath: z.string().describe("Relative file path under FTP_REMOTE_ROOT"),
		content: z.string().describe("UTF-8 file contents"),
	},
	async ({ remotePath, content }) => {
		const root = process.env.FTP_REMOTE_ROOT || "public_html";
		const target = normalizeRemotePath(remotePath, root);
		await withFtpClient(async (client) => {
			const { Readable } = await import("node:stream");
			const stream = Readable.from([content], { encoding: "utf8" });
			await client.uploadFrom(stream, target);
		});
		return {
			content: [{ type: "text", text: JSON.stringify({ ok: true, remotePath: target }, null, 2) }],
		};
	},
);

server.tool(
	"wp_rest_get",
	"Authenticated GET against WordPress REST API on baminu.ir.",
	{
		route: z.string().describe("REST route, e.g. /wp-json/wp/v2/pages/24 or /wp-json/pc/v1"),
		query: z.record(z.string()).optional().describe("Optional query params"),
	},
	async ({ route, query }) => {
		const params = query ? `?${new URLSearchParams(query).toString()}` : "";
		const result = await wpRequest("GET", `${route}${params}`);
		return {
			content: [{ type: "text", text: JSON.stringify(result, null, 2) }],
		};
	},
);

server.tool(
	"wp_rest_request",
	"Authenticated WordPress REST request. Prefer GET; mutations require task-scoped approval, not repeated approval for each related call.",
	{
		method: z.enum(["GET", "POST", "PUT", "PATCH", "DELETE"]).default("GET"),
		route: z.string().describe("REST route, e.g. /wp-json/wp/v2/pages/24"),
		query: z.record(z.string()).optional(),
		body: z.record(z.unknown()).optional(),
	},
	async ({ method, route, query, body }) => {
		const params = query ? `?${new URLSearchParams(query).toString()}` : "";
		const result = await wpRequest(method, `${route}${params}`, { body });
		return {
			content: [{ type: "text", text: JSON.stringify(result, null, 2) }],
		};
	},
);

const transport = new StdioServerTransport();
await server.connect(transport);
