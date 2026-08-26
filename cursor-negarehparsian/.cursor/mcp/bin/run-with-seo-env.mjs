#!/usr/bin/env node
/**
 * Load .cursor/secrets/.env.seo then exec an MCP server.
 * Usage: node run-with-seo-env.mjs <command> [...args]
 */
import { spawn } from "node:child_process";
import { readFileSync, existsSync } from "node:fs";
import { dirname, join, resolve } from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = dirname(fileURLToPath(import.meta.url));
const pkgRoot = resolve(__dirname, "../../..");
const envPath = join(pkgRoot, ".cursor/secrets/.env.seo");

function loadEnvFile(path) {
  if (!existsSync(path)) return;
  const text = readFileSync(path, "utf8");
  for (const raw of text.split(/\r?\n/)) {
    const line = raw.trim();
    if (!line || line.startsWith("#")) continue;
    const i = line.indexOf("=");
    if (i < 0) continue;
    const key = line.slice(0, i).trim();
    let val = line.slice(i + 1).trim();
    if (
      (val.startsWith('"') && val.endsWith('"')) ||
      (val.startsWith("'") && val.endsWith("'"))
    ) {
      val = val.slice(1, -1);
    }
    if (!(key in process.env) || process.env[key] === "") {
      process.env[key] = val;
    }
  }
}

loadEnvFile(envPath);

// Resolve relative credential paths against package root
for (const key of [
  "GOOGLE_GSC_CREDENTIALS_PATH",
  "GOOGLE_GSC_TOKEN_PATH",
  "GOOGLE_GSC_ENV_FILE",
]) {
  const v = process.env[key];
  if (v && !v.startsWith("/") && !/^[A-Za-z]:[\\/]/.test(v)) {
    process.env[key] = resolve(pkgRoot, v);
  }
}

const [cmd, ...args] = process.argv.slice(2);
if (!cmd) {
  console.error("Usage: run-with-seo-env.mjs <command> [...args]");
  process.exit(1);
}

const child = spawn(cmd, args, {
  stdio: "inherit",
  env: process.env,
  shell: process.platform === "win32",
});
child.on("exit", (code, signal) => {
  if (signal) process.kill(process.pid, signal);
  process.exit(code ?? 1);
});
