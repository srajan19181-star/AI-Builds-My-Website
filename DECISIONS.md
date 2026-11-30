# Decisions

| Decision | Why | Trade-off |
|---|---|---|
| Laravel 12 + MySQL monolith | Meets assignment and keeps authentication/data in one app | No separate services |
| Blade + vanilla JS, CSS tokens | No frontend build step, fewer dependencies, approachable UI | Less component tooling than React/Inertia; a deliberate change from earlier proposed stack |
| Gemini server-side | Real configurable AI and grounded search | Requires key, supported model and quota |
| Structured sections with approved facts | Prevents arbitrary executable AI content and limits unsupported claims | AI chooses from fixed headings/layouts, not a freeform website generator |
| Owner confirmation and exact evidence substring validation | Traceability; prevents unsupported extracted quotes from automatically publishing | Exact matching may omit legitimately paraphrased facts; grounded model excerpts are not independently verified |
| Grounded candidate notes + per-fact approval | Avoids automatically merging businesses and branches | No dedicated entity resolution score or candidate selection cards |
| Constrained HTTP reader | Public IPv4 DNS pinning, no redirects/private networks, bounded payload | Legitimate redirects, IPv6-only sites, Google/social pages often require manual input |
| Private upload storage + approved published image route | Avoids exposing source documents | No image optimization, EXIF removal or antivirus scanning yet |
| Synchronous research | Simpler installation and demonstration | Long requests; next step is queued processing with persisted progress and retry policy |
| Published JSON snapshots + revision checks | Prevents draft leakage and stale saves | Versions retained but restoration UI deferred |
| Noindex by default | Avoids accidental indexing of demonstration sites | Add verified owner-controlled indexing and structured data later |

## Intentionally cut / next

Dedicated Google Places integration, separate frontend framework, large template library, full rich text/HTML editor, automated candidate clustering, per-page OCR evidence, advanced analytics, payments, custom domains, email password recovery, account deletion, asset optimization and background jobs. Prioritize real API integration checks, MySQL integration tests, robust upload sanitation, formal security review, accessibility audit, queue jobs and richer section content generation before production use. The app's exact evidence checks do not independently establish factual truth: owners must confirm identity and information.

## Compliance upgrade
- Independent Tavily search avoids relying solely on Gemini search grounding. Search results are evidence, not verified truth.
- Explicit identity anchor and source confirmation are owner-driven, not automatic entity resolution. Multiple branches within one source still require individual fact review.
- Case-insensitive duplicate removal and exclusive contact/hour selection reduce accidental conflicts. Multiple valid values can be entered together manually.
- Exact menu rows retain product-price associations when present in the source. Full structured menu editing and semantic price validation remain future work.
- Keep the existing constrained AI schema rather than allow unsupported factual prose. Background queues and richer grounded copy are future work; provider timeouts and quotas remain external dependencies.
