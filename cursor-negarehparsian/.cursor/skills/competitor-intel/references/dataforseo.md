# DataForSEO recipes (load on demand)

Use `api_request` / docs tools on the **dataforseo** MCP. Prefer `.ai` paths.

## Locations / languages (Negareh defaults)

| Market | language_code | location_code (common) |
|---|---|---|
| FA / Iran | `fa` | `Iran` / check docs for numeric code |
| EN | `en` | `United States` or `United Kingdom` |
| DE | `de` | `Germany` |

Confirm codes via `docs_search` before billing calls if unsure.

## Typical calls

- Organic SERP: `serp/google/organic/live/advanced` (or `regular`) — keyword + language + location
- Keyword volume/difficulty: Keywords Data / Labs endpoints per docs index
- Backlinks summary: `backlinks/summary/live` for competitor host only when needed

## Cost control

- Batch small; no sitewide competitor crawls via paid API
- Store SERP snapshot bullets in `docs/seo-state/` instead of re-pulling same keyword same day
