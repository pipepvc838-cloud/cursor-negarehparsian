# cursor-negarehparsian

ریپوی پیکربندی Cursor برای نگاره پارسیان.

مسیر محلی ویندوز: `C:\Users\Asus\Documents\cursor-negarehparsian`

## ساختار

```
.cursor/
  mcp.json              # MCPهای پروژه
  environment.json      # محیط Cloud Agent
  rules/                # رول‌های Cursor (*.mdc)
  agents/               # ایجنت‌های تخصصی
  commands/             # پرامپت‌های قابل‌استفاده مجدد
docs/policies/          # قوانین امنیت، Git و ایجنت
AGENTS.md               # دستورالعمل ایجنت
.env.example            # نام متغیرهای محیطی (بدون مقدار)
```

## MCP

تعریف‌شده در `.cursor/mcp.json`:

| MCP | کاربرد |
| --- | --- |
| GitHub | ریپو، PR، Issue، CI |
| Figma | دیزاین به کد |
| Playwright | تست مرورگر |
| Supabase | دیتابیس و Auth |
| Apify | Actor و اسکرپ |
| Google Drive | فایل‌های Drive |
| Cloudflare Docs / Bindings / Builds / Observability | ورکر و زیرساخت |

بعد از کلون، در Cursor مسیر **Customize → MCP** را باز کنید و سرورها را Connect کنید (OAuth). توکن را در ریپو نگذارید.

## رول‌ها و قوانین

- رول‌ها: `.cursor/rules/*.mdc`
- قوانین: `docs/policies/` و `AGENTS.md`
