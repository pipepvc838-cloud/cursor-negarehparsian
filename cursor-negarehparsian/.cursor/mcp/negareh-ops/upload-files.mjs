import path from "node:path";
import dotenv from "dotenv";
import * as ftp from "basic-ftp";

dotenv.config({ path: path.resolve("..", "..", "secrets", ".env.local") });

const files = process.argv.slice(2);
if (!files.length) {
	console.error("Usage: node upload-files.mjs <remote-path>...");
	process.exit(1);
}

const localRoot = path.resolve("..", "..", "sync", "enfold-child");
const client = new ftp.Client(60000);
await client.access({
	host: process.env.FTP_HOST,
	port: Number(process.env.FTP_PORT || 21),
	user: process.env.FTP_USERNAME,
	password: process.env.FTP_PASSWORD,
	secure: false,
});
await client.cd("/public_html/wp-content/themes/enfold-child");

for (const file of files) {
	await client.uploadFrom(path.join(localRoot, file), file);
	console.log("uploaded", file);
}

client.close();
