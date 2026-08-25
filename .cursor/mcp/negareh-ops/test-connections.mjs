import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import dotenv from "dotenv";
import * as ftp from "basic-ftp";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const secretsPath = path.resolve(__dirname, "../../secrets/.env.local");
dotenv.config({ path: secretsPath });

function requireEnv(name) {
	const value = process.env[name];
	if (!value) throw new Error(`Missing ${name}`);
	return value;
}

async function testWordPress() {
	const username = requireEnv("WP_USERNAME");
	const password = requireEnv("WP_APP_PASSWORD").replace(/\s+/g, "");
	const base = requireEnv("WP_BASE_URL").replace(/\/+$/, "");
	const token = Buffer.from(`${username}:${password}`, "utf8").toString("base64");
	const response = await fetch(`${base}/wp-json/wp/v2/users/me?_fields=id,name,slug,roles`, {
		headers: { Authorization: `Basic ${token}`, Accept: "application/json" },
	});
	const data = await response.json().catch(() => ({}));
	return {
		ok: response.ok,
		status: response.status,
		user: response.ok ? { id: data.id, name: data.name, slug: data.slug, roles: data.roles } : undefined,
		error: response.ok ? undefined : data?.message || data?.code || response.statusText,
	};
}

async function testFtp() {
	const client = new ftp.Client(30000);
	try {
		await client.access({
			host: requireEnv("FTP_HOST"),
			port: Number(process.env.FTP_PORT || 21),
			user: requireEnv("FTP_USERNAME"),
			password: requireEnv("FTP_PASSWORD"),
			secure: false,
		});
		const root = (process.env.FTP_REMOTE_ROOT || "public_html").replace(/^\/+|\/+$/g, "");
		await client.cd("/");
		await client.cd(root);
		const listing = await client.list("wp-content/themes");
		return {
			ok: true,
			root,
			themes: listing.map((entry) => entry.name),
		};
	} finally {
		client.close();
	}
}

const wp = await testWordPress();
const ftpResult = await testFtp().catch((error) => ({ ok: false, error: error.message }));

console.log(JSON.stringify({ wordpress: wp, ftp: ftpResult }, null, 2));
process.exit(wp.ok && ftpResult.ok ? 0 : 1);
