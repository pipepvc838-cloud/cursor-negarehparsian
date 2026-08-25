import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";
import dotenv from "dotenv";
import * as ftp from "basic-ftp";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const outDir = path.resolve(__dirname, "../../sync/enfold-child");
dotenv.config({ path: path.resolve(__dirname, "../../secrets/.env.local") });

const files = [
	"functions.php",
	"style.css",
	"README.md",
	"theme.json",
	"wpml-config.xml",
	"inc/bootstrap.php",
	"inc/setup.php",
	"inc/enqueue.php",
	"inc/shortcodes/home-hero.php",
	"inc/hooks/content.php",
	"inc/hooks/contact.php",
	"inc/filters/body-classes.php",
	"inc/filters/breadcrumb.php",
	"inc/filters/header-stability.php",
	"inc/filters/template.php",
	"inc/integrations/wpml.php",
	"inc/gutenberg/register-patterns.php",
	"inc/gutenberg/register-styles.php",
	"inc/gutenberg/register-blocks.php",
	"template-parts/sections/home-hero.php",
	"template-parts/sections/contact.php",
	"template-parts/content/content-page.php",
	"page-templates/landing.php",
	"patterns/warm/masters-works-scroll-gallery.php",
	"patterns/warm/master-editorial-profile.php",
	"patterns/warm/academy-service-cards.php",
	"patterns/README.md",
	"assets/css/00-tokens.css",
	"assets/css/05-fonts.css",
	"assets/css/30-components.css",
	"assets/css/50-patterns.css",
	"assets/css/home-hero.css",
	"assets/css/master-editorial-profile.css",
	"assets/css/academy-service-cards.css",
	"assets/css/contact.css",
	"assets/js/home-hero.js",
	"assets/js/master-editorial-profile.js",
	"assets/js/academy-service-cards.js",
	"assets/js/masters-works-scroll-gallery.js",
	"assets/js/navigation.js",
	"assets/js/contact.js",
];

async function download(client, remotePath, localPath) {
	fs.mkdirSync(path.dirname(localPath), { recursive: true });
	try {
		await client.downloadTo(localPath, remotePath);
		return true;
	} catch {
		return false;
	}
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

const results = {};
for (const file of files) {
	const ok = await download(client, file, path.join(outDir, file));
	results[file] = ok;
}
client.close();
console.log(JSON.stringify(results, null, 2));
