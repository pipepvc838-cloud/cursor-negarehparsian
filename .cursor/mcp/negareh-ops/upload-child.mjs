import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import dotenv from "dotenv";
import * as ftp from "basic-ftp";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const localRoot = path.resolve(__dirname, "../../sync/enfold-child");
dotenv.config({ path: path.resolve(__dirname, "../../secrets/.env.local") });

const priority = [
	"functions.php",
	"style.css",
	"inc/bootstrap.php",
	"inc/enqueue.php",
	"inc/setup.php",
	"inc/integrations/wpml.php",
	"inc/helpers/home-content.php",
	"inc/shortcodes/home.php",
	"inc/hooks/home-content.php",
	"inc/hooks/contact.php",
	"inc/filters/body-classes.php",
	"inc/filters/breadcrumb.php",
	"inc/filters/header-stability.php",
	"template-parts/sections/home-page.php",
	"assets/css/00-tokens.css",
	"assets/css/05-fonts.css",
	"assets/css/30-components.css",
	"assets/css/home.css",
];

async function connect() {
	const client = new ftp.Client(60000);
	await client.access({
		host: process.env.FTP_HOST,
		port: Number(process.env.FTP_PORT || 21),
		user: process.env.FTP_USERNAME,
		password: process.env.FTP_PASSWORD,
		secure: false,
	});
	await client.cd("/public_html/wp-content/themes/enfold-child");
	return client;
}

async function ensureRemoteDir(client, remoteDir) {
	const parts = remoteDir.split("/").filter(Boolean);
	let current = "";
	for (const part of parts) {
		current += `/${part}`;
		try {
			await client.send(`MKD ${current}`);
		} catch {
			// exists
		}
	}
}

const results = {};
for (const file of priority) {
	const localPath = path.join(localRoot, file);
	if (!fs.existsSync(localPath)) {
		results[file] = { ok: false, error: "missing locally" };
		continue;
	}
	let ok = false;
	let lastError = "";
	for (let attempt = 1; attempt <= 4; attempt++) {
		const client = await connect();
		try {
			const remoteDir = path.posix.dirname(file);
			if (remoteDir && remoteDir !== ".") {
				await ensureRemoteDir(client, remoteDir);
			}
			await client.uploadFrom(localPath, file);
			ok = true;
		} catch (error) {
			lastError = error.message;
		} finally {
			client.close();
		}
		if (ok) break;
		await new Promise((resolve) => setTimeout(resolve, 2000 * attempt));
	}
	results[file] = ok ? { ok: true } : { ok: false, error: lastError };
}

const failed = Object.entries(results).filter(([, value]) => !value.ok);
console.log(JSON.stringify({ uploaded: priority.length - failed.length, failed: failed.length, results }, null, 2));
process.exit(failed.length ? 1 : 0);
