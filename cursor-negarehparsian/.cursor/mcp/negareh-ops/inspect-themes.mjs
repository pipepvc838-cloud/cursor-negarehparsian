import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import dotenv from "dotenv";
import * as ftp from "basic-ftp";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
dotenv.config({ path: path.resolve(__dirname, "../../secrets/.env.local") });

async function listTree(client, remotePath, depth = 0, maxDepth = 3) {
	if (depth > maxDepth) return [];
	const entries = await client.list(remotePath === "." ? undefined : remotePath);
	const out = [];
	for (const entry of entries.sort((a, b) => a.name.localeCompare(b.name))) {
		const rel = remotePath === "." ? entry.name : `${remotePath}/${entry.name}`.replace(/^\.\//, "");
		const node = { path: rel, type: entry.isDirectory ? "dir" : "file", size: entry.size || 0 };
		out.push(node);
		if (entry.isDirectory && depth < maxDepth) {
			node.children = await listTree(client, rel, depth + 1, maxDepth);
		}
	}
	return out;
}

async function readText(client, remotePath, maxBytes = 8000) {
	const chunks = [];
	const { Writable } = await import("node:stream");
	const writable = new Writable({
		write(chunk, _enc, cb) {
			chunks.push(chunk);
			if (Buffer.concat(chunks).length > maxBytes) {
				cb(new Error("too large"));
				return;
			}
			cb();
		},
	});
	await client.downloadTo(writable, remotePath);
	return Buffer.concat(chunks).toString("utf8");
}

const client = new ftp.Client(30000);
await client.access({
	host: process.env.FTP_HOST,
	port: Number(process.env.FTP_PORT || 21),
	user: process.env.FTP_USERNAME,
	password: process.env.FTP_PASSWORD,
	secure: false,
});

await client.cd("/public_html/wp-content/themes");
const themesRoot = await listTree(client, ".", 0, 1);

await client.cd("enfold-child");
const childRoot = await listTree(client, ".", 0, 2);

const keyFiles = [
	"functions.php",
	"style.css",
	"inc/enqueue.php",
	"inc/setup.php",
	"inc/shortcodes/home-hero.php",
	"template-parts/sections/home-hero.php",
	"assets/css/home-hero.css",
	"assets/css/50-patterns.css",
	"assets/js/home-hero.js",
	"assets/js/masters-works-scroll-gallery.js",
];
const exists = {};
for (const f of keyFiles) {
	try {
		const size = await client.size(f);
		exists[f] = { ok: true, size };
	} catch {
		exists[f] = { ok: false };
	}
}

const functionsPhp = await readText(client, "functions.php").catch(() => null);
const enqueuePhp = await readText(client, "inc/enqueue.php").catch(() => null);

client.close();

console.log(JSON.stringify({
	themesRoot,
	childRoot,
	keyFiles: exists,
	functionsPhpPreview: functionsPhp ? functionsPhp.slice(0, 2500) : null,
	enqueuePhpPreview: enqueuePhp ? enqueuePhp.slice(0, 3500) : null,
}, null, 2));
