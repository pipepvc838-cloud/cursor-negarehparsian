import path from "node:path";
import { fileURLToPath } from "node:url";
import dotenv from "dotenv";
import * as ftp from "basic-ftp";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
dotenv.config({ path: path.resolve(__dirname, "../../secrets/.env.local") });

async function listFlat(client, remotePath) {
	const entries = await client.list(remotePath);
	return entries
		.sort((a, b) => a.name.localeCompare(b.name))
		.map((entry) => ({
			name: entry.name,
			type: entry.isDirectory ? "dir" : "file",
			size: entry.size || 0,
		}));
}

async function readText(client, remotePath, maxBytes = 12000) {
	const chunks = [];
	const { Writable } = await import("node:stream");
	const writable = new Writable({
		write(chunk, _enc, cb) {
			chunks.push(chunk);
			if (Buffer.concat(chunks).length > maxBytes) cb(new Error("too large"));
			else cb();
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
await client.cd("/public_html/wp-content/themes/enfold-child");

const css = await listFlat(client, "assets/css");
const js = await listFlat(client, "assets/js");
const inc = await listFlat(client, "inc");
const shortcodes = await listFlat(client, "inc/shortcodes");
const hooks = await listFlat(client, "inc/hooks");
const sections = await listFlat(client, "template-parts/sections");
const patterns = await listFlat(client, "patterns/warm");
const docs = await listFlat(client, "docs");

const bootstrap = await readText(client, "inc/bootstrap.php").catch(() => null);
const readme = await readText(client, "README.md", 4000).catch(() => null);
const styleCss = await readText(client, "style.css", 1000).catch(() => null);

client.close();

console.log(JSON.stringify({ css, js, inc, shortcodes, hooks, sections, patterns, docs, bootstrap, readme, styleCss }, null, 2));
