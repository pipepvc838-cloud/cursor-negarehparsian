# cursor-negarehparsian

پروژهٔ ایجنت و تم فرزند Enfold برای سایت نگاره پارسیان.

- توسعه/QA فعلی: `https://baminu.ir`
- دامنهٔ نهایی: `https://negarehparsian.com`

قرارداد ایجنت: `AGENTS.md`

## ساختار

```
AGENTS.md
.cursor/rules/          # رول‌های WordPress، UI، SEO، performance، security، deploy
.cursor/skills/         # مهارت‌های Cloudflare / WP API / pre-deploy
.cursor/mcp.json        # MCP پروژه (negareh-ops)
.cursor/mcp/negareh-ops # سرور MCP: FTP + WordPress REST
.cursor/sync/enfold-child  # سورس تم فرزند
.cursor/secrets/.env.local.example
.codex/                 # MCP برای Codex
docs/                   # معماری، استقرار، دیزاین، محیط‌ها
template-parts/         # قطعات قالب
```

## راه‌اندازی محلی

1. کلون ریپو
2. کپی رازها (این فایل‌ها commit نمی‌شوند):

```bash
cp .cursor/secrets/.env.local.example .cursor/secrets/.env.local
```

3. وابستگی MCP:

```bash
cd .cursor/mcp/negareh-ops
npm ci
```

4. در Cursor مسیر Customize → MCP را باز کنید و `negareh-ops` را فعال کنید.

## امنیت

- `.env.local` و `.env.baminu` را commit نکنید.
- زیپ کامل پوشهٔ ویندوز را در Git نگذارید (`node_modules` و رازها داخلش است).
- نوشتن روی سرور/FTP/WordPress فقط با تأیید صریح طبق `AGENTS.md`.
