# Verify pipeline — 2026-08-26

Pipeline: `technical-seo` → `search-console-seo` → `competitor-intel` → `content-pillar-cluster`.

## 1) SEO:TECH (seo-audit MCP)

| Evidence | Confidence | Owner | Action | Verify |
|---|---|---|---|---|
| Crawl 24 pages from `/` | high | — | Baseline stored in `last-crawl-summary.md` | Re-crawl after fixes |
| Home canonical self + hreflang×4 | high | WPML/Rank Math | Preserve | Live head |
| 404 `/works/works-of-mostafa-aghamiri` linked from home | high | Content/theme | Fix href or restore page | Crawl fetchErrors=0 |
| Images without alt (23 URLs) | medium | Content | Prioritize home/hubs | Spot-check |
| Pages without JSON-LD (9) | medium | Rank Math | Add types matching content; no duplicate manual JSON-LD | `extract_schema` |
| CrUX `check_vitals` | n/a | — | Blocked: no `CRUX_API_KEY` | After key |

## 2) GSC

Blocked: no `gsc-credentials.json` / `.env.seo`. Quick-wins file left stubbed. Ownership unchanged: Rank Math/WPML.

## 3) SEO:COMP (Apify fallback; DataForSEO pending)

### EN — `Persian miniature painting academy`

| Rank | Rival | Why they rank (hypothesis) | Our action |
|---|---|---|---|
| 1 | schooloftraditionalarts.org course | Clear course intent + narrative depth | Strengthen EN education/course URL with academy+masters angle |
| 2 | Yasmin Hayat Shopify kit | Commercial kit + Level 1 series | Differentiate: master-led academy, not DIY kit |
| 3 | artofislamicpattern.com online class | Structured online class archive | Cluster brief: technique + paradise garden vs our curriculum |

### FA — `آموزش نقاشی مینیاتور ایرانی`

| Rank | Rival | Why they rank (hypothesis) | Our action |
|---|---|---|---|
| 1 | pouyaandish.com/miniator | Curriculum + مکاتب list | FA cluster covering مکاتب + link to masters/courses |
| 2 | tarhestan.org course | Contemporary vs مکاتب framing | Differentiate Negareh masters lineage |
| 3 | maktabkhooneh miniature | Large course marketplace authority | Long-term pillar; win long-tails + E-E-A-T |

Evidence: Apify rag-web-browser · Confidence: medium · No volume/KD (DataForSEO pending).

## 4) Cluster brief (outline only)

**FA cluster:** مکاتب مینیاتور ایرانی — parent: miniature education pillar · must-link: FA courses, masters, artworks · tier: long-term (marketplace competition) with quick-win long-tails (مکتب اصفهان/تبریز + آموزش حضوری).

**EN cluster:** Persian miniature academy course — differentiate masters-in-Iran / traditional curriculum vs Western online kits · tier: high-competition / long-term.

Rank Math: suggest titles/meta only; no parallel schema. WPML: same-language links only.

## Credentials still required

See `.cursor/secrets/.env.seo.example` and environment setup request (GSC + DataForSEO + optional CrUX).
