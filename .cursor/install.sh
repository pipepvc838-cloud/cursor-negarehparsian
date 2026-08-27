#!/usr/bin/env bash
# Idempotent Cloud Agent install for Negareh package (credential-free SEO path).
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PKG="$ROOT/cursor-negarehparsian"
OPS="$PKG/.cursor/mcp/negareh-ops"

echo "[install] node=$(node -v) npm=$(npm -v)"

if [[ -f "$OPS/package-lock.json" ]]; then
  (cd "$OPS" && npm ci --omit=dev)
elif [[ -f "$OPS/package.json" ]]; then
  (cd "$OPS" && npm install --omit=dev)
else
  echo "[install] negareh-ops package.json missing; skip"
fi

# Warm npx cache for always-on seo-audit (stdio server; close stdin so it can't block install)
npm pack mcp-seo-audit@latest --pack-destination /tmp >/dev/null 2>&1 </dev/null || true
npx -y mcp-seo-audit@latest --version >/dev/null 2>&1 </dev/null || true

# Ensure empty SEO env file exists so the loader never crashes
mkdir -p "$PKG/.cursor/secrets"
[[ -f "$PKG/.cursor/secrets/.env.seo" ]] || touch "$PKG/.cursor/secrets/.env.seo"

echo "[install] done"
