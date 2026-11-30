# Production Readiness Audit Report

**Date:** 2026-08-07T14:38:05
**Codebase:** sbh-app (SBH — Social Engagement PWA for Small Business Owners)
**Auditor:** Claude Code (Production Readiness Skill v3.0)
**Branch audited:** `main` @ `c496f2d`
**Status:** Complete — 41 of 42 applicable dimensions

## Audit Configuration

| Property | Value |
|----------|-------|
| **Detected Stack** | Mixed — PHP 8.3 / Laravel 12 (`apps/api`) + Next.js 16 / React 19 / TypeScript (`apps/web`) |
| **Go detected** | No (`go.mod` absent) |
| **Standards Loaded** | `sre.md` (OK) |
| **Standards Failed** | `devops.md` (HTTP 404 on both `master` and `main` refs) — dimensions 24, 26, 32 fall back to generic patterns per Step 0.5 |
| **Active Dimensions** | 43 base + 0 conditional |
| **Max Possible Score** | 430 |
| **Conditional: Multi-Tenant (33)** | Inactive — no `MULTI_TENANT` indicators found; dimension excluded from scoring |
| **LICENSE file** | Absent — dimension 34 reported N/A |
| **Makefile** | Absent |
| **Codebase size** | 853 PHP files (excl. vendor), 340 TS/TSX files |

### Stack Adaptation Note

This skill's reference implementations and several HARD GATEs are Go-specific (`lib-commons`,
`go.mod`, `mockgen`, `golangci-lint`, Fiber/GORM/squirrel, `.go` license headers, the 17-target Go
Makefile). This codebase contains no Go. Each dimension has therefore been audited against its
**intent**, mapped to the Laravel/Next.js equivalent (e.g. Eloquent eager-loading for Performance,
Pest for Testing Coverage, `config/` + `.env` validation for Configuration Management). Mandates
that are irreducibly Go-library-specific are marked **N/A with evidence** rather than scored as
failures.

### Scoring Calibration Note

The skill defines two scoring methods that conflict at this level of audit depth: a qualitative
0–10 band table, and a mechanical deduction schedule (−3 CRITICAL, −1.5 HIGH, −0.5 MEDIUM,
−0.25 LOW, floor 0). Because the explorers ran thoroughly and returned 10–20 findings per
dimension, the deduction schedule floors **nearly every dimension at 0/10**, which destroys all
discrimination between a dimension that is fundamentally sound with many small gaps and one that
is genuinely absent.

**Method used:** the qualitative band table is primary, informed by the deduction total. Each
dimension records its raw deduction figure alongside the assigned score so the calibration is
visible and reproducible. Where a dimension has strong underlying architecture but severe
localised defects, that tension is stated explicitly in its summary rather than hidden in a number.

---

# Executive Summary

## Dashboard

| Overall Score | Classification | Critical | High | Medium | Low | Total |
|:-------------:|:--------------:|:--------:|:----:|:------:|:---:|:-----:|
| **185/410 (45.1%)** | **NOT PRODUCTION READY** | **38** | **157** | **205** | **159** | **559** |

**Scope:** 41 of 42 applicable dimensions audited (dimension 28 excluded — see Scope & Method).
Score is over the 41 audited dimensions (410 points), **not** the skill's nominal 430, because
reporting against a denominator that includes unaudited dimensions would overstate coverage.

| Score Range | Classification | Deployment Recommendation |
|:-----------:|:--------------:|:-------------------------:|
| 90%+ | Production Ready | Clear to deploy |
| 75–89% | Ready with Minor Remediation | Deploy after addressing HIGH issues |
| 50–74% | Needs Significant Work | Do not deploy until CRITICAL/HIGH resolved |
| **Below 50%** | **Not Production Ready** | **Major remediation required** |

> **Current status: NOT PRODUCTION READY (45.1%).** The codebase is **not uniformly weak** — that is
> the single most important thing to understand about this number. It contains genuinely
> above-average work: naming discipline (9/10), SQL injection safety (8/10), secret hygiene (8/10),
> TypeScript rigour, and a payments path with the best error semantics and test coverage in the repo.
> The score is dragged down by **operational readiness (34%)** — observability, health checks and
> failure handling — and by a consistent pattern where **correct techniques were applied
> per-incident rather than as policy**, leaving near-identical code correct in one file and wrong in
> the next.

## Category Scoreboard

| Category | Score | % | Status | Dimensions audited |
|:---------|------:|--:|:------:|:------------------:|
| **A: Code Structure & Patterns** | 50/100 | 50% | NEEDS WORK | 10 of 11 |
| **B: Security & Access Control** | 43/80 | 54% | NEEDS WORK | 8 of 8 |
| **C: Operational Readiness** | 24/70 | **34%** | **FAIL** | 7 of 7 |
| **D: Quality & Maintainability** | 44/100 | 44% | NEEDS WORK | 10 of 10 |
| **E: Infrastructure & Hardening** | 24/60 | 40% | NEEDS WORK | 6 of 6 |
| **TOTAL** | **185/410** | **45.1%** | — | **41 of 42** |

*Category status: PASS ≥70%, NEEDS WORK 40–69%, FAIL <40%.*

**Security at 54% is the most misleading number in this table** and should not be read as "roughly
half-secure". It averages genuinely strong sub-dimensions (SQL safety 8, secret scanning 8, CORS 7,
input validation 6) against two that are close to absent (rate limiting 2, auth 3). The security
posture is *uneven*, not mediocre.

## Dimension Scores

| # | Dimension | Score | # | Dimension | Score |
|---|-----------|:-----:|---|-----------|:-----:|
| 29 | Naming Conventions | **9** | 15 | Logging & PII Safety | 5 |
| 8 | SQL Safety | **8** | 17 | API Documentation | 5 |
| 37 | Secret Scanning | **8** | 18 | Technical Debt | 5 |
| 31 | Linting & Code Quality | **7** | 30 | Domain Modeling | 5 |
| 44 | CORS Configuration | **7** | 34 | License Headers | 5 |
| 9 | Input Validation | 6 | 42 | Resource Leaks | 5 |
| 20 | Dependency Management | 6 | 1 | Pagination Standards | 4 |
| 38 | API Versioning | 6 | 2 | Error Framework | 4 |
| 3 | Route Organization | 5 | 13 | Configuration Mgmt | 4 |
| 5 | Runtime Safety | 5 | 14 | Connection Management | 4 |
| 7 | IDOR & Access Control | 5 | 19 | Testing Coverage | 4 |
| 21 | Performance Patterns | 4 | 23 | Migration Safety | 4 |
| 24 | Container Security | 4 | 35 | Nil/Null Safety | 4 |
| 25 | HTTP Hardening | 5 | 36 | Resilience Patterns | 4 |
| 32 | Makefile & Dev Tooling | 4 | 41 | Data Encryption at Rest | 4 |
| 4 | Bootstrap & Init | 3 | 16 | Idempotency | 3 |
| 6 | Auth Protection | 3 | 22 | Concurrency Safety | 3 |
| 26 | CI/CD Pipeline | 3 | 27 | Async Reliability | 3 |
| 39 | Graceful Degradation | 3 | 40 | Caching Patterns | 3 |
| 11 | Telemetry & Observability | **2** | 12 | Health Checks | **2** |
| 43 | Rate Limiting | **2** | 28 | Core Dependencies | *N/A* |
| 33 | Multi-Tenant *(conditional)* | *inactive* | | | |

## Scope & Method

| Property | Value |
|----------|-------|
| Dimensions audited | **41 of 42 applicable** |
| Dimension 28 (Core Dependencies) | **Not audited.** Mandate is `lib-commons v2` in `go.mod` — inapplicable, no Go. Transferable content (pinning, no framework-utility duplication, version minimums) covered by Dimension 20 (6/10). |
| Dimension 33 (Multi-Tenant) | **Correctly inactive** — single-tenant confirmed at detection |
| Standards loaded | `sre.md` ✅ (covers PHP/Laravel and TypeScript explicitly) |
| Standards unavailable | `devops.md` — HTTP 404 on both refs. Dimensions 24, 26 and 32 fall back to general practice, stated in each. |
| Scoring method | Qualitative band table, informed by the deduction schedule. **The mechanical schedule floors nearly every thoroughly-audited dimension at 0/10** and would render a 41-dimension audit uniformly catastrophic. Raw deduction totals are recorded per dimension so the calibration is reproducible. |
| Not measured | **No profiling, no `composer audit`.** Performance figures are reasoned from row counts; dependency findings are staleness, not vulnerability. |

## HARD GATE Violations

| # | Dimension | Violation | Location | Standard |
|---|-----------|-----------|----------|----------|
| 1 | 11 · Telemetry | **No OpenTelemetry instrumentation at all** — zero `open-telemetry/*` in `composer.lock`, no OTLP exporter, no collector, no resource attributes | `apps/api/composer.json:8-23` | `sre.md` — mandates OTel with `opentelemetry-auto-laravel` for PHP/Laravel |
| 2 | 12 · Health Checks | **No readiness endpoint exists anywhere in the repo** | absent | `sre.md` — mandates liveness *and* readiness |
| 3 | 12 · Health Checks | **Liveness probe is not dependency-free** — `/up` runs in the `web` group → `StartSession` → Redis, so it 500s when Redis blips | `apps/api/bootstrap/app.php:20` | `sre.md` — liveness must check no dependencies |
| 4 | 9 · Input Validation | **One body-consuming endpoint has zero validation** and no byte-budget enforcement (25× storage amplification) | `UploadController.php:45-76` | Every request body must be validated |
| 5 | 1 · Pagination | **Three mutually incompatible response envelopes** across 63 list endpoints; no shared base class | `AnalyticsController.php:92-96` + 33 bare-`{data}` endpoints | Consistent pagination response structure |
| 6 | 4 · Bootstrap | **Graceful shutdown configured but defeated** — `stopasgroup` signals the process group at t=0, so the 120s budget never applies | `supervisord.conf:49` | Graceful shutdown required |

*Go-specific gates (lib-commons, lib-auth, mockgen, golangci-lint, Fiber/GORM, `.go` license headers,
the 17-target Makefile) are **N/A with evidence** and are not counted as violations.*

## Critical Blockers — the eight that actually gate a deploy

38 CRITICAL findings were recorded. These eight are the ones whose failure mode is **data exposure,
money loss, or silent permanent corruption**; the rest are severe but bounded. Each was **verified by
the auditor directly against source**, not taken from an explorer.

### CB-1 · Service worker serves one user's private data to the next — *by documented design*
`apps/web/src/sw.ts:30, :45, :59` · Dimension 40 · **CRITICAL**

Three authenticated, profile-scoped endpoints are `NetworkFirst`-cached under **URL-only keys**:
`/api/v1/me` (identity, avatar, **every profile the account owns**, feature flags), `/api/v1/feeds/*`
(**private and followers-only posts**), `/api/v1/notifications` (private activity). `X-Profile-Id` is
not part of a Cache Storage key and no `Vary` header exists anywhere in the API.

**This is not an oversight.** The `NetworkOnly` guard at `:104-123` carries an 18-line comment that
correctly and completely diagnoses the mechanism — then states *"The three endpoints deliberately
cached for offline use are matched by the rules above; runtimeCaching is first-match-wins, so they
still win."* Commit `6f538d4` **consciously exempted the three most sensitive endpoints in the app.**

**Failure:** shared device, user A closes the tab without logging out (no purge fires). User B opens
the app; `fetchMe()` on a slow network returns **A's cached `/me`** within the 3s timeout; the store
sets `status: "authed"` with A's identity and then stamps `X-Profile-Id: A` on every request.
The purge is best-effort three ways: it no-ops when `serviceWorker.controller` is null, it is wired
only to `logout()`/`switchProfile()` (**not `login()`, not `register()`, not any 401 path**), and it
is never awaited.

**Fix:** add `Vary: X-Profile-Id` + `Cache-Control: private, no-store` to authenticated responses in
one middleware — the Cache API honours `Vary`, so this neutralises the class. Then stop caching `/me`
at all; the offline value is near zero and the failure mode is "logged in as someone else."

### CB-2 · P0-5 account pre-hijacking is live, and the test suite protects it
`apps/api/app/Services/AuthService.php:51, :62-63` · Dimension 6 · **CRITICAL**

`User::query()->where('email', $email)->first()` matches on the **email string alone** — no
`whereNotNull('email_verified_at')`, no check of the provider's `email_verified` claim. Lines 62-63
then **launder the attacker's unverified account into a verified one** using the victim's OAuth
assertion. Email verification does not exist anywhere: `User` does not implement `MustVerifyEmail`,
and `RegisterRequest`'s unique-email rule means the squat also **blocks the victim from registering
normally**, funnelling them to "Sign in with Google".

`tests/Feature/Auth/SocialAuthTest.php:44-58` asserts `assertAuthenticatedAs($existing)` — **so the
vulnerability is regression-protected, and fixing it will be reported as a broken test.**

### CB-3 · Three double-charge paths on a live payments system
`CheckoutController.php:54-58` vs `:238-251`, `:32`, `Order.php:120` · Dimension 16 · **CRITICAL**

All three share one root cause: **`Purchase::firstOrCreate` silently no-ops on the unique index**, so
a duplicate charge produces no error, no log and no alert.
1. **Bumps are never ownership-checked.** The `abort_if(Purchase::ownedBy(...))` guard covers the
   primary product only; `resolveBumps()` filters on visibility and bump-configuration. Buy a product
   with a bump you already own → charged, receive nothing.
2. **Stale-tab double payment.** Pending orders are never expired — `STATUS_CANCELLED`/`STATUS_FAILED`
   are declared and **never assigned anywhere** in the codebase. After the 60-minute reuse window a
   second payable order is mintable, and both can be paid.
3. **Genuine duplicates are swallowed.** `markPaid()` never compares the incoming `pf_payment_id` to
   the stored one, and that column has no unique index. Two real charges → second ITN discarded as
   "duplicate" → 200 returned, nothing logged.

**Fix, one line to make all three visible:** check `$purchase->wasRecentlyCreated` in `markPaid()` and
`Log::critical` + flag for refund review when false.

### CB-4 · Every deploy silently corrupts in-flight media
`supervisord.conf:49` + `ProcessVideoUpload.php:47-53` · Dimension 4 · **CRITICAL**

`stopasgroup=true` makes supervisord `killpg(SIGTERM)` at **t=0**, so ffmpeg dies immediately and the
120s `stopwaitsecs` budget never applies to it. `->save()` throws; the catch logs a **warning** and
force-fills `status => STATUS_READY, thumb_path => null`; `handle()` returns normally, so the job is
**acked successful** — never in `failed_jobs`, never retried. Users receive the untranscoded original
marked READY, indistinguishable from success. `ProcessAudioUpload` has the identical shape.

### CB-5 · Redis is an un-failovered SPOF on the auth path, and it takes every recovery mechanism with it
`.env.prod.example:26-28` · Dimension 39 · **CRITICAL**

`CACHE_STORE`, `QUEUE_CONNECTION` and `SESSION_DRIVER` all point at one Redis, and `statefulApi()`
starts a session on every API request — so Redis dying makes login and **every authenticated read**
return 500. **The failures are fully correlated:** `withoutOverlapping()` uses the cache store, so the
scheduler also dies — including `shop:reconcile-orders`, the designed safety net for this exact class
of failure — and the alert webhook dispatches to the Redis queue, so **the incident is never filed.**

**`config/cache.php:94` already defines a `failover` store and `config/queue.php:89` a `failover`
connection. Both are unused.** Someone wrote the fix and never wired it up.

### CB-6 · A removed group member keeps reading the live conversation
`MessageController.php:30`, helper at `:74-77` · Dimension 7 · **CRITICAL-adjacent (rated HIGH)**

`participates()` is explicitly documented *"including having left"* and is the only guard on `index`,
while every other conversation surface requires `left_at === null` — as does the realtime channel. A
removed member gets **200 with full history and every message posted after their removal.**
`MessageTest.php:131` asserts they cannot *send*; nothing asserts they cannot *read*.

### CB-7 · All DM images and private-post media are world-readable
`MediaService.php:43-45` + `config/filesystems.php:41-46` · Dimension 7 · **CRITICAL-adjacent (rated HIGH)**

Every `Media` row is written to the **public** disk and served by nginx as a static alias — no auth, no
signature, no expiry, plus `Cache-Control: public, immutable`. The same rows back DM attachments and
posts by private profiles, so **every block, privacy and leave rule the API enforces evaporates at the
object URL** — including for a user the sender later blocks.

### CB-8 · The XP economy is farmable and coupon caps are breachable
`GamificationService.php:67-76`, `CheckoutController.php:104-111` · Dimension 22 · **CRITICAL**

`xp_ledger` has **no unique index**, and both the idempotency guard and the daily cap run **outside**
the transaction — so two concurrent `award()` calls both insert. The class docblock states the
invariant *"an award is only ever written once per subject"* and **nothing enforces it.** Separately,
`redeemed_count < max_redemptions` is read stale and incremented without a lock, so ten concurrent
buyers on a 99/100 coupon all pass — **real money off real orders.**

## Issue Index

### CRITICAL — 38 total, by dimension

| Dim | Dimension | n | Headline |
|-----|-----------|:-:|----------|
| 1 | Pagination | 5 | Unbounded `->get()` on user-growable tables (goals, business needs, purchases, tokens, matchmaking candidates) |
| 43 | Rate Limiting | 4 | Inline throttles share one bucket per identity; SSR capped at 60/min platform-wide; unindexed search unlimited; `auth` IP-only |
| 11 | Telemetry | 3 | No OTel; web container gets no env so Sentry is inert; no DSN in the prod template |
| 16 | Idempotency | 3 | Three double-charge paths (CB-3) |
| 26 | CI/CD | 3 | Containers recreated before backup+migrate; no code rollback; secrets in the build context |
| 27 | Async Reliability | 3 | Poison scheduled post → ~4,320 failed rows/day; CRM events lost with no reconciler; realtime events lost on restart |
| 12 | Health Checks | 2 | No readiness endpoint; 1 of 6 containers has a healthcheck |
| 22 | Concurrency | 2 | XP farmable; coupon cap breachable (CB-8) |
| 35 | Null Safety | 2 | Unguarded `activeProfile` on the XP endpoint; `campaign.post` type lies |
| 36 | Resilience | 2 | Zero frontend timeouts; SSR fetches unbounded |
| 39 | Graceful Degradation | 2 | Redis SPOF (CB-5); no Redis-independent money path |
| 40 | Caching | 2 | Cross-user SW cache (CB-1); guard is `sameOrigin`-only |
| 2, 4, 6, 14, 24 | Error / Bootstrap / Auth / Connections / Container | 1 each | `/me` failure logs everyone out; CB-4; CB-2; unbounded Redis memory; API init runs as root |

### HIGH — 157 total, top dimensions

| Dim | n | Dim | n | Dim | n |
|-----|:-:|-----|:-:|-----|:-:|
| 22 Concurrency | 8 | 23 Migrations | 8 | 39 Degradation | 7 |
| 3 Routes | 6 | 4 Bootstrap | 6 | 19 Testing | 6 |
| 21 Performance | 6 | 26 CI/CD | 6 | 27 Async | 6 |
| 41 Encryption | 6 | 43 Rate Limiting | 6 | 2 Error Framework | 5 |
| 5 Runtime Safety | 5 | 11 Telemetry | 5 | 13 Configuration | 5 |
| 16 Idempotency | 5 | 42 Resource Leaks | 5 | *(remaining 20 dims)* | 1–4 each |

**MEDIUM: 205. LOW: 159. Total findings: 559.**

## Remediation Roadmap

### Phase 1 — Blocking. Do not deploy until these land.

| # | Fix | Dim | Effort |
|:-:|-----|-----|:------:|
| 1 | Add `Vary: X-Profile-Id` + `Cache-Control: private, no-store` middleware; stop caching `/me` in the SW; drop `sameOrigin` from the `/api/` guard; purge on login/register with a page-side fallback | 40 | 4h |
| 2 | Require `email_verified_at` **and** the provider's verified claim before OAuth linking; delete the back-fill at `:62-63`; **invert `SocialAuthTest.php:44-58`** | 6 | 3h |
| 3 | `wasRecentlyCreated` check + `Log::critical` in `markPaid()`; ownership-check bumps; expire pending orders; unique index on `pf_payment_id` | 16 | 6h |
| 4 | Remove `stopasgroup` from `[program:queue]`; re-throw signal-terminated failures; add `failed()` setting `STATUS_FAILED` | 4 | 3h |
| 5 | Wire the **already-defined** `failover` cache/queue stores; `SESSION_DRIVER=database`; guard `Setting::get`/`Features::resolve` | 39 | 4h |
| 6 | `participantFor()` instead of `participates()` on message index, + regression test | 7 | 1h |
| 7 | Split media by sensitivity — DM attachments and non-public post media to the private disk, served through an authorization check | 7 | 8h |
| 8 | Unique index on `xp_ledger`; move guards inside the transaction; lock + conditional increment on coupon redemption | 22 | 4h |
| 9 | Bound the 5 unbounded list queries; paginate the public storefront products endpoint | 1 | 4h |
| 10 | Validate `UploadController::chunk` and enforce the byte budget; add `dimensions:` to the 3 image paths | 9 | 3h |

**Phase 1 total: ~40 hours.**

### Phase 2 — Within one sprint

Reorder `update-vps.sh` to backup → migrate → rollout with an `ERR` trap; add `.dockerignore` at both
contexts and prune the VPS builder cache; `throttleApi()` + a default limiter (closes 203 gaps) and
prefix every inline throttle; `trustProxies()` + nginx `real_ip_header` (P0-9); per-account login
limiter; wire the Sentry DSNs and the 5 missing `NEXT_PUBLIC_*` build args (**restores realtime — and
fix the Reverb port/vhost mismatch, a second independent break**); `Queue::failing()` → Sentry +
`queue:prune-failed`; `'after_commit' => true`; neutralise the 3 destructive `down()` migrations;
`(app)/error.tsx` + chunk-aware hard reload in `global-error.tsx`; ship a `php.ini`
(`memory_limit`, `upload_max_filesize`); Redis/PDO timeouts; `ViewerRelationships` helper + widen the
N+1 guard test; `SESSION_SECURE_COOKIE=true`; encrypt backups; root `.gitignore` patterns; add
`vendor/bin/pint --test` to CI; `composer update --lock`.

### Phase 3 — Within one quarter

Readiness endpoint + healthchecks on all containers (**decouple `/up` from Redis first**); CSP via
Next.js middleware; OpenTelemetry; correlation IDs; a real policy layer + Larastan level 5; queue
separation; circuit breakers at the 7 existing funnel methods; the missing indexes migration; convert
the `(app)` layout to a Server Component; frontend test runner; fix the status-endpoint envelope so the
maintenance banner works; retention pruning for `activity_logs`/`consents`/`failed_jobs`.

### Phase 4 — Backlog

TTL/invalidation cleanups, naming normalisation (`media_ids` → `media_ulids`), boolean prefix
consistency, dead-code removal, `noUncheckedIndexedAccess`, LICENSE file and copyright holder,
`THIRD-PARTY-NOTICES.md`, centralising the `/api/v1` segment.

## Standards Compliance Cross-Reference

| Standard | Status | Notes |
|----------|:------:|-------|
| `sre.md` — Health Checks | **FAIL** | No readiness endpoint; liveness not dependency-free |
| `sre.md` — OpenTelemetry | **FAIL** | No instrumentation at all; PHP/Laravel section explicitly applies |
| `sre.md` — Structured JSON logging + correlation IDs | **FAIL** | `json` channel exists but is unreachable in production; no correlation ID anywhere |
| `sre.md` — Trace sampling (10% prod) | **FAIL** | Sampling hardcoded to 0.0 |
| `devops.md` — Containers / CI / Makefile | **UNVERIFIED** | Standard returned HTTP 404; audited against CIS Docker Benchmark and general practice, stated per dimension |
| Go-specific mandates | **N/A** | lib-commons, lib-auth, mockgen, golangci-lint, Fiber/GORM/squirrel, `.go` headers, 17-target Makefile — no Go in this repo; each marked N/A with evidence |

## The pattern worth naming

Across 41 dimensions one theme recurs often enough to be the most actionable finding in this report:
**the correct technique is almost always already present somewhere in the codebase, applied once, and
not made policy.**

- `PollVoteService` guards its decrement in SQL; **seven other sites guard it with a stale in-memory read.**
- `ViewerReactions` is an exemplary bulk-hydration helper; **the profile-relationship N+1 sits beside it,
  unfixed, and the query-count test that would catch it scopes itself to the wrong tables.**
- `RecomputePostScore` is dispatched `->afterCommit()` at all three sites; **the notifications on the
  same call path are not.**
- `CourseController` writes `$product->store?->is_active`; **`ShopController` writes the same check
  without the null-safe operator, on a public URL.**
- 23 of 24 controllers guard `activeProfile`; **the 24th has a `@var Profile` docblock hiding that it doesn't.**
- `failover` cache and queue stores are **defined in config and wired to nothing.**
- `laravel/pint` is a dependency that **runs nowhere**.
- The shutdown-budget invariant is documented in prose and **holds for only one of the two queue drivers.**

This is not a knowledge problem. Every fix above already exists in the repo as a working example.
The highest-leverage investment is not any single fix — it is **making the existing good patterns
enforceable**: Larastan level 5, `Model::preventLazyLoading`, a `Vary` middleware, an architectural
test asserting every model-bound route authorizes, and widening the N+1 guard's table list. Those five
mechanically prevent most of the 559 findings from recurring.

---

## Per-Dimension Findings

### Batch 1

### Dimension 4: Bootstrap & Initialization

| Property | Value |
|----------|-------|
| **Score** | **3/10** (raw deductions −16.25) |
| **Status** | FAIL |
| **Standards Source** | `devops.md` UNAVAILABLE (404) — generic patterns used |
| **Issues Found** | 1 Critical, 6 High, 7 Medium, 3 Low |

**Summary:** The shutdown-budget work in `5ff25b1` has correct arithmetic and unusually good
inline documentation, but is **defeated in practice** by one directive. Startup does not fail
fast on any misconfiguration, and 5 of 6 production containers have no healthcheck despite
Laravel already exposing `/up`.

- Graceful shutdown: **Partially — configured but defeated.** `stop_grace_period: 150s` >
  `stopwaitsecs=120` > job runtime, and `retry_after=660` > `--timeout=600` are all correct.
- Shutdown grace: 150s for `api` only; `mysql`, `redis`, `web`, `nginx`, `certbot` all use the 10s default.
- Startup fails fast: **No.** No APP_KEY/APP_ENV/APP_DEBUG validation; boot exceptions swallowed.
- Healthchecks: **1/6 prod** (mysql only), 2/8 dev.

#### CRITICAL

**C1: `stopasgroup=true` defeats the shutdown budget, and the failure is then swallowed as success**
`apps/api/docker/supervisord.conf:49` + `apps/api/app/Jobs/ProcessVideoUpload.php:47-53`

- **Description:** `5ff25b1` added `stopasgroup=true` to stop ffmpeg being orphaned. But
  `stopasgroup` makes supervisord `killpg(pgid, SIGTERM)` — the signal reaches the **entire
  process group immediately at t=0**, not after `stopwaitsecs`. ffmpeg (reached via
  laravel-ffmpeg → php-ffmpeg → Alchemy BinaryDriver → Symfony `Process`, which uses `proc_open`
  without `setsid`) is in the worker's group and dies instantly. `->save()` throws;
  `ProcessVideoUpload.php:47-53` catches `Throwable`, logs a **warning**, and force-fills
  `status => STATUS_READY, thumb_path => null`. `handle()` returns normally, so the job is
  **acked successful** — never in `failed_jobs`, never retried, `retry_after` never redelivers.
- **Impact:** Every deploy permanently corrupts in-flight media. Users receive the untranscoded
  original (arbitrary codec/resolution, no H.264/AAC, no poster, null width/height/duration)
  marked READY — indistinguishable from success. The 120s/150s budgets never fire for the exact
  workload they were written for. `ProcessAudioUpload.php:35-40` has the identical shape.
- **Fix (all three needed):** (1) remove `stopasgroup=true` from `[program:queue]`, keep
  `killasgroup=true`; (2) re-throw on signal-terminated `ProcessFailedException` instead of
  degrading every `Throwable` to READY, and add `failed()` setting a distinct `STATUS_FAILED`;
  (3) move the budget onto the job class via `public int $timeout = 600; public bool $failOnTimeout = true;`.

#### HIGH

**H1: Duplicate-processing fix only hardened the `redis` connection** — `apps/api/config/queue.php:16,43`.
`'default' => env('QUEUE_CONNECTION', 'database')` with `database` `retry_after` = 90 < `--timeout=600`.
If `QUEUE_CONNECTION` is unset, the double-processing bug returns *worse* than before — `--timeout`
widened the window from 60s to 600s. `.env.prod.example:27` sets redis so the shipped path is safe,
but nothing guards it. **Fix:** raise `database`/`beanstalkd` `retry_after` to 660, or assert at boot.

**H2: New code goes live minutes before migrations run** — `scripts/update-vps.sh:53` vs `:67`.
`up -d --build` (L53) → nginx restart (L58) → full DB backup (L64) → `migrate --force` (L67). The
rebuilt api container serves traffic and consumes jobs against the **old schema** throughout. Under
`set -e` a migration failure at L67 aborts with new code already live and no rollback — unrecoverable
half-deploy. **Fix:** backup → migrate in one-shot `run --rm` → then roll out.

**H3: Every boot error silently discarded** — `apps/api/app/Providers/IntegrationSettingsProvider.php:35-38`.
Bare `catch (Throwable)` with no variable bound. The `Schema::hasTable` guard at L25 already covers the
documented case; what this actually hides is APP_KEY-rotation decrypt failures and DB drops. Result:
production silently falls back to `.env` — `payments.driver` reverts to `NullPaymentDriver` so
**checkouts stop charging**, and `observability.driver` reverts to `NullIssueTracker` so nothing is
reported. Zero log lines. **Fix:** log at error; re-throw in production when the table exists but read failed.

**H4: `config:cache` after boot is a no-op under `validate_timestamps=0`** — `apps/api/docker/opcache.ini:5`
+ `scripts/update-vps.sh:70`. php-fpm never re-stats files; workers keep serving stale config until the
next recreate. `deploy-vps.sh` never runs `config:cache` at all, so first install runs uncached.

**H5: certbot has no `restart` policy** — `docker-compose.prod.yml:95-100`. Every other prod service has
`restart: unless-stopped`. One transient failure or host reboot leaves it exited silently; 90 days later
TLS expires site-wide. No cert-expiry monitoring. **Highest impact-to-effort item in this dimension.**

**H6: Fixed `sleep 15` instead of readiness polling; no cleanup on partial failure** —
`scripts/deploy-vps.sh:99`. mysql's `start_period` is 60s, so on a cold VPS the `exec` fails and `set -e`
aborts — leaving a built stack, an empty database, fresh secrets in `.env.prod`, and a Let's Encrypt cert
already burned against the rate limit. L109/L116 use `|| true`, so failed VAPID generation or admin
creation still prints "Done! Your app is live".

#### MEDIUM

- **M1** `apps/api/bootstrap/providers.php:8-9` + `AppServiceProvider.php:122` — boot-order bug: the
  payment-safety warning reads `config('payments.*')` before `IntegrationSettingsProvider` overlays DB
  values, so an admin flipping PayFast to sandbox from the panel produces **no warning at all**, and it
  false-positives the other way.
- **M2** `docker-compose.prod.yml:55-56` — `api` starts before Redis accepts connections
  (`condition: service_started`, no prod redis healthcheck) while CACHE/QUEUE/SESSION all use redis.
- **M3** `docker-compose.prod.yml:38-59,61-72,74-93` — no healthcheck on `api`, `web`, or `nginx`.
  `restart: unless-stopped` only catches process exit, never a wedged php-fpm pool or stalled event loop.
  `/up` already exists and is unused.
- **M4** `docker-compose.prod.yml:80` — nginx gets SIGTERM (fast shutdown; SIGQUIT is the graceful one)
  with a 10s grace. With `client_max_body_size 25m`, every deploy aborts in-flight uploads.
- **M5** `apps/api/docker/supervisord.conf:63` — same `stopasgroup` defect on the scheduler. Worse:
  a signal-killed command may not release its `withoutOverlapping()` cache lock, and the default lock
  expiry is 24h — a scheduled command can be blocked for up to a day after a deploy.
- **M6** `apps/api/Dockerfile:37` — no entrypoint validation. Note `.env.prod.example:6` is
  `APP_KEY= # php artisan key:generate --show` — the unquoted trailing comment parses as an **empty
  value**, so hand-copying the template yields a stack that boots green then 500s on first session write.
- **M7** `apps/api/docker/supervisord.conf:39` — `numprocs=2`, single queue, 600s cap: two concurrent
  video uploads block all notification/mail/webhook delivery for ten minutes.

#### LOW

- **L1** `docker-compose.yml:80-94` — dev queue worker has no `stop_grace_period` and no `--timeout`,
  so dev cannot reproduce prod shutdown behaviour. This is how the class of bug reaches production unseen.
- **L2** `scripts/deploy-vps.sh:109-113` — VAPID private key written to `.vapid-keys.txt` in the repo tree,
  mode 600, cleanup left to a manual instruction.
- **L3** `docker-compose.prod.yml` — no resource limits on any service; runaway ffmpeg can starve MySQL.

#### What Was Done Well

- The budget arithmetic in `5ff25b1` is genuinely correct and the invariants are written down in
  `supervisord.conf:6-14` so a future edit can't silently break them.
- `stopsignal=QUIT` on php-fpm (`supervisord.conf:28`) — a subtle detail most Laravel Docker setups miss.
- `withoutOverlapping()` on every scheduled command, with an explicit note on why `onOneServer()` is
  deliberately deferred.
- MySQL healthcheck with `start_period: 60s` + `condition: service_healthy` correctly prevents the
  cold-start race.
- Secret scoping on the `mysql` service — only `MYSQL_*` passed, keeping APP_KEY/VAPID out of the DB container.
- Pre-migration backup in `update-vps.sh:60-64`, with an accurate note that `migrate:rollback` is not a
  backup because the encrypted-column widening's `down()` truncates ciphertext.
- `bind()` not `singleton()` for swappable drivers, with the reason documented.

---

### Dimension 1: Pagination Standards

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −23.5) |
| **Status** | WARN |
| **Issues Found** | 5 Critical, 4 High, 4 Medium, 2 Low |

**Summary:** A tale of two halves. The cursor-pagination architecture is genuinely exemplary — 29
endpoints, zero `OFFSET` scans on `posts`/`messages`/`comments`/`notifications`, deterministic
total ordering with unique tiebreakers everywhere, and no client-controllable page size (so the
classic `?per_page=999999` DoS is structurally impossible). But **34 of 63 list endpoints have no
pagination at all**, 18 of them with no row ceiling of any kind, and three mutually incompatible
response envelopes are in use. The score reflects the unbounded-query set, not the cursor work.

- Total list endpoints: **63** | cursor: **29** | offset: **0** | none: **34** (18 unbounded, 16 hard-capped)
- Client-controllable limit params: **0** (no unbounded-`per_page` DoS exists)

#### CRITICAL — the memory-exhaustion set

| # | Location | Issue |
|---|----------|-------|
| C1 | `app/Http/Controllers/Api/V1/GoalController.php:28-32` | `GET /me/goals` unbounded `->get()`; `POST /me/goals` has no per-profile cap, so one account can insert 100k rows and OOM both this and `GET /me/dashboard` (`DashboardController.php:24-28` repeats the query) |
| C2 | `app/Http/Controllers/Api/V1/BusinessNeedController.php:23-28` | `GET /me/business-needs` unbounded; `StoreBusinessNeedRequest` has no quantity cap. Rows fan out into C3 |
| C3 | `app/Services/Business/MatchmakingService.php:82-96` | `GET /business/matches` runs an unbounded candidate query with **three eager-loaded relations**, then `array_slice(…, 0, MAX_RESULTS)` at :156 caps only the *response*, not the *query* |
| C4 | `app/Http/Controllers/Api/V1/PurchaseController.php:24-38` | `GET /me/purchases` loads entire lifetime history with `product.store` eager-loaded, then serialises it all in PHP |
| C5 | `app/Http/Controllers/Api/V1/AccessTokenController.php:25-36` | `GET /me/tokens` returns every Sanctum token ever held; `POST /auth/token` mints one per device login and nothing prunes expired rows — and this is the page a user hits *during a security incident* |

#### HIGH

- **H1** `StoreProductController.php:23-28` + `ShopController.php:46-51` — vendor catalogues unpaginated.
  `ShopController::storeProducts` is the **public unauthenticated storefront route**
  (`routes/api_v1.php:396`) with a vendor-controlled row count: a vendor with 50k SKUs turns their own
  storefront URL into a DoS gadget anyone can trigger.
- **H2 (HARD GATE 1 violation)** Three incompatible envelopes: Shape A = 29 cursor endpoints returning
  `{data, links, meta{...next_cursor}}`; Shape B = 33 endpoints returning bare `{data:[...]}` with no
  `meta`; Shape C = exactly one, `AnalyticsController.php:92-96`, putting `next_cursor` at top level.
  No shared base class or trait exists to enforce a contract.
- **H3** `apps/web/src/components/insights/insights-view.tsx:101-103` — client types `/analytics/posts`
  as `Paginated<T>` (`lib/api/types.ts:123-128`) but that endpoint has no `meta` key. Doesn't crash only
  because line 108 never touches `.meta`; the first "load more" button gets
  `Cannot read properties of undefined`. Also silently drops pages 2+.
- **H4** Eight endpoints silently truncate with no `next_cursor` and no error — `OrderController.php:25`
  (`/me/orders`, cap 50) is a **financial record**: order 51 becomes permanently invisible.
  Also `OrderController.php:50`, `WellnessController.php:42`, `ChallengeController.php:28`,
  `MasterclassController.php:29`, `ShopController.php:26` (caps the whole marketplace at 50 stores),
  `Corporate/SupplierController.php:40`, `GeoController.php:73`.

#### MEDIUM

- **M1** `apps/web/src/components/posts/post-list.tsx:26-30` — the client sends `limit=10` in low-data
  mode but **no endpoint reads it** (verified: zero matches for `input('limit')`/`'per_page'` in
  `apps/api/app`). Users on metered/2G connections in the target market get the full 20-item payload
  with full eager relations while the UI claims data-saving. The feature is dead code.
- **M2** No endpoint validates the `cursor` parameter, and `bootstrap/app.php:40-46` registers no render
  callback for pagination faults — a corrupt cursor silently rewinds to page 1 or surfaces as a 500.
- **M3** `LessonController.php:32-40`, `WellnessController.php:25-29`, `TopicController.php:106-111` —
  admin-curated catalogues fetched entirely and uncached (unlike `TopicController::tree` and
  `BusinessCategoryController::index`, which are cached).
- **M4** `ProfileMemberController.php:107-119`, `StoreCourseController.php:26` — unbounded nested
  collections; team size and curriculum depth are user-controlled with no cap.

#### LOW

- **L1** Cursor pagination on genuinely low-volume settings screens (`BlockController.php:28`,
  `MuteController.php:28`, `FollowRequestController.php:25`, `CampaignController.php:28`). Note
  `BlockController`'s `whereIn(subquery)` shape orders on `profiles.id`, not block recency, so newly
  blocked profiles don't appear at top.
- **L2** `MyProfileController.php:19-24` unbounded, but profile creation is gated; lowest priority.

#### What Was Done Well

- **Zero offset pagination on any high-volume table.** The single most important thing to get right,
  and it is right without exception.
- **Every cursor query has a deterministic total ordering with a unique tiebreaker** (`published_at desc, id desc`
  etc.). Without the trailing `id` these would drop or duplicate rows across pages — the subtle part, handled consistently.
- **Ad injection is explicitly designed not to corrupt the cursor** (`FeedService.php:118-124`): promoted
  posts splice in only before the final organic item and never anchor the cursor. A genuinely hard
  interaction, reasoned through and commented.
- **`SearchController.php:91-96` documents why `/search/posts` stays on a LIKE query** rather than Scout:
  Scout's database engine can't `cursorPaginate` and `->keys()` would materialise every matching id.
  Choosing the scalable path over the convenient one.
- Session-scoped dedupe on the ranked feed avoids the standard score-ranked-cursor empty-page pitfall.
- Client dedupes appended pages by `ulid` and discards responses from a superseded list identity.
- Pagination behaviour is under test (`ProfilePostsTest.php:95-118` walks a cursor to exhaustion).

---

### Dimension 8: SQL Safety

| Property | Value |
|----------|-------|
| **Score** | **8/10** (raw deductions −3) |
| **Status** | PASS |
| **Issues Found** | 0 Critical, 0 High, 4 Medium, 4 Low |

**Summary:** The strongest dimension audited so far. **46 raw-SQL call sites, 7 reachable by user
input, and all 7 use positional `?` bindings — zero confirmed injection vulnerabilities.** Critically,
there is **no dynamic `orderBy` from request input anywhere**, which is the most common real-world
Laravel API SQLi. Migrations and seeders are 100% schema-builder clean. Remaining findings are LIKE
wildcard handling, not injection.

- Raw SQL call sites: **46** | user-reachable: **7** (all bound) | dynamic orderBy from input: **0**
- Dynamic table/column names from user input: **0** | **Confirmed injection vulnerabilities: 0**

#### MEDIUM

- **M1** `SearchController.php:101` — unescaped LIKE wildcards in post search. `q` is validated for
  type/length only; `%` and `_` pass through. Payload `?q=%%` yields `LIKE '%%%'`, matching every
  published post — an unbounded scan of the largest table. Cheap DB-CPU DoS. Not injection (bound).
- **M2** `SearchController.php:56-57` — same class in topic typeahead, bounded by `LIMIT 6`.
- **M3** `ProfileSearchController.php:35-36` — same in @mention typeahead; `?q=%` returns an arbitrary
  page of profiles instead of a prefix match. Bounded by `LIMIT 8`.
- **M4** Laravel Scout database engine inherits the same wildcard behaviour. `DirectoryService.php:46`
  materialises `->keys()` for every match, so `?q=%` loads every business profile id into memory.

#### LOW

- **L1** `PostStatsService.php:59` — `$metric` interpolated into `DB::raw`. Safe today (allow-listed
  against `self::METRICS` at :41, all five callers pass class constants), but guard and interpolation
  are 18 lines apart. Prefer `->increment($metric, $by)`.
- **L2** `app/Support/Sql.php:16-25` — column names interpolated into the returned haversine fragment.
  All three callers pass literals; add an identifier regex assertion so it's safe by construction.
- **L3** Increment-by-concatenation (`DB::raw('col + '.$int)`) at `AdTrackingService.php:64`,
  `GamificationService.php:92`, `ShopStatsService.php:29,43` — all `(int)`-cast and safe, but the
  pattern reads as unsafe and invites copy-paste where the cast is dropped.
- **L4** `scripts/restore-vps.sh:79` — shell interpolation of `$DB_NAME`/`$DB_USER` into `DROP DATABASE`.
  Operator-run, not remotely reachable, but a backtick in `DB_NAME` would break out.

#### What Was Done Well

- All 7 user-reachable raw-SQL sites use positional bindings — not one interpolates request data.
- **No dynamic `orderBy` from request input anywhere** — feed, search, directory, leaderboard, shop,
  opportunities and every admin list use hardcoded sort columns; admin sorting goes through Filament's
  allow-listed table definitions.
- Migrations, seeders and factories are 100% clean — zero `DB::statement`/`DB::raw`/`unprepared`.
- **The wildcard-escaping fix already exists as a local idiom** at `ResourceController.php:38` and
  `Corporate/SupplierController.php:34` — the fix is applying a known-good pattern, not inventing one.
- Dynamic identifiers consistently allow-listed at the boundary (`PostStatsService::METRICS`,
  `MasterResetService::CONTENT_TABLES`, `EventRsvpService::column()`, `AnalyticsService::ALLOWED_DAYS`).
- All numeric values reaching raw expressions are `(int)`/`(float)`-cast at the interpolation point;
  geo inputs are `numeric` + `between:`-validated before reaching the haversine fragment.

---

### Dimension 11: Telemetry & Observability

| Property | Value |
|----------|-------|
| **Score** | **2/10** (raw deductions −19) |
| **Status** | FAIL |
| **Standards Source** | `sre.md` (loaded) — this standard explicitly covers PHP/Laravel and TypeScript |
| **Issues Found** | 3 Critical, 5 High, 4 Medium, 2 Low |

**Summary:** The most serious finding of Batch 1. Sentry **exists in code and is wired with genuine
care** (PII scrubber, `send_default_pii => false`, Session Replay deliberately omitted) but is
**non-functional in production at every layer** — and it fails *silently*, which is worse than a
known absence. Separately, the `sre.md` HARD GATE for OpenTelemetry is not met at all.

- OpenTelemetry (`opentelemetry-auto-laravel`): **ABSENT** — 0 occurrences in `composer.lock`, no
  `OTEL_*` var anywhere, no collector service. **HARD GATE FAILED.**
- Error tracking: present in code, **inert in production** (see C2/C3).
- Structured JSON logging: channel exists but is **not the active production channel**.
- Correlation IDs: **None** — zero matches for `X-Request-Id`/`request_id`/`correlation` in either app.
- Sampling: hardcoded **0.0** (tracing off), against a mandated 0.1.

#### CRITICAL

**C1 (HARD GATE): No OpenTelemetry; no distributed tracing exists** — `apps/api/composer.json:8-23`.
No OTLP exporter, no collector endpoint, no resource attributes. With Next.js → nginx → php-fpm →
MySQL/Redis/queue workers, four supervisord worker processes, long transcode jobs and an external AI
gateway, latency regressions are undiagnosable — you can see *that* something is slow, never *where*.

**C2: The `web` container receives no environment at all, so web error tracking is completely dead** —
`docker-compose.prod.yml:61-72`. The `api` service has `env_file: .env.prod` (L49); `web` has **neither
`env_file` nor `environment`**, and its `build.args` pass only the four `NEXT_PUBLIC_API_URL`/Reverb
vars — `apps/web/Dockerfile:15-18` declares matching `ARG`s for exactly those and nothing else. So
every `Sentry.init({ enabled: Boolean(dsn) })` evaluates `enabled: false`. `global-error.tsx:17` and
`client.ts:138` call `captureException` into a **no-op SDK**. React render crashes, RSC errors and every
API 5xx are silently discarded. `docs/BUILD-STATE.md:65` already flags this and it remains unfixed.

**C3: No `SENTRY_LARAVEL_DSN` in the production env template** — `.env.prod.example`. `apps/api/.env.example:19`
defines it, but the file the deploy actually copies does not contain any `SENTRY_*` key. `config/sentry.php:27`
resolves to `null` → SDK inert. The only escape hatch is a super admin pasting a DSN into the Filament
Integrations page — undiscoverable, unversioned, and itself swallowed by the bare `catch (Throwable)` at
`IntegrationSettingsProvider.php:35` (cross-references Dimension 4 H3).

#### HIGH

- **H1** `config/logging.php:22` + `.env.prod.example:12` — the `json` channel is unreachable in
  production. `LOG_CHANNEL=stderr` bypasses the stack entirely, and `LOG_STDERR_FORMATTER` is undefined
  so Monolog falls back to `LineFormatter`. 19 `Log::*` sites emit unparseable text, and with
  `LOG_LEVEL=warning` you get a wall of prose.
- **H2** No request correlation IDs anywhere — no middleware, no Monolog processor, no client header.
  A user-reported failure cannot be traced from browser → Next.js → Laravel → queue job. Every incident
  becomes manual timestamp correlation across four log streams.
- **H3** `apps/web/src/lib/api/client.ts:77,122-127` — the **full error response payload** is attached to
  `ApiError` and sent to Sentry. The breadcrumb at :129-136 is correctly scrubbed, but the exception
  object is not. `sendDefaultPii: false` only governs SDK-collected data, not developer-attached
  properties. Any 5xx echoing validation bags or a serialized model transmits it. POPIA exposure.
- **H4** `app/Observability/SentryScrubber.php:14` vs `:58-87` — **the docblock claims breadcrumb
  scrubbing the code does not perform.** It handles `getRequest()`, `getExtra()`, `getTags()` but never
  touches `getBreadcrumbs()`. sentry-laravel auto-records SQL/cache/queue breadcrumbs; `config/sentry.php`
  deliberately leaves all other options at package defaults, so the breadcrumb surface is entirely
  unpinned. The false docblock makes reviewers believe this is covered.
  `tests/Unit/SentryScrubberTest.php` has zero breadcrumb assertions.
- **H5** No trace context propagation Next.js → Laravel. Zero `traceparent`/`sentry-trace`/`baggage`
  occurrences. Browser and API errors land as unrelated events.

#### MEDIUM

- **M1** `config/sentry.php:39` — sampling 0.0 against a mandated 0.1, mirrored across all four SDK
  configs. Comment cites free-tier quota; if that's the real constraint it should be a documented
  accepted deviation, not a silent 0.
- **M2** No application metrics — only `mysql` has a healthcheck; `api`/`web`/`nginx` have none. No
  `/metrics`, no queue depth, no job duration, no payment success rate.
- **M3** `NullIssueTracker` is the production default and `OBSERVABILITY_ALERT_SECRET` is unset, so the
  alert-triage loop documented in `apps/api/docs/observability.md:22-34` is inoperative — the webhook
  403s every request (fail-closed).
- **M4** Source maps never uploaded in CI (`.github/workflows/ci.yml` has zero `SENTRY` references), so
  production stack traces will be unreadable minified output.

#### LOW

- **L1** Span naming convention vacuously non-compliant — no spans exist anywhere to name.
- **L2** `SENTRY_RELEASE`/`SENTRY_ENVIRONMENT` in no env template; without a release marker you cannot
  attribute a regression to a deploy.

#### What Was Done Well

- `config/sentry.php:35,42` + `SentryScrubber` is genuinely careful PII work. Using an
  `[class, method]` array callable rather than a closure so `config:cache` can still serialise the
  config — documented inline — is a real, non-obvious correctness detail.
- `REDACT_KEYS` covers substring matches and SA-specific PII (`id_number`, `passport`, `iban`),
  matching the stated POPIA posture.
- Session Replay deliberately omitted with the reasoning recorded inline — the right call for a
  POPIA-scoped social app.
- `client.ts:129-136` records method/path/status only, explicitly excluding the body, and downgrades
  4xx to breadcrumbs so they don't drown the error stream. Correct instinct.
- `bootstrap/app.php:44-46` guards `Integration::handles()` behind `class_exists()`, so removing the
  SDK cannot break boot.
- `apps/api/docs/observability.md` is an unusually honest design doc and correctly labels the web DSN
  as build-time-only; `docs/BUILD-STATE.md:65` independently flags the same Dockerfile defect.

---

### Auditor Verification Note — conflicting explorer findings, resolved

Two explorers disagreed on `apps/api/docker/supervisord.conf:44-50`. The Runtime Safety explorer
praised `stopasgroup`/`killasgroup` as "unusually well-reasoned"; the Bootstrap explorer called it
the CRITICAL defect. **The auditor read the file directly and resolves in favour of the Bootstrap
explorer.**

Confirmed at `supervisord.conf:44-50`: `stopsignal=TERM`, `stopwaitsecs=120`, `stopasgroup=true`,
`killasgroup=true`. Supervisord sends `stopsignal` **at t=0** — to the whole process group when
`stopasgroup` is set — then waits `stopwaitsecs` before escalating to SIGKILL. So ffmpeg receives
SIGTERM immediately and exits on its default handler; the 120s budget is never spent on it. The
Runtime Safety explorer endorsed the *comment's stated intent* without analysing the interaction.

Confirmed at `ProcessVideoUpload.php:45-53`: `catch (Throwable $e)` → `Log::warning` →
`forceFill(['status' => Media::STATUS_READY, 'thumb_path' => null])` → normal return. Any transcode
failure is acked as success. **Both halves of C1 are verified against source.**

Note the two explorers *independently agreed* that `Media::STATUS_FAILED` is declared
(`app/Models/Media.php:28`) but never assigned anywhere in the codebase — corroborating evidence
from separate search paths.

---

### Dimension 3: Route Organization

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −13) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 6 High, 6 Medium, 4 Low |

**Summary:** The auth hard gate **passes for writes** — every one of the 5 unauthenticated mutating
endpoints verifies a cryptographic signature and fails closed. It **fails for reads**: three routes
expose profile and social-graph data anonymously and unthrottled. Separately, `throttleApi()` is
never called, so ~200 of 251 routes have no rate limit at all.

- Total routes: **253** (251 in `api_v1.php`) | behind auth: **229/251** | controllers: **92**
- `apps/web` has **zero** App Router route handlers and no `middleware.ts`

#### HIGH

- **H1** `routes/api_v1.php:153-156` — anonymous, unrate-limited social-graph enumeration.
  `profile.active` (`SetActiveProfile.php:14-16`) only *resolves* a profile when a user is present;
  it never rejects. No `auth:sanctum`, no `not_banned`, no `throttle`. For a non-private profile
  `Profile::isViewableBy(null)` returns true, so `/profiles/{handle}/followers` and `/following`
  return full cursor-paginated lists to anonymous callers. Compare the deliberately-designed twin at
  `:125-127` which *is* `throttle:60,1` and regression-tested for it
  (`tests/Feature/Public/PublicEndpointsTest.php:128-130`). An unauthenticated script can walk
  followers → following recursively at unlimited rate and reconstruct the entire member social graph.
  **POPIA-reportable scraping exposure.**
- **H2** `bootstrap/app.php:27-39` — `throttleApi()` is never called and no `RateLimiter::for('api')`
  exists. Laravel 12's `api` group defaults to `SubstituteBindings` only, so **every route without an
  explicit `throttle:` has no limit** — including all feeds and all search, which fan out to expensive
  queries. The nine well-designed named limiters cover ~50 routes; ~200 are wide open.
- **H3** `ProfileResource.php:73-75` reached from the unauthenticated `:154` — `city`/`country_code`
  are populated only on explicit opt-in (`ProfileLocationController.php:33-40` sets `share_location`),
  but `ProfileResource` **never reads `share_location`** for third-party viewers. The purpose-built
  `PublicProfileResource.php:20-41` deliberately omits city, country, journey_stage, xp_total and
  badges — all of which the unauthenticated route *does* return. The privacy review done on one
  resource doesn't protect the endpoint people actually hit.
- **H4** `routes/api_v1.php` is a single 533-line, 251-route, 92-import monolith. The `auth:sanctum`
  group spans 371 lines, so reviewers can't see which middleware a route inherits — which is exactly
  how H1 reads today.
- **H5** Duplicate parallel implementations of the same two reads (`/public/profiles/{handle}` vs
  `/profiles/{handle}`), with **two different privacy walls**: the public one 404s a private profile,
  the other returns a `limited` payload and never calls `authorizeListAccess`. Any future privacy
  change must be made twice or it silently regresses.
- **H6** 35 byte-identical private `activeProfile()` helpers across controllers; no
  `app/Http/Controllers/Concerns/` directory exists.

#### MEDIUM

- **M1** RPC verbs in paths (`POST …/update`, `POST me/store` for an upsert) — `:199,201,203,435,399`.
- **M2** Inconsistent owner-scoping: collection under `me/`, items at top level (`:326-329` and 3 more).
- **M3** Two naming conventions for the same concept — `notifications/unread-count` (`:493`) vs
  `me/unread-messages-count` (`:522`).
- **M4** `:148-150` signed download bypasses the `feature:shop` flag — with shop dark-launched off,
  every other shop route 404s while signed download URLs keep serving product files.
- **M5** `:112-117` — `web` middleware nested inside the `api` stack, so `/api/v1/auth/*` carries a
  session-cookie contract the rest of the API does not; also the only two `auth` routes without `throttle:auth`.
- **M6** `apps/web` has no server-side route protection. Gating is entirely client-side in
  `(app)/layout.tsx:55-60`, and `RESERVED_SEGMENTS` (`lib/public-routes.ts:2-9`) is hand-maintained —
  a new top-level route like `/analytics` would be treated as a profile handle.

#### LOW

- **L1** `apps/web/next.config.ts:64` `tunnelRoute: "/monitoring"` silently creates an
  unauthenticated POST endpoint proxying bodies to Sentry ingest; legitimate, but in no route inventory.
- **L2** `:395` — controller method named `store` bound to a `GET`, inverting Laravel's convention.
- **L3** `routes/web.php:5-7` — leftover default `welcome` view closure on an API-only service.
- **L4** `:183` vs `:197` — the same entity addressed under two `cohorts/{cohort}` namespaces.

#### What Was Done Well

- **The write gate holds without exception.** All 5 unauthenticated mutating endpoints verify
  signatures and fail closed: `AlertWebhookController.php:41-43` (blank secret → reject),
  `MuxStreamDriver.php:122-128` (fails closed outside local/testing, logs the misconfiguration),
  `PayFastDriver.php:57-78` (signature + out-of-band postback + exact amount match). The signed
  download puts the buyer id *inside* the signature so it can't be tampered.
- **Single centralised registration point** — no routes hidden in providers, controllers or config
  (`grep "Route::"` over `app/` and `config/` returns nothing).
- **Zero business logic in route files**; all 251 bind to a controller or invokable.
- **Clean DI** — zero inline service construction across all 92 controllers.
- **`EnsureFeatureEnabled.php:19` returns 404, not 403** — no existence leak on dark-launched features.
- **No route shadowing**, verified programmatically; static segments consistently registered before
  their `{param}` siblings.
- **Broadcast channels properly authorised** (`channels.php:14-19,40-48,63-65`) — no channel trusts a
  client-supplied identifier.

---

### Dimension 5: Runtime Safety

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −11.25) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 5 High, 6 Medium, 3 Low |

**Summary:** `APP_DEBUG` discipline is exemplary and closed at four independent layers — the single
most common Laravel production leak, and it is not present. Debug-statement hygiene is perfect. The
gap is failure *containment*: one error boundary for 56 pages, and **0 of 7 queue jobs implement
`failed()`**.

- APP_DEBUG in production: **`false`, verified at four layers** — `.env.prod.example:7`,
  `config/app.php:42` (fails safe if key absent), never touched by `deploy-vps.sh:63` sed, and
  `filp/whoops`/`nunomaduro/collision` are `require-dev` with `--no-dev` install (`Dockerfile:6`),
  so the Ignition page isn't even in the prod image.
- React error boundaries: **1** (`app/global-error.tsx`) | Next.js `error.tsx`: **0** | `not-found.tsx`: **0**
- Queue jobs with `failed()`: **0/7** | declaring own `$tries`/`$backoff`: **2/7**

#### HIGH

- **H1** `apps/web/src/app/(app)/layout.tsx:53` — no `error.tsx` for the main app shell. Any uncaught
  throw in any of 56 pages bubbles past the layout to `global-error.tsx`, which **by design replaces
  the root layout with its own `<html>/<body>`** — unmounting navigation, theme, locale, websocket and
  notification providers. On an installed PWA there is no browser back button, so the only escape is
  force-quitting; `reset()` re-renders the same crashed subtree, so a deterministic error loops.
- **H2** `ProcessVideoUpload.php:24` — no `failed()`. The `catch` at :47 cannot fire for the failures
  that matter (600s worker timeout, PHP OOM, deploy SIGKILL) because the process dies outside the
  `try`. After 3 attempts the job lands in `failed_jobs` leaving `media.status = 'processing'`
  **permanently**. `Media::STATUS_FAILED` is declared (`Media.php:28`) and **never assigned anywhere**.
  `PruneUploadSessions` sweeps only `UploadSession`, not `Media`, so the orphaned file is never
  reclaimed from the volume. The client gives up after 5 min and the user sees a spinner die silently.
- **H3** `DeliverWebhook.php:18` — good `$tries`/`$backoff`, but no `failed()`. When a customer's CRM
  endpoint rotates a key, every contact event burns 3 attempts + 370s backoff and vanishes.
  `WebhookEndpoint::is_active` is never flipped, so fan-out continues indefinitely against a dead host
  with zero operator signal.
- **H4** `.env.prod.example` has no Sentry DSN key — corroborates Dimension 11 C3 from an independent
  search path. Compounded: `docker-compose.prod.yml` sets **no `logging:` driver options on any
  service**, so the default `json-file` grows unbounded until the VPS disk fills — taking MySQL, Redis
  and the workers down together.
- **H5** No failed-job monitoring or pruning anywhere. Zero hits for `Queue::failing`, `JobFailed`,
  `queue:retry`, `queue:prune-failed` across the entire stack. The `failed_jobs` table exists and is
  written to, but nothing reads it, alerts on it, or trims it.

#### MEDIUM

- **M1** 5 of 7 jobs declare no `$tries`/`$backoff`, inheriting them from `supervisord.conf:38`.
  Correctness depends on an infra file: `composer.json scripts.dev` runs `queue:listen --tries=1`,
  giving different semantics. `ProcessVideoUpload` gets a 3s backoff — it will re-OOM twice in 6s.
- **M2** No `.dockerignore` at either build context. `apps/api/Dockerfile:29` is `COPY . .`, so a
  developer's gitignored `apps/api/.env` (created by `composer.json scripts.setup` **with
  `APP_DEBUG=true`**), `storage/*.key` and `.git` are baked into any locally-built image. Not a live
  leak today (compose `env_file` wins at runtime, and deploys build from a fresh server clone).
- **M3** No `php.ini` in the image — only `opcache.ini` is copied. `php:8.3-fpm-alpine` ships no active
  `php.ini`, so `memory_limit` falls back to 128M for FPM *and* the CLI queue workers. Large uploads
  through the Intervention pipeline hit `Allowed memory size exhausted` — an unrecoverable fatal that
  kills the worker, feeding directly into H2's stranded-media path.
- **M4** `routes/console.php:16-30` — `withoutOverlapping()` with no explicit expiry (default 1440
  min). A hard-killed scheduler leaves the Redis lock held and `posts:publish-due` — the everyMinute
  job that publishes user content — stops running for **24 hours** with no error anywhere.
- **M5** `IntegrationSettingsProvider.php:34` blanket `catch (Throwable) {}` (also Dimension 4 H3).
  Related silent swallows: `TenderImporter.php:131`, `MuxStreamDriver.php:61`, `ValidatesScheduledAt.php:22`.
- **M6** 11 `.catch(() => {})` sites in `apps/web/src`. Several are legitimate fire-and-forget cleanups,
  but `checkout-result-view.tsx:57` swallows a payment-confirmation read and `cookie-consent.tsx:25`
  swallows a **POPIA consent write** — a dropped consent record produces no telemetry at all.

#### LOW

- **L1 — Debug-statement hygiene is perfect.** Zero `console.log`/`console.error`/`debugger` across all
  of `apps/web/src`; zero `dd()`/`dump()`/`var_dump()`/`print_r()`/`ray()` across `apps/api`; zero
  `exit()`/`die()` in any request path.
- **L2** `deploy-vps.sh` never runs `config:cache` while `update-vps.sh:70` does — first-boot and
  subsequent-boot behaviour differ.
- **L3** No `not-found.tsx`/`loading.tsx` anywhere; a 404 in the installed PWA renders unbranded
  framework chrome with no way back to the shell.

#### What Was Done Well

- **APP_DEBUG discipline closed at four layers** — the single most common Laravel production leak.
- **The service worker has a real offline fallback** (`sw.ts:126-134` registers `/~offline` and the
  page exists). The `NetworkOnly` guard at `sw.ts:120-122`, with its inline explanation of the
  `X-Profile-Id`-not-in-cache-key leak, is genuinely excellent defensive work.
- `bootstrap/app.php:44` guards Sentry on `class_exists` so removing the SDK can't break boot;
  `instrumentation.ts` exports `onRequestError` so nested RSC errors are forwarded.
- `PayFastWebhookController.php:43,73,79` uses `report($e)` rather than swallowing — payment-path
  exceptions reach the handler.
- `AppServiceProvider::warnOnRiskyPaymentConfig()` proactively logs PayFast sandbox-in-production and
  missing-passphrase conditions — a runtime safety check most codebases don't have.

---

### Dimension 6: Auth Protection

| Property | Value |
|----------|-------|
| **Score** | **3/10** (raw deductions −10.75) |
| **Status** | FAIL |
| **Standards Source** | `security.md` not in the always-fetch set; audited against intent |
| **Issues Found** | 1 Critical, 3 High, 4 Medium, 5 Low |

**Summary:** Token expiry and revocation (the `1b076f6` commit) **verified genuinely implemented and
tested**. Mass assignment is clean and cannot escalate privilege. But **P0-5 account pre-hijacking is
CONFIRMED UNFIXED and is a live account-takeover path**, and the two actions a user takes *because*
they believe they are compromised — logout and password reset — revoke nothing.

- Protected routes: **229/251**; all 22 unauthenticated routes deliberate and walled
- Token expiration: **YES, enforced** — `config/sanctum.php:60` (90d global guard check) + per-row
  `expires_at` (`TokenController.php:36-39`) + scheduled pruning (`console.php:30`) + indexed column
  + test evidence (`TokenTest.php:70`)
- Token revocation: **PARTIAL** — self-service, ban, moderation and deletion all revoke; **logout and
  password reset do not**
- **OAuth account-linking: VULNERABLE** | Login throttling: present but defeated in production

#### CRITICAL

**C1 (P0-5): Account pre-hijacking via unverified email + OAuth auto-link — CONFIRMED UNFIXED**
`apps/api/app/Services/AuthService.php:51,62-63` — **verified directly by the auditor against source.**

```php
$user = $email ? User::query()->where('email', $email)->first() : null;   // :51 — email string only
...
} elseif ($user->email_verified_at === null) {
    $user->forceFill(['email_verified_at' => now()])->save();             // :62-63
}
```

- Line 51 matches on the **email string alone** — no `whereNotNull('email_verified_at')`, no check of
  the provider's own `email_verified` claim (the Socialite user is consumed raw at
  `SocialAuthController.php:28`).
- Lines 62-63 make it strictly worse: they **launder the attacker's unverified account into a verified
  one** using the victim's OAuth assertion.
- The precondition holds because **email verification does not exist anywhere**: `User.php:17` does
  not implement `MustVerifyEmail`; `register()` never sets `email_verified_at`; login and token issue
  never check it; zero hits for `MustVerifyEmail|VerifyEmail|middleware('verified')` across
  `app/`, `config/`, `routes/`.
- `RegisterRequest.php:28`'s `Rule::unique('users','email')` means the squat also **blocks** the victim
  from registering normally, funnelling them to "Sign in with Google".
- **The test suite encodes the vulnerable behaviour as correct**: `tests/Feature/Auth/SocialAuthTest.php:44-58`
  asserts `User::count()->toBe(1)` and `assertAuthenticatedAs($existing)`.

**Exploitation:** attacker registers `victim@corp.com` with a chosen password (usable immediately, no
verification mail) → victim later clicks "Continue with Google" → `:51` finds the attacker's row,
attaches the Google identity, back-fills `email_verified_at` → victim is now logged into the
attacker's account, and all subsequent posts, DMs, purchases, business profiles and ESD corporate data
accumulate there. The attacker retains password login and can mint 90-day bearer tokens at will.
**Full, persistent account takeover.**

**Fix:** (1) require `whereNotNull('email_verified_at')` on the match **and** the provider's
`email_verified` claim; (2) **delete the `elseif` at :62-63** — an OAuth login must never verify a
pre-existing local email it did not create; (3) implement `MustVerifyEmail` properly; (4) invert the
assertion in `SocialAuthTest.php:44-58` and add a regression test for the pre-hijack chain.

#### HIGH

- **H1** `LoginController.php:48-60` — **logout does not revoke the bearer token.** It calls
  `Auth::guard('web')->logout()` (session guard only); `currentAccessToken()->delete()` is absent. A
  bearer client gets **200 "Logged out."** while its token stays valid for the balance of 90 days.
  `LoginTest.php:59-65` asserts only `assertOk()`, so the gap is untested. A user logging out on a
  borrowed device leaves DMs, orders and `GET /me/export` reachable.
- **H2** `PasswordResetController.php:43-53` — **password reset revokes neither tokens nor sessions.**
  Rotating `remember_token` (:48) invalidates remember-me cookies only. The `$user->tokens()->delete()`
  pattern appears at four other sites in this codebase but not here. An attacker who minted a 90-day
  token survives the victim's password reset — the one action taken *because* they believe they're
  compromised.
- **H3** `AppServiceProvider.php:82-84` — `throttle:auth` keys on `$request->ip()`, but there is **no
  `trustProxies()`** (`bootstrap/app.php:27-39`) and **no nginx `real_ip_header`**. Production sits
  behind Cloudflare, so all requests present an edge IP: 5/min becomes a **single shared bucket for
  the entire user base**. Consequences: brute-force pools with legitimate traffic; one abuser 429s
  every real user out of login (self-DoS); an attacker on a different edge gets a fresh bucket. There
  is also **no per-account limiter**, so password spraying is undetected. This is P0-9 confirmed live.

#### MEDIUM

- **M1** No email verification anywhere; an account holding an email the user doesn't control can
  create business profiles, submit B-BBEE/CIPC/ID verification documents, transact, open DMs, and call
  `GET /me/export` (full personal-data export, no re-authentication).
- **M2** `PasswordResetController.php:23-32` — **the reset flow is broken and leaks user existence.**
  Laravel's stock notification resolves `route('password.reset')`, which **does not exist** (zero hits
  across `routes/`, `app/`, `resources/`; no `createUrlUsing()` override; no reset page in
  `apps/web/src/app/(auth)/`). A real email → `RouteNotFoundException` → 500; a non-existent email →
  short-circuits to 200. That status differential is a clean, unthrottled **user-enumeration oracle**,
  and the flow is simultaneously unusable. Both tests call `Notification::fake()` first, so `toMail()`
  never executes and CI stays green.
- **M3** `config/session.php:172` — `SESSION_SECURE_COOKIE` is absent from `.env.example` and all
  compose files → `null` → falsy → the session cookie ships **without `Secure`**. `HttpOnly` and
  `SameSite=lax` are fine. nginx's `fastcgi_param HTTPS on` fixes URL generation but does *not* set
  the cookie attribute.
- **M4** `remember: true` on both login paths creates persistent sessions with neither expiry nor
  revocation — explicitly exempt from the 90-day window per `config/sanctum.php:49,56`.
  `/me/tokens` enumerates only `personal_access_tokens`, so **"revoke all devices" does not revoke the
  device most users are on.**

#### LOW

- **L1** `config/sanctum.php:60` casts to `(int)`, so `SANCTUM_EXPIRATION_MINUTES=0` yields "never
  expires" — the exact regression the change was meant to prevent, reachable by a typo.
- **L2** 90 days is long for a `['*']`-ability, non-rotating token with no re-auth step.
- **L3** `ProfileController.php:19-25` (`show`) omits the `authorizeListAccess()` its siblings perform;
  safety depends entirely on the resource, and banned users' profiles are still returned here.
- **L4** Unthrottled unauthenticated endpoints (cross-references Dimension 3 H2).
- **L5** Filament admin-toggle guards live in `visible()` presentation config rather than a `UserPolicy`.

#### What Was Done Well

- **Token expiry and revocation are genuinely, verifiably implemented** — global guard check, per-row
  `expires_at`, scheduled pruning, indexed column, and test coverage. The commit's claim holds.
- **Mass assignment is clean and cannot escalate privilege.** `User.php:27-34` `$fillable` excludes
  `is_admin`, `is_super_admin`, `banned_at`, `email_verified_at`; every mutation goes through
  `forceFill()` inside a super-admin-gated action. `UpdateMeRequest.php:16-20` allows only
  locale/timezone/settings.
- **Token management is thoughtfully built** — `destroy()` scopes to the user's own tokens so
  cross-user IDs 404 rather than leaking existence (tested); `destroyAll()` deliberately includes the
  calling token; revocation is throttled and audit-logged.
- **Ban enforcement is layered and revokes credentials** — middleware on every authenticated route
  plus checks at login, token issue and social callback, and banning actually deletes tokens.
- **Profile isolation enforced at the middleware boundary** — `SetActiveProfile.php:25-27` rejects any
  `X-Profile-Id` the user cannot access; broadcast channels re-verify independently.
- **Credentials handled correctly** — uniform `auth.failed` on both unknown-user and wrong-password,
  `! $user->password` blocks password login on OAuth-only accounts, `'password' => 'hashed'` cast,
  `PasswordRule::default()`, and stock reset tokens (hashed at rest, single-use, 60-min expiry).
- **CSRF/CORS correct for the SPA** — `statefulApi()`, origin locked to `FRONTEND_URL` with no
  wildcard and no `allowed_origins_patterns`.
- Account deletion requires re-authentication, with a sensible branch for password-less social accounts.

---

### Dimension 2: Error Framework

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −15.25) |
| **Status** | WARN |
| **Issues Found** | 1 Critical, 5 High, 8 Medium, 3 Low |

**Summary:** The envelope is **de-facto uniform** (248/251 endpoints return Laravel's canonical
`{message}` / `{message, errors}`) but only by convention — there is **no `app/Exceptions/` directory
at all** and exactly one custom exception class. No machine-readable error codes exist anywhere, so
clients reverse-engineer semantics from HTTP status and free text, and three distinct domain outcomes
already collapse into one wrong user-facing message.

- Custom exception classes: **1** (`PaymentGatewayUnavailable`) | `app/Exceptions/`: **absent**
- Consistent error shape: **248/251** | Machine-readable codes: **No** (0 occurrences of `code`/`error_code`)
- Swallowed errors: **64** — 7 API, 57 web (46 empty `catch {}` + 11 `.catch(() => {})`)

#### CRITICAL

**C1: Session-wide auth swallow — any `/me` failure silently logs the user out**
`apps/web/src/lib/stores/auth-store.ts:116`. `fetchMe()` catches *every* error class identically and
transitions to `guest`. A 500, a 419 CSRF expiry, a Redis/DB blip or an offline hop is treated as
"not authenticated". **A 30-second API degradation logs out every active session platform-wide.**
Worse, `login()` (:128-131) calls `fetchMe()` immediately after a *successful* credential POST — a
transient `/me` failure returns the user to the login form despite a valid session, and they
re-submit against `throttle:auth` (5/min), locking themselves out.
**Fix:** discriminate on `error.status` — only 401/419 → `guest`; ≥500 and network errors → a
distinct `degraded` status that preserves the session and retries with backoff.

#### HIGH

- **H1** No machine-readable error codes on any of 251 endpoints. The consequence is already visible:
  `profile-client.tsx:322` renders "isn't accepting messages right now" for `403`, but
  `MessagingService.php:413/421/426` returns 403 for **blocked**, **DMs closed** and **followers-only**
  respectively — three domain outcomes, one wrong message. `login/page.tsx:74` assumes any 403 means
  "banned". `use-location-sharing.ts:62` does `error.message === "denied"` string equality, which
  breaks the moment `SetLocale` localises the message. Every message change is a silent breaking
  API change.
- **H2** The same "no active profile" guard is duplicated **52 times** with divergent contracts: 48
  use `422 'No active profile.'`, while `MyPostController.php:27`, `MediaController.php:21`,
  `UploadController.php:111` and `PostController.php:27` use `403` with three different messages.
  A client handling 422 works on 48 endpoints and silently fails on 4 — including both upload
  endpoints and post creation, the highest-traffic writes. (422 is also semantically wrong; a missing
  `X-Profile-Id` header is a 400.)
- **H3** `EnsureNotBanned.php:16-19` + `LoginController.php:29-32` + `TokenController.php:26-29` graft
  an ad-hoc top-level `ban_reason` key outside the schema. The middleware is registered on the whole
  group, so this shape can surface from **any** authenticated endpoint — and the web client had to add
  a raw-payload escape hatch (`client.ts:11-12,24`) to read it.
- **H4** `cookie-consent.tsx:25` — POPIA consent record discarded on 4xx with **zero telemetry**. The
  comment justifies swallowing a 401 for anonymous visitors, but the catch is unconditional and
  `client.ts:137-139` reports only ≥500. A 422/419/403 on a signed-in user's consent POST vanishes
  while the UI shows the banner dismissed. You believe you hold an auditable consent record; for an
  unknown fraction of users you hold nothing, and no signal tells you the rate.
- **H5** `product-view.tsx:67` — ownership-check failure silently re-exposes the Buy button. Mitigated
  server-side (`CheckoutController.php:54-58` aborts 409), but the buyer hits a dead-end 409
  mid-checkout, and a systemic `/me/purchases` outage is masked.

#### MEDIUM

- **M1** No RFC 7807 Problem Details — no `type`/`title`/`detail`/`instance`, and `Content-Type` is
  `application/json` not `application/problem+json`.
- **M2** **Unauthenticated non-JSON requests to API routes produce a 500.** Laravel's default
  `unauthenticated()` handler falls back to `redirect()->guest(route('login'))`, and **no route named
  `login` exists** → `RouteNotFoundException` → 500. The SPA is safe (always sends
  `Accept: application/json`), but any browser address-bar hit, curl without headers, or crawler on
  ~200 routes triggers it. **Fix:** `shouldRenderJsonWhen(fn ($r) => $r->is('api/*'))`.
- **M3** No request/correlation ID in any error response. With `APP_DEBUG=false` correctly set, the
  payload is a bare `{"message":"Server Error"}` — **literally zero diagnostic surface**. Highest-
  leverage missing piece for triage. (Corroborates Dimension 11 H2 independently.)
- **M4** `global-error.tsx` is the only boundary in the app; no `not-found.tsx` (corroborates Dim 5 H1).
- **M5** `MuxStreamDriver.php:61-63` — billable resource leak swallowed without a log. Not blocking is
  right; being invisible is not. A persistent Mux outage orphans every live stream and you learn from
  the invoice.
- **M6** `GeocodingService.php:57,151` and `TenderImporter.php:131` — `catch (Throwable) { return null; }`
  with no logging. Geocoding degrades to "no location" indistinguishably from genuinely unknown;
  `closesAt()` publishes an official tender with **no closing date** rather than flagging a feed-format change.
- **M7** `IntegrationSettingsProvider.php:35-38` — third independent confirmation of the boot-time swallow.
- **M8** Exception chaining used **exactly once** (`PayFastDriver.php:154-156`); every other throw
  discards the cause.

#### LOW

- **L1** `ProcessVideoUpload.php:95` `@unlink($frameTmp)` — the only `@` suppression in the codebase;
  a leaked temp frame per failed video accumulates on the media volume unobserved.
- **L2** No error-contract documentation anywhere (0 hits across `docs/`, `README.md`, the plan).
- **L3** **No test asserts the error envelope.** All 8 `assertJsonStructure` hits assert *success*
  shapes; nothing would catch a regression in the ban-response or profile-required shape.

#### What Was Done Well

- **`PayFastWebhookController.php:15-29,38-53` is the strongest error design in the audit.** The
  docblock states the response contract in precedence order; `PaymentGatewayUnavailable` exists purely
  to distinguish "the gateway said no" from "we could not ask"; the webhook returns 503 for the latter
  so PayFast redelivers; and `PayFastDriver.php:140-141` records the exact bug this prevented
  ("Previously both cases returned false… silently drop confirmed payments"). The `fulfil()` swallow
  is deliberate, documented, `report()`s both branches, and has a recovery path
  (`receipts_sent_at` NULL → `shop:reconcile-orders`).
- **192 `abort_if`/`abort_unless` call sites and 61 `ValidationException::withMessages`** make the
  envelope de-facto uniform without framework work — the foundation for a real contract already exists.
- `client.ts:117-141` is a well-built funnel: typed `ApiError`, breadcrumbs on every failure,
  `captureException` only on 5xx, one-shot 419 CSRF retry, and JSON-parse guards that don't mask status.
- `InteractsWithActiveCorporate.php` centralises multi-tenant authorization into six named methods
  with an explicit docblock on why — exactly the shape the 52 duplicated profile guards should have taken.

---

### Dimension 7: IDOR & Access Control

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −6.75) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 2 High, 6 Medium, 3 Low |

**Summary:** No CRITICAL IDOR was found — the explorer specifically attacked the highest-value targets
(DM writes, orders, entitlements, corporate ESD, profile mutation) and **they hold**. But
authorization is 100% hand-rolled controller guards: all 15 Form Requests `return true`, only 2
policies exist, and the same ownership predicate is re-implemented with subtle variation in ~20
places. Two real exposures found, both in read paths.

- Controllers examined: **92** | endpoints naming a specific object: **~117** | with an ownership check: **~114/117**
- Policies defined: **2** (`ChallengePolicy`, `MasterclassPolicy`, both auto-discovered — no `AuthServiceProvider`)

#### HIGH

**H1: A removed or departed conversation participant retains full read access to the live message stream**
`apps/api/app/Http/Controllers/Api/V1/MessageController.php:30`, helper at `:74-77` —
**verified directly by the auditor against source.**

```php
abort_unless($this->participates($conversation, $viewer), 404);   // :30
...
/** Whether the profile has ever been a participant (including having left). */
private function participates(Conversation $conversation, Profile $profile): bool
{
    return $conversation->participants()->where('profile_id', $profile->id)->exists();   // :76
}
```

Every other conversation surface uses `participantFor()`/`hasActiveParticipant()`, which require
`left_at === null` (`Conversation.php:116-132`). `index` deliberately does not. `left_at` **is** set
on removal (`MessagingService.php:326`) and on leaving (`:317`), and the realtime channel correctly
enforces it (`channels.php:40-48` uses `whereNull('left_at')`).

**Exploitation:** an owner removes Mallory from a group Space. She vanishes from the roster,
`GET /conversations/{id}` 404s, and the presence channel rejects her — but
`GET /api/v1/conversations/{id}/messages` still returns **200** with full paginated history *and
every new message posted after her removal*, including bodies, sender handles and image URLs. Same
for a DM the other party left. `MessageTest.php:131` asserts a departed participant cannot *send*;
nothing asserts they cannot *read*.

**Fix:** `abort_unless($conversation->participantFor($viewer) !== null, 404);`. If post-departure
history is an intentional product decision, scope the query to `created_at < $participant->left_at`
and delete `participates()` so the two notions can't drift again.

**H2: All user media — including DM attachments and private/followers-only post images — is written
to a world-readable public disk and served with no authorization**
`apps/api/app/Services/MediaService.php:43-45` + `config/filesystems.php:41-46`.

`MediaService` writes every `Media` row to `Storage::disk(config('media.public_disk'))` → `'public'`
→ `storage/app/public`, and `docker/nginx/prod.conf` serves it as a static alias with **no PHP, no
auth, no signature, no expiry** — plus `Cache-Control: public, immutable`. The same `Media` rows back
DM attachments (`MessagingService.php:190-204`), followers-only posts, and posts by `is_private`
profiles. All the careful in-app gating (`Post::isVisibleTo()`, `MessagePayload`'s block-masking)
**evaporates at the object URL.**

**Exploitation:** Alice DMs Bob a private photo. Bob's client receives
`https://app/storage/media/{alice_ulid}/{media_ulid}.webp`. That URL resolves forever, logged out, to
anyone he shares it with — and equally to a user Alice later **blocks** (the API masks the bubble; the
URL still resolves) or a follower she removes from a private account.

**Fix:** split disks by sensitivity — route DM attachments and non-public post media to the private
disk and serve through a controller re-running the visibility check (mirroring
`PurchaseController::stream()`) or a `temporarySignedRoute`. Keep only avatars/covers/public media public.

#### MEDIUM

- **M1** `AdTrackController.php:24-29` — **any authenticated user can spend any campaign's budget by
  ID.** No check that the caller was ever served the campaign; `AdTrackingService.php:59-67` then
  debits real money. Dedupe is keyed on *profile* ulid for 5 minutes, and a user can create additional
  business profiles. An attacker reads a competitor's `campaign_ulid` from the feed and loops until
  `spent_cents >= budget_cents`.
- **M2** `routes/api_v1.php:153-156` — unauthenticated social-graph enumeration (third independent
  confirmation, cross-references Dimension 3 H1 and Dimension 6 L4).
- **M3** `GeoController.php:59-84` — **private profiles leak into the nearby roster.** Blocks are
  excluded but `is_private` is not, and the payload returns handle, name, avatar and coordinates at
  3dp (~110 m). Every other read surface honours privacy (`FeedService::applyAuthorPrivacy`,
  `SearchController.php:100`, `PublicProfileController.php:26-32`). A private account that once
  enabled location sharing is discoverable by grid-sweeping `radius_km=100`.
- **M4** `config/filesystems.php:33-38` — the **private disk is registered as an unauthenticated HTTP
  route.** `'serve' => true` makes Laravel 12 register `GET /storage/{path}` straight from
  `storage/app/private`, which holds paid deliverables, course attachments and **business-verification
  ID / CIPC / B-BBEE documents** — the exact files `VerificationAdminController` gates behind
  `middleware('admin')`. Mitigated in production *only* by nginx shadowing the route; any deployment
  not using that file (local `serve`, staging, PaaS, Apache) exposes it. Filenames are `Str::random(40)`
  so not brute-forceable, but any single path disclosure becomes a full bypass. **Fix:** `'serve' => false` —
  nothing in the codebase calls `Storage::disk('local')->url()`.
- **M5** Architectural: all 15 Form Requests `return true`; `Gate::authorize` appears 9 times across 92
  controllers. Four different ownership predicates are in use (owner-only / `canManageMembers` /
  `isAuthoredBy` / `profile_id ===`), and **failure codes are inconsistent** (403 in
  `BusinessNeedController.php:44`, 404 in `GoalController.php:103`) — so an attacker can distinguish
  "exists but not yours" from "doesn't exist" on some resources.
- **M6** `UsersTable.php:79-80,97` — privilege-granting admin actions gated by `visible()` rather than
  `authorize()`. Not directly exploitable (Filament re-checks server-side), but "make super admin" is
  one refactor from being callable by any admin, and there are **no Filament resource policies**, so
  every `is_admin` user has full CRUD over Users, Profiles, Reports, BusinessVerifications and Stores.

#### LOW

- **L1** `CourseController.php:74-81` — `lesson()` and `attachment()` omit the `visibleOrOwner()` check
  that `outline()` performs, so preview lessons of a **draft or deactivated** course are readable.
- **L2** 37 models use `getRouteKeyName(): 'ulid'` with no route-pattern constraint; malformed ids
  reach the database on every request.
- **L3** `PostController.php:67-72` — `/posts/{post}/reveal` increments `views_count` with no dedupe,
  unlike `PostSeenController`'s per-profile-per-day cache guard. Metric integrity only.

#### What Was Done Well

- **Messaging writes are the strongest surface in the codebase.** Cross-conversation object confusion
  is blocked in both directions (`markRead` :256-260, `resolveReplyTo` :396); message media must be
  owned by the sender, be an image, and be unattached (:366-382); role escalation is layered so admins
  cannot remove owners or peers.
- **Media ownership verified on every attach path**, with identical logic in `PostService::resolveMedia`
  and `MessagingService::resolveMedia` — no user can attach another profile's `Media` to their content.
- **Mass assignment is airtight** despite ownership columns being `$fillable`: no controller passes raw
  input, `PostService::update` uses `Arr::only`, and `UpdatePostRequest` marks `type` and
  `parent_post_id` as `prohibited`.
- **Multi-tenant ESD isolation is exemplary** — `InteractsWithActiveCorporate` walks the full chain
  (disbursement → enrolment → cohort → programme → active corporate) on *every* request, returning 404.
- **Purchase entitlements are re-verified at delivery, not just at URL minting** — `signedDownload`
  re-runs `assertOwns()` even though the `signed` middleware already validated the signature.
- **Privacy is centralised and consistently reused** — `Post::isVisibleTo` checks self → block-both-ways
  → published → author privacy → post visibility, called from six controllers; `ProfileResource` never
  leaks the existence of a block.
- **Broadcast authorization is stricter than the REST layer** (`channels.php:40-48` requires `whereNull('left_at')`).
- **Checkout is defended against double-charge** (`equivalentPendingOrder`) and refuses re-purchase;
  bumps must be configured offers on the parent product, so an arbitrary product can't be smuggled in
  at a bump price.

---

### Dimension 9: Input Validation

| Property | Value |
|----------|-------|
| **Score** | **6/10** (raw deductions −8.25) |
| **Status** | PASS (marginal) |
| **Issues Found** | 0 Critical, 3 High, 5 Medium, 5 Low |

**Summary:** **Mass-assignment discipline is exemplary** — zero `$guarded`, zero
`$request->all()` reaching `create()`/`update()`, privilege columns deliberately excluded from
`$fillable`. The most common Laravel vulnerability class is simply absent. The raw
"88/235 actions validated" ratio is misleading: 146 of the 147 without `validate()` are read-only or
route-parameter-only with no body. **Exactly one body-consuming endpoint has zero validation.**

- Form Request classes: **16** + 1 shared trait + 1 custom rule object
- **Mass-assignment risks: 0** | user-controlled filename/extension reaching a web-served dir: **0**
- Upload paths: **11 audited** — the vendor-deliverable commit **verified applied, and to both affected paths**

#### HIGH

**H1 (the single HARD GATE violation): `UploadController.php:45-76` — chunk upload accepts an
unbounded, entirely unvalidated body; the `size_bytes` ceiling agreed at init is never enforced.**
`$contents = $request->hasFile('chunk') ? $request->file('chunk') : $request->getContent(true);` —
no `file` rule, no `max:`, no length check. Nothing compares the sum of chunk sizes to
`$session->size_bytes`.
**Exploitation:** init declaring 500 MB → `total_chunks = 500` → `PUT` 500 chunks of 25 MB each (the
nginx `client_max_body_size` ceiling) = **12.5 GB written for a 500 MB declaration, a 25×
amplification**. `throttle:uploads` is 30/min so sustained throughput is ~750 MB/min per account, and
`POST uploads/{upload}/complete` carries **no throttle at all**. Exhausts the shared media volume,
which also hosts every other user's avatars and posts.

**H2: No dimension ceiling on any of the three public-disk image paths — decompression-bomb DoS.**
`StoreMediaRequest.php:16-24` and `ProfileImageController.php:24-26,49-51` have `image` + `mimes:` +
`max:10240` but **no `dimensions:` rule**. A ~5 MB PNG can declare 40,000 × 40,000 px; `decodePath`
then allocates ≈6.4 GB — and `MediaService.php:28-36` **decodes the source twice** (once for the
image, once for the thumbnail). `POST /api/v1/media` and both profile-image routes carry **no
throttle**, so this is repeatable at will.

**H3: Four request fields accept an unbounded array**, three with no `.*` element rule:
`PostInteractionController.php:38` (`answers`), `ConsentController.php:42` (`categories` — arbitrary
nested JSON persisted verbatim), `UpdateMeRequest.php:19` (`settings` — same), and
`StoreCourseController.php:116-131` (`modules`/`lessons`). The last is sharpest: **each element
becomes a database write in a loop**. `max_input_vars` bounds form-encoded bodies but **not JSON**, so
`{"modules": [200,000 entries]}` issues 200,000 sequential `UPDATE`s on an unthrottled route,
saturating a DB connection; a few concurrent requests exhaust the pool.

#### MEDIUM

- **M1** `UploadService.php:87-134` + `ProcessVideoUpload.php:45-53` — assembled bytes are **never
  verified against the declared MIME**, and on transcode failure the raw attacker-supplied bytes are
  published to the public disk and marked `ready`. Init as `video/mp4`, upload a ZIP or malware
  sample, ffmpeg throws, the catch marks it READY, and it is served permanently at a `.mp4` URL on
  the app's own domain. Not RCE (static-served with `nosniff`, server-chosen extension) but it makes
  the platform an open authenticated file-hosting CDN — an abuse and malware-distribution vector.
  **This is the same swallow as Dimension 4 C1, reached from a second attack direction.**
- **M2** `AdSlotForm.php:34-39` and `MasterclassResource.php:60-63` — admin uploads to the **public**
  disk declare no `acceptedFileTypes()` and no `maxSize()` (`grep` returns zero across the whole
  Filament panel). `->image()` resolves to `image/*`, which **admits `image/svg+xml`** — and SVG is
  script-bearing. `config/media.php:72-73` explicitly excludes `svg` from the deliverable allow-list
  for exactly this reason; that reasoning was never applied to the Filament forms writing to the same
  nginx-served disk. Stored XSS on the app's own origin, requiring admin access (hence MEDIUM).
- **M3** `StoreAnalyticsController.php:27` — `days` read with no boundary validation; safe only by
  coincidence of a clamp inside the service.
- **M4** `PostTypeRegistry.php:249` — the `blog` `doc` payload is unbounded. `TiptapDocument::node()`
  recurses with no node-count limit; depth is incidentally capped by `json_decode`'s 512 default but
  **breadth is not bounded at all**. ~1M sibling text nodes fit inside the 25 MB body limit. Notably
  the *only* unbounded array in an otherwise exemplary registry (`poll.options` is `min:2,max:6`,
  `quiz.questions` `min:1,max:10`).
- **M5** `PushSubscriptionController.php:16-18` — `endpoint` is correctly `max:500` but the sibling
  `keys.p256dh`/`keys.auth` have no limit and are persisted. A real `p256dh` is 65 bytes.

#### LOW

- **L1** `ChallengeController.php:101-107` — `update` drops the `after:starts_at` rule that `store`
  enforces, so a challenge can be PATCHed into an inverted date range.
- **L2** `StoreController.php:40-41` — colour fields validated by length only. Not a CSS-injection
  vector (React assigns through CSSOM, which discards invalid values), but garbage renders a broken storefront.
- **L3** `PurchaseController.php:38` — download filename is the vendor-supplied title with no charset
  or extension constraint. Header injection is *not* reachable (Symfony sanitises), but a deliverable
  titled `invoice.pdf.exe` or containing RTL-override characters lands in Downloads as-is.
- **L4** Only one custom rule object exists while several idioms are duplicated inline — the
  lat/lng pair appears verbatim in six places.
- **L5** Client-side validation has a server counterpart everywhere except `media-upload.tsx:115`,
  where `accept="video/*"` is the only check and the server-side counterpart is the `size_bytes` the
  client itself supplies — **both ends of the chunked-upload path trust the client** (feeds H1).

#### What Was Done Well

- **Mass-assignment discipline is exemplary.** `Profile.php:70-98` omits `is_verified`/`xp_total` from
  `$fillable` while still *casting* them — a deliberate "readable, not writable" split.
- **`PostTypeRegistry` is the right architecture for polymorphic input** — validation is a property of
  the type definition, and `'prohibited'` positively rejects fields a type must not carry rather than
  silently ignoring them. Cross-field checks go through `payload_validator` closures.
- **`UpdatePostRequest.php:29-30,47-54` narrows the editable surface based on object state** — a
  published post can only change body/payload/sensitive. State-dependent rule sets are rare and correct.
- **`UpdateProfileRequest.php:70-74` uses `array:linkedin,facebook,…`** — the keyed form that rejects
  unknown keys — plus host-anchored regexes and a `prepareForValidation` normaliser that canonicalises
  *before* validation rather than sanitising after. Textbook.
- **`TiptapDocument` is a genuine allow-list**: enumerated nodes/marks, `validHref()` requires
  `^https?://` so `javascript:`/`data:` cannot survive.
- **The vendor-deliverable commit is real and was applied to both affected paths**, and
  `config/media.php:46-75` documents *why* `zip` is allowed and `svg` is not — and honestly states
  that an extension allow-list is not a substitute for content scanning.
- **Query-parameter validation is near-universal and uses enum constraints**, and there is **no
  user-controllable `sort`/`order_by` anywhere** (independently corroborating Dimension 8).
- **Webhooks fail closed** with `hash_equals`, server-to-server re-validation, and a to-the-cent
  amount re-check against the local order.

---

## Batch 2 Results

### Dimension 12: Health Checks

| Property | Value |
|----------|-------|
| **Score** | **2/10** (raw deductions −10.25) |
| **Status** | FAIL |
| **Standards Source** | `sre.md` (loaded) — explicit liveness/readiness split mandated |
| **Issues Found** | 2 Critical, 2 High, 2 Medium, 1 Low |

**Summary:** The liveness route exists and is correctly exempt from auth and rate limiting — but it
**transitively depends on Redis**, inverting the standard's core requirement. The readiness endpoint
does not exist at all, and 5 of 6 production containers have no healthcheck. Wiring probes before
fixing the liveness coupling would make things *worse*.

- Liveness: `/up` (`bootstrap/app.php:20`) — **dependency-free? No**
- Readiness: **does not exist anywhere in the repo** | deps checked: **0 of 3**
- Prod containers with `healthcheck:`: **1/6** (mysql only) — prior audit finding **CONFIRMED**
- Next.js health route: **none** (zero `route.ts` files in the App Router)

#### CRITICAL

**C1: No readiness endpoint exists.** Grep across `routes/*.php` and all controllers returns zero
health-related routes; there is no `HealthController`, no `/ready`, no `/api/v1/health`. Nothing can
distinguish "PHP booted" from "can serve traffic". On deploy, nginx proxies to `api` the instant
php-fpm accepts a socket — before migrations settle or Redis is reachable — so the first wave of real
users gets 500s instead of a held rollout. There is also no way to drain a node whose connection pool
is exhausted.

**C2: Only 1 of 6 prod containers has a `healthcheck:`.** Missing on `redis`, `api`, `web`, `nginx`,
`certbot`; neither Dockerfile declares `HEALTHCHECK`. `api` gates on `mysql: service_healthy` but
`redis: service_started` — a socket-open check, not readiness. `restart: unless-stopped` only fires on
process *exit*, so a php-fpm master whose every worker is blocked on a dead MySQL, or a Next.js server
in an event-loop hang, **stays "Up" forever** with no automated recovery.

#### HIGH

**H1: The liveness probe depends on Redis — the exact inversion the standard exists to prevent.**
`bootstrap/app.php:20` — **verified by the auditor**: `health: '/up'` is the framework hook, and the
`withMiddleware` closure at `:27-39` applies **no exclusion** for it. Laravel 12's
`withRouting(health:)` registers the route in the **`web`** middleware group → `StartSession` →
`SESSION_DRIVER=redis` (`.env.prod.example:28`; `config/session.php:21` defaults to `database` if
unset). So `/up` reads the session handler on every request and **500s when Redis is down**.
Once healthchecks are wired per C2, that converts a recoverable dependency blip into an
orchestrator-driven **restart loop of a perfectly healthy PHP process**.
**Fix this before adding any healthcheck blocks.**

**H2: The Next.js container has no health route and no probe.** `find apps/web/src -name "route.*"`
returns nothing. nginx `depends_on: [api, web]` with **no condition**, so it starts proxying `/` to
Next.js before the standalone server has bound its port — 502s on every deploy window.

#### MEDIUM

- **M1** `scripts/update-vps.sh:53,89` — the deploy script rebuilds, migrates, and prints success with
  **no post-deploy smoke test**. A deploy that boots a broken image reports success; the operator
  learns from users, not tooling.
- **M2** No degraded-vs-failed distinction. Several optional integrations exist (Sentry, PayFast,
  streaming, SMTP) and none is represented in any health surface — so a naive readiness endpoint would
  503 the whole service and pull every container from rotation for a down mail provider.

#### LOW

- **L1** `supervisord.conf:35-40` — queue worker liveness is unobserved. `autorestart=true` covers
  process death only; no heartbeat is written and no surface reports queue depth or last-processed
  time. Workers wedged on a stuck ffmpeg child are invisible from outside the container.

#### What Was Done Well

- **No auth and no rate limit on `/up`** — the correct posture, and easy to get wrong.
- **`/up` is explicitly routed at the edge** (`docker/nginx/prod.conf:64`), with a well-commented
  named-location fallback specifically to stop health traffic leaking into the Next.js proxy.
- **The mysql healthcheck is genuinely good** — `CMD-SHELL` with `$$`-deferred password expansion, a
  60s `start_period`, 30 retries, and `api` correctly gating on `service_healthy`.
- **Dev compose is ahead of prod** — `docker-compose.yml:15,27` gives both mysql *and* redis
  healthchecks; prod dropped the redis one.
- **The gap was already self-identified** — `docs/PRODUCTION-READINESS-PLAN.md:586-593` documents P1-4
  with an accurate diagnosis and essentially the right remediation.

#### Auditor cross-check

Reading `bootstrap/app.php:14-41` directly also **independently corroborated two Batch 1 findings**:
the `withMiddleware` closure contains no `throttleApi()` call (Dimension 3 H2 — ~200 unthrottled
routes) and no `trustProxies()` call (Dimension 6 H3 — P0-9, Cloudflare defeating every IP-keyed
limiter). Three separate explorers reached these from different search paths.

---

### Dimension 13: Configuration Management

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −11.25) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 5 High, 5 Medium, 5 Low |

**Summary:** **No hardcoded secrets exist** and integration credentials are encrypted at rest — that
part is genuinely well built. But there is **no production configuration validation of any kind**:
the single production-aware check logs and never blocks. The most consequential finding is that five
`NEXT_PUBLIC_*` variables the web app reads are never passed as build args, silently disabling
realtime, frontend error tracking, and correct canonical URLs in production.

- Production validation: **none that blocks** | hardcoded secrets: **0**
- `env()` calls outside `config/`: **2** (both benign in this topology — see M1)

#### HIGH

**H1: Nothing validates production config; the one "production check" only logs.**
`AppServiceProvider.php:122,131-144` — `warnOnRiskyPaymentConfig()` is documented outright as
"Log-only — never blocks boot", and with `LOG_LEVEL=warning` + `LOG_CHANNEL=stderr` those two lines
land once in container stdout and are never seen again. A grep for `isProduction`/`environment('production')`
across `app/`, `config/`, `routes/` returns **three** hits total. Missing: `APP_ENV=production ⟹
APP_DEBUG=false`; `APP_KEY` non-empty (`config/app.php:112` is a bare `env('APP_KEY')` with no guard);
`DB_PASSWORD` not a placeholder; `SESSION_SECURE_COOKIE=true`. Any of these boots a fully-functional,
apparently-healthy production app. **An empty `APP_KEY` breaks the `EncryptedJson` cast protecting
every integration credential.**

**H2: `.env.prod.example` ships placeholder secrets a manual deploy uses verbatim** — `:20,21,33,34`
(`DB_PASSWORD=change-me`, `DB_ROOT_PASSWORD=change-me-too`, `REVERB_APP_KEY=change-me`,
`REVERB_APP_SECRET=change-me`). `deploy-vps.sh:63-72` seds these to random values, so the *scripted*
path is safe — but `docker-compose.prod.yml:1-3` documents the manual path and nothing enforces it.
`REVERB_APP_SECRET` is the HMAC secret authenticating broadcast-channel auth signatures.

**H3: `SESSION_SECURE_COOKIE` is in no template, and no trusted proxy is configured.**
`config/session.php:172` has no default → `null` → Laravel's `$config['secure'] ?? false` resolves to
**`false`**. Compounding: `bootstrap/app.php:27-40` never calls `trustProxies()` while
`docker/nginx/prod.conf:86` sets `X-Forwarded-Proto` — so Laravel discards it, `isSecure()` is false,
and every generated URL is `http://`. **The Sanctum session cookie and `XSRF-TOKEN` are issued without
`Secure` in production.** HSTS mitigates for returning browsers, but not the first request on a fresh
browser. (Same root cause as Dimension 6 H3 / P0-9, reached independently.)

**H4: Five `NEXT_PUBLIC_*` vars the web app reads are never passed at build time.**
`docker-compose.prod.yml:65-69` passes four build args; `apps/web/Dockerfile:15-18` declares the same
four. The web app reads **ten**. Next.js inlines these at build time, so the other five compile to
`undefined`:

| Variable | Read at | Production consequence |
|---|---|---|
| `NEXT_PUBLIC_REVERB_APP_KEY` | `lib/echo.ts:16` | **Realtime silently off.** `echo.ts:10-12` documents that missing env "degrades silently" — messaging and notification live updates never connect, with no error. `REVERB_APP_KEY` *is* generated into `.env.prod` by `deploy-vps.sh:68`; the value exists and is simply never propagated. |
| `NEXT_PUBLIC_SENTRY_DSN` | `instrumentation-client.ts:6` | Frontend error tracking silently off (corroborates Dim 11 C2) |
| `NEXT_PUBLIC_APP_URL` | `sitemap.ts:5`, `robots.ts:3`, `layout.tsx:31` | `sitemap.xml`, `robots.txt` and all OG/canonical URLs fall back to **`http://localhost:3000`** and are served publicly that way |
| `NEXT_PUBLIC_ENABLE_X` | `social-buttons.tsx:58` | X login button never renders even if configured |
| `NEXT_PUBLIC_APP_VERSION` | `lib/bugs.ts:26` | Bug reports carry no version |

**H5: Security-relevant keys missing from `.env.prod.example`.** The template is the deployment
contract; every absent key ships in its default state. The standouts where the **default is the unsafe
one**: `REVERB_APP_RATE_LIMITING_ENABLED` (`reverb.php:92`) defaults to **`false`** — websocket rate
limiting is off, so an authenticated client can flood client-events unthrottled; and
`SESSION_SECURE_COOKIE`/`SESSION_ENCRYPT` per H3. Also confirmed absent: `SENTRY_LARAVEL_DSN`,
`OBSERVABILITY_ISSUE_DRIVER`, `OBSERVABILITY_ALERT_SECRET`, `GITHUB_TOKEN`/`GITHUB_REPO`,
`PAYMENTS_DRIVER`/`PAYFAST_*`, `AI_DRIVER`, `STREAM_DRIVER`/`MUX_*`, `BCRYPT_ROUNDS`,
`MYSQL_ATTR_SSL_CA` (no DB TLS — acceptable on a private compose network with no published ports, but
it should be a documented decision).

#### MEDIUM

- **M1** `env()` outside `config/`: exactly two real hits, both `MediaBinaries.php:14,19`. **Correctly
  assessed as MEDIUM, not CRITICAL** — `docker-compose.prod.yml:48` uses `env_file`, injecting real
  process env vars that Dotenv's Env/Server adapters still read under `config:cache`. Both have safe
  defaults and sit on the transcoding path, not a security one. Would break if the topology moved to a
  secrets manager writing a `.env` file.
- **M2** `opcache.ini:5` `validate_timestamps=0` makes `config:cache` a partial no-op — a config change
  can exit 0 while warm workers serve stale values. A correctness trap for exactly the security config
  in H5. (Corroborates Dimension 4 H4.)
- **M3** `Filament/Pages/Integrations.php` — every credential field is `->password()->revealable()`,
  and `mount()` loads **plaintext decrypted** values into the Livewire public `$data`, serialised into
  the page snapshot on every request. Gated to super admins and encrypted at rest, but a super-admin
  XSS or shoulder-surf yields the Anthropic/OpenAI keys, SMTP password, PayFast passphrase, Mux
  secrets, GitHub PAT and the observability HMAC secret **at once**.
- **M4** `Integrations::save():340-372` writes every field unconditionally, and the `sendTestEmail`
  action calls `save()` first — so a super admin opening the page to test email can **blank live
  credentials**, silently disabling payments, streaming, AI, or the alert webhook.
- **M5** `docker-compose.yml:9,10,56` hardcodes `secret` as the dev MySQL root password. Dev-only and
  `APP_ENV: local` is pinned, but the file publishes ports and is a plausible prod starting point.

#### LOW

- **L1** PayFast sandbox credentials in comments are PayFast's **publicly published** test values —
  not a secret, noted because naive scanners flag them.
- **L2** `deploy-vps.sh` never runs `config:cache` while `update-vps.sh:70` does — divergent boot
  semantics between install and update.
- **L3** `deploy-vps.sh:112-114` instructs setting `NEXT_PUBLIC_VAPID_PUBLIC_KEY` as a build arg, but
  that variable is used nowhere — `lib/push.ts:60-89` fetches the key from the API at runtime.
- **L4** `.env.prod.example:6` `APP_KEY=` with a trailing inline comment (parses correctly, but fragile).
- **L5** `config/scout.php:127` ships a non-empty `'xyz'` API-key default — inert, but a bad pattern.

#### What Was Done Well

- **Integration secrets encrypted at rest** with an `EncryptedJson` cast that tolerates and re-encrypts
  legacy plaintext rows — a migration-safety detail easy to skip.
- **The alert webhook fails closed** on an empty secret before any comparison, uses `hash_equals`, and
  documents the behaviour in both the class docblock and the config.
- **Sentry PII scrubbing is defence-in-depth and config-cache-safe** — the `[class, method]` array
  callable rather than a closure is a deliberate, documented choice.
- **The MySQL container receives only its own credentials**, with a comment explaining that "the DB
  container has no business holding APP_KEY, provider API keys, SMTP or VAPID secrets" — real
  least-privilege thinking at the compose layer.
- **`PAYFAST_SANDBOX` defaults to `false`** — "a production instance must opt IN to sandbox, so a
  misconfigured deploy never silently runs test transactions as real." The safe default, in the right direction.
- **`deploy-vps.sh` generates all five secrets from `/dev/urandom`** rather than prompting, with a
  helper that even handles SIGPIPE under `set -euo pipefail`.
- **Secrets properly gitignored** (`.env.prod`, `.vapid-keys.txt`, `backups/` with a comment on PII).
- **`config/ai.php:17-19` handles the `"null"` string trap** — phpdotenv coerces literal `"null"` to
  PHP `null`, which must still mean disabled. A subtle bug someone hit and then documented.
- **No `NEXT_PUBLIC_*` secret leakage** — all ten browser-exposed vars are legitimately public;
  `SENTRY_AUTH_TOKEN` is correctly *not* prefixed and used build-time only.
- **`backup-vps.sh` reads `.env.prod` without sourcing it**, uses `MYSQL_PWD` to keep the password out
  of the process list, and **verifies the mysqldump completion marker before pruning older backups** —
  refusing to destroy a known-good backup on the strength of an unverified new one.

---

### Dimension 16: Idempotency

| Property | Value |
|----------|-------|
| **Score** | **3/10** (raw deductions −20.25) |
| **Status** | FAIL |
| **Issues Found** | 3 Critical, 5 High, 5 Medium, 5 Low |

**Summary:** `Order::markPaid()` is a **genuinely correct** pessimistic-lock idempotency guard —
transaction + `lockForUpdate` + re-read + status check, backed by a real unique index. The
"stop losing confirmed payments" fix (`ff439dc`) is **verified correct and complete for what it
claims.** But the double-charge fix (`c9ce6b4`) closes only the sequential case, and **three distinct
double-charge paths remain**, all sharing one root cause: `Purchase::firstOrCreate` silently no-ops
on the unique index, so a duplicate charge produces no error, no log, and no alert.

- Payment webhook idempotent: **mostly** — race-safe, but see C2
- Checkout double-submit: **partially guarded** — sequential yes, concurrent no
- Jobs with non-idempotent side effects: **4 of 7** (`DeliverWebhook`, `FileIssueForAlert`, both queued mailables)

#### CRITICAL

**C1: Buyer charged twice once the 60-minute pending-reuse window lapses.**
`CheckoutController.php:32,214`. Pending orders are **never expired or cancelled** —
`Order::STATUS_CANCELLED` and `STATUS_FAILED` are declared (`Order.php:20,22`) and **never assigned
anywhere** (grep-verified). `reportStuckPending()` only logs.
**Scenario:** buyer checks out at T0 (order #1 pending, PayFast tab left open), checks out the same
product at T0+61min → `equivalentPendingOrder` no longer matches the `created_at` filter,
`Purchase::ownedBy` is still false → order #2 minted, also payable. They pay #2 (entitlement granted),
then return to the stale tab and pay #1. `markPaid()` succeeds on #1, `firstOrCreate` silently
no-ops — **charged twice, one entitlement, vendor credited a phantom `vendor_amount_cents`.**

**C2: A genuinely duplicate PayFast payment is indistinguishable from a redelivered ITN and is
silently discarded.** `PayFastWebhookController.php:48-53` + `Order.php:120`. `markPaid()` returns
false on `isPaid()` **without comparing the incoming `pf_payment_id` to the stored one**, and
`orders.pf_payment_id` has **no unique index**. Two PayFast tabs on one order → two real charges →
two ITNs with the same `m_payment_id` but different `pf_payment_id`. The second is swallowed as
"a duplicate", returns 200, **nothing logged, no alert.** Money taken, no record, no refund trigger.

**C3: Order bumps are never ownership-checked** — `CheckoutController.php:54-58` vs `:238-251`,
**verified directly by the auditor.** The `abort_if(Purchase::ownedBy(...))` guard applies to
`$product` only; `resolveBumps()` filters on `visible()` and configured-bump-ness with **no ownership
check**. A buyer who already owns product B (bought standalone or free-enrolled) and buys product A
with B as a ticked bump pays B's bump price, and `firstOrCreate` no-ops. **Paid again, received
nothing.** The comment at `:51-53` correctly diagnoses the no-op — the guard just doesn't cover bumps.

#### HIGH

- **H1** `CheckoutController.php:80-82` — `equivalentPendingOrder()` is a non-atomic read-then-write:
  the SELECT is outside the transaction, takes no lock, and no unique constraint would fail the second
  INSERT. A double-click or a mobile retry ~5 ms apart mints **two payable orders for one basket**.
  `throttle:checkout` at 12/min is irrelevant at concurrent-request timescales, and
  `CheckoutTest.php:215` exercises only the sequential path.
- **H2** `OrderFulfilment.php:30-50` — one `receipts_sent_at` stamp covers **two independent queued
  sends**. If the buyer receipt pushes and the vendor push then fails, the stamp stays NULL and the
  reconciler replays both an hour later — **the buyer gets a second VAT receipt**, an accounting and
  compliance problem. The command's docblock claims idempotency on `receipts_sent_at`: true at the
  order level, false per-mailable.
- **H3** `DeliverWebhook.php:26-30,52-60` — the payload carries **no stable event id**, so a CRM that
  records the purchase then times out returning 200 gets the event **again** on retry. And if all 3
  tries fail the `purchase.completed` event is **lost permanently** — `receipts_sent_at` doesn't cover
  the webhook leg and `replayMissingReceipts()` never re-dispatches it.
- **H4** `AdTrackingService.php:45-50` (and `:110-114`, `:139-143`) — textbook check-then-set race
  (`Cache::has` then `Cache::put`) gating **real money**: the next block does
  `spent_cents + cpi_cents`. A component mounting twice (React StrictMode, fast scroll-back) bills the
  advertiser **2× CPI for one impression**. Fix is one word: `Cache::add` (Redis `SET NX EX`).
- **H5** `DailyController.php:40-55` — `insertOrIgnore` is atomic and correct, but **its return value
  is discarded**, so `advanceStreak()` and `award()` are not gated on it. `advanceStreak` is
  separately idempotent; `award()` is **not** — `subjectAlreadyAwarded()` is a bare `exists()` check
  and `xp_ledger` has **no unique index**. Double-tap → **double XP**, propagating into challenge
  leaderboards and rank progression. This read-then-write gates *every* XP award in the app.

#### MEDIUM

- **M1** No `Idempotency-Key` on any client-facing mutating endpoint (grep returns only comments).
  `CheckoutController.php:194-196` explicitly chose inference over a key — reasonable as an
  *additional* layer, but inference cannot cover the concurrent case or distinguish "retry" from
  "genuine second purchase".
- **M2** `FileIssueForAlert.php:26-38` — `tries=3` with no dedupe; a GitHub 502 after the issue was
  created produces 2-3 identical triage issues.
- **M3** `CheckoutController.php:105-110` — coupon redemption is burned when the **pending** order is
  created, not when it is paid. A buyer who abandons the PayFast page **permanently loses their
  one-per-buyer coupon**, and `max_redemptions` is consumed by non-payers. Concurrent double-submit
  throws a raw `QueryException` (500) off the unique constraint rather than a clean 409.
- **M4** `Disbursement.php:98-103` — the state update is idempotent but `Activity::log` fires on every
  call, so calling the "paid" endpoint twice writes **two `disbursement.paid` audit rows for one
  payment**. The ED/SD compliance trail — the entire point of the module — shows phantom payouts.
  Same pattern in `SupplierEnrolment::accept/activate/complete/reject/withdraw` and
  `ProgrammeMilestone::markComplete/reopen`.
- **M5** `Corporate/EnrolmentController.php:33-45` and `MasterclassController::enrol:61-66` — capacity
  is check-then-create with **no backing constraint**, so concurrent invites overshoot `Cohort::capacity`.
  The duplicate-supplier case is saved by a unique index but surfaces as a 500.

#### LOW

- **L1** `PayFastDriver::handleWebhook():71-73` returns null for any `payment_status !== 'COMPLETE'`,
  so CANCELLED/FAILED/refund notifications are indistinguishable from garbage and never update the order.
- **L2** `Order.php:120` guards only `isPaid()`; once L1 is fixed, a late ITN could resurrect a
  cancelled order.
- **L3** The ITN endpoint is throttled 60/min by IP; PayFast sends from a small IP range, so a burst of
  concurrent completions could 429 (self-healing via redelivery, but worth raising).
- **L4** Follower/reaction counter decrements clamp at zero, masking drift rather than fixing it.
- **L5** `Cache::add` atomicity depends on `CACHE_STORE` actually being `redis`; `config/cache.php:18`
  defaults to `database`.

#### What Was Done Well

- **`Order::markPaid()` is the right pattern, properly implemented** — transaction + `lockForUpdate` +
  re-read + status check + a DB unique index as backstop, including carrying `getDirty()` across the
  re-read and re-hydrating the caller's instance.
- **This codebase reaches for DB constraints more consistently than most** — unique indexes on
  `purchases(buyer_profile_id, product_id)`, `orders.reference`, `orders.ulid`, `coupon_redemptions`,
  `supplier_enrolments`, `masterclass_participants`.
- **The "could not reach" vs "definitively invalid" distinction in `validatePostback()`** is a subtle
  and genuinely important correctness fix, with the 503-so-PayFast-retries contract documented
  precisely in the controller docblock. **`ff439dc` verified correct.**
- **`receipts_sent_at` is stamped *last*** so a failure leaves it NULL, with a migration backfill to
  avoid emailing history on first run. The reconciler's refusal to guess at stuck-pending orders —
  reporting them for a human instead — is the right call absent a PayFast query API.
- **`EnrolmentController.php:36-44` gates its CRM webhook on `$purchase->wasRecentlyCreated`** — exactly
  the pattern every other call site is missing.
- **Test coverage on the ITN path is unusually good** — 14 tests in `PayFastItnTest.php` including
  duplicate-ITN, 503-on-unreachable, receipt-failure-still-200, and reconciler idempotency.
- `PollVoteService` and `EventRsvpService` use `lockForUpdate` correctly — **the gaps are inconsistent
  application, not absent knowledge.**

---

### Dimension 14: Connection Management

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −11.25) |
| **Status** | WARN |
| **Issues Found** | 1 Critical, 4 High, 3 Medium, 3 Low |

**Summary:** The team applied excellent timeout discipline to **every outbound HTTP integration** —
and none of it to the two connections on the critical path of every single request. Redis has no
`read_timeout` (phpredis default: **infinite**) while serving as the session driver; MySQL has no PDO
timeout; and Redis itself is unbounded with `noeviction` while holding cache, session **and** queue.
Separately, php-fpm runs at the image-default 5 children — an invisible hard concurrency ceiling.

- PDO timeouts: **No** | Redis timeouts: **No** | Read replica: **None**
- Peak MySQL connections ≈ **9–13** vs `max_connections` 151 — **not** an exhaustion risk; the
  constraint is the opposite (see H3)

#### CRITICAL

**C1: Redis has no `maxmemory`/`maxmemory-policy`, and cache + session + queue share the one instance.**
`docker-compose.prod.yml:33` starts `redis-server --appendonly yes` with no memory bounds;
`.env.prod.example:26-28` puts `CACHE_STORE`, `QUEUE_CONNECTION` and `SESSION_DRIVER` all on it.
Redis defaults to `maxmemory 0` (unbounded) and `noeviction`.
**Impact:** the cache grows until it consumes VPS RAM, then either every `SET` returns OOM — so
**every session write and every `queue:push` fails app-wide** — or the OOM-killer takes Redis, and
because `appendonly yes` without `maxmemory` means an ever-growing AOF, restart replay is slow.
**There is no eviction pressure valve at all.** Fix requires separating durable data first: evicting
the cache is fine, evicting queued jobs is not.

#### HIGH

- **H1: No Redis `read_timeout` — a hung Redis blocks every PHP worker forever.**
  `config/database.php:156-180`, both connection blocks. phpredis falls back to `0.0` = infinite, and
  Redis is on the request-critical path for *every* request via the session driver. A Redis that
  accepts TCP but stops responding (swap thrash, `BGSAVE` fork stall, AOF rewrite) parks all php-fpm
  children in a blocking `read()` with no ceiling. nginx has no `fastcgi_read_timeout` either, so it
  504s at 60s while **the fpm child stays blocked forever — the pool never recovers without a restart.**
  Notably `config/reverb.php:50` **already sets a Redis timeout** for the scaling channel; the app
  connections are the gap.
- **H2: No PDO connect/read timeout.** `config/database.php:62-65` sets only the SSL CA. Unset
  `PDO::ATTR_TIMEOUT` inherits the OS TCP timeout (~130s), so a MySQL restart hangs each request ~2
  minutes instead of failing fast. Also nothing stops a single pathological `SELECT` from occupying a
  connection indefinitely — a session `MAX_EXECUTION_TIME` matters more here than the connect timeout.
- **H3: php-fpm is at the image default of 5 children — a hard 5-request concurrency ceiling.**
  `apps/api/Dockerfile:20-37` copies `opcache.ini` and `supervisord.conf` but **no pool config**, so
  stock `www.conf` (`pm.max_children = 5`) applies. Every endpoint making an outbound call holds a
  child for its full timeout (AI 15s, PayFast 15s, Mux 15s, tenders 20s) — so **five concurrent
  AI-coach requests return 504 for the whole site.** This is the actual capacity bottleneck and it is
  invisible because it is a default rather than a written line.
- **H4: Redis is not health-gated in prod** — `condition: service_started` with **no healthcheck block
  at all**, while dev correctly uses `service_healthy`. On host reboot, workers start against a Redis
  not yet accepting connections; combined with H1 and `--tries=3 --backoff=3`, jobs burn all three
  attempts in ~10s and land in `failed_jobs` permanently. (Corroborates Dimension 4 M2 and Dimension 12 C2.)

#### MEDIUM

- **M1** No read/write splitting or `sticky` support. Low urgency with one MySQL container, but the
  flat config shape locks it in — and `sticky => true` would be **non-negotiable** if replicas appear,
  since several controllers write then immediately read back.
- **M2** MySQL is entirely untuned — no `command:` flags, so `innodb_buffer_pool_size=128M` and
  `max_connections=151` are stock. 128MB is small for a media app; 151 is ~10× actual demand and each
  connection reserves per-connection buffers. **No `mem_limit`/`deploy.resources` on any prod service**,
  so nothing bounds MySQL's growth against the other containers.
- **M3** Reverb `max_connections` is unset (**unlimited**), scaling disabled, rate limiting disabled,
  no `ulimits.nofile`. Unbounded websocket accepts in a single-threaded ReactPHP process **sharing a
  container with php-fpm** — hitting the container fd limit produces accept errors that also affect
  php-fpm and the queue workers. nginx holds idle sockets for an hour (`proxy_read_timeout 3600`).

#### LOW

- **L1** `persistent => false` on Redis means 2-3 fresh TCP connections per request. Negligible at 5
  children, measurable at the higher `pm.max_children` H3 recommends — but **only enable persistence
  after H1 lands**, since a persistent connection with an infinite `read_timeout` is strictly worse
  (the poisoned connection gets reused).
- **L2** No explicit `DB::disconnect()`/`Redis::disconnect()` on SIGTERM. Cosmetic in practice; noted
  only because the shutdown chain elsewhere is otherwise carefully engineered.
- **L3** Dev `queue:work` has no `--timeout`/`--max-time`, so it inherits the 60s default that the
  supervisord comment explicitly says broke transcodes — **the bug is only reproducible in prod.**

#### What Was Done Well

- **Every outbound HTTP integration has an explicit timeout** — AI (15s), PayFast (15s), streaming
  (15s), observability (15s), tenders (20s). The discipline applied to third-party HTTP is exactly
  what's missing on Redis/PDO, which makes the omission look like an oversight rather than a decision.
- **`--max-time=3600` bounds worker lifetime well below MySQL's 28800s `wait_timeout`**, so the classic
  "MySQL server has gone away" stale-connection failure on long-lived workers cannot accumulate.
  Combined with Laravel's `DetectsLostConnections`, stale connections are adequately covered without
  explicit reconnect calls. `schedule:work` likewise spawns a fresh subprocess per minute.
- **Redis retry/backoff is configured** — `max_retries=3` with `decorrelated_jitter` on both connections.
- The shutdown-budget invariant is documented and every layer implements it (see Dimension 4 for the
  one directive that undermines it in practice).
- Secret scoping on the MySQL container, and Redis exposes no host ports in prod.

---

### Dimension 17: API Documentation

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −7.75) |
| **Status** | WARN |
| **Standards Source** | Swaggo mandate **N/A** — no Go. Judged against Laravel equivalents (`scramble`/`l5-swagger`/`scribe`), none installed. |
| **Issues Found** | 0 Critical, 3 High, 5 Medium, 3 Low |

**Summary:** The project docs are **unusually strong on architecture and rationale, unusually weak on
interface contract.** A new backend developer onboards fast; a new frontend developer or third party
cannot work from the docs at all — only from the existing TypeScript client. The absence of a full
OpenAPI spec is a defensible tradeoff for a first-party SPA; what is hard to defend is that the four
cross-cutting contracts a client cannot function without are undocumented in every `.md` in the repo.

- Machine-readable spec: **none** | endpoints with a formal contract annotation: **0 of ~251**
- Error envelope documented: **No** | rate limits documented: **No** | auth: **partially, not where a consumer looks**

#### HIGH

- **H1** No endpoint reference exists for any consumer. 251 routes are discoverable only by reading
  533 lines of PHP — no generated spec, no endpoint table, no Postman/Bruno/`.http` collection.
  Survivable for a solo first-party team; a blocker the moment the native iOS/Play work
  (`docs/BUILD-STATE.md:47`, listed as not started) or an ESD corporate partner integrates.
- **H2** The error envelope is undocumented **and quietly inconsistent** — `bootstrap/app.php:39-46`
  registers no `render()`, so responses fall back to Laravel defaults while controllers diverge
  (4 hand-rolled `json(['status' => ...])` vs `json(['message' => ...])`, plus the bespoke 403 carrying
  `ban_reason`). The client special-cases that key by hand. Corroborates Dimension 2 H1/H3.
- **H3** `apps/api/CHANGELOG.md` is **the verbatim `laravel/laravel` skeleton changelog** — a reader
  looking for "what changed in the SBH API" gets Laravel PR links from another repo. The inherited
  `update-changelog.yml` workflow ships too. A stale skeleton file is worse than no file.

#### MEDIUM

- **M1** The auth flow is nowhere documented end to end, and there are **two** modes a client must
  choose between: cookie/Sanctum stateful (requiring a `GET /sanctum/csrf-cookie` bootstrap) and
  bearer via `POST /auth/token`. No snippet showing `Authorization: Bearer <token>` exists anywhere.
- **M2** **`X-Profile-Id` is a mandatory, undocumented part of nearly every request** — the wrong value
  returns 403, and **omitting it silently falls back to the personal profile**, so a client will
  read/write the wrong profile's data. The single highest-surprise contract in the system, documented
  only in a client-side comment and two incidental controller docblocks.
- **M3** Nine named rate limiters exist with differing key strategies (`auth` is per-IP, the rest
  per-user-or-IP) and zero doc coverage — nothing about the ceilings, 429, or `Retry-After`.
- **M4** Only 17 FormRequests for 251 routes; validation is inline in **94** `$request->validate()`
  calls. Good code, but unreachable by any doc tool and summarised nowhere.
- **M5** 26 API Resources define real response shapes, mirrored by **1,152 hand-maintained lines** in
  `apps/web/src/lib/api/types.ts`. **Drift-prone twins with no generator and no test binding them.**
  `types.ts` is the de-facto contract doc; it just isn't labelled as one.

#### LOW

- **L1** Both `apps/api/README.md` and `apps/web/README.md` are untouched framework boilerplate —
  the Next.js one is actively wrong (says `app/page.tsx`; the app uses `src/app/`). Both point readers
  at Laracasts and Vercel instead of the excellent `docs/BUILD-STATE.md`.
- **L2** The PayFast **inbound** ITN contract is undocumented (field set, signature recipe,
  sandbox-vs-live host) — in sharp contrast to the observability webhook, which has a full doc.
- **L3** Pagination style is undocumented; a client must guess which endpoints return `next_cursor`
  vs `links`/`meta` (which Dimension 1 H2 confirms genuinely varies).

#### What Was Done Well

- **`docs/BUILD-STATE.md` is genuinely excellent** — 106 dense lines documenting the Shop pricing
  single-source-of-truth, coupon semantics, inclusive-VAT convention, feature-flag registry, and the
  driver pattern with the exact files to touch. This is the doc most projects never write.
- **`apps/api/docs/observability.md:51-62` is a model webhook contract** — exact HMAC recipe, both
  accepted header names, fail-closed behaviour on a blank secret, and an env-var → admin-UI field
  mapping. Every webhook in the system deserves this treatment.
- **Route-file comments carry real design intent, not restatement** — why the signed download needs no
  session, why the ESD surface 404s rather than 403s when flagged off, why token revocation uses the
  auth limiter.
- **`PayFastWebhookController.php:15-29` is the best contract docblock in the codebase**, stating
  response precedence *and* the failure mode each branch prevents.
- The streaming provider is **contract-typed in PHP** via an array shape annotation across drivers.
- Root `README.md` has a complete, accurate env-var reference and working first-run/deploy commands.

---

### Dimension 18: Technical Debt

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −10.5) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 3 High, 8 Medium, 8 Low |

**Summary:** **Marker hygiene is exceptional** — zero FIXME, zero HACK, zero XXX, zero `@deprecated`,
zero commented-out code, zero `@ts-ignore`, zero skipped tests, and all 10 TODOs follow a uniform
`BACKEND-TODO` convention naming the missing endpoint, the current fallback, and where to wire the
real thing. **The real debt carries no marker at all**: one runtime defect and a deployment artifact
that ships four production features silently disabled.

| Metric | Count |
|---|---|
| `TODO` (all `BACKEND-TODO`) | 10 |
| `FIXME` / `HACK` / `XXX` / `@deprecated` / `@ts-ignore` / skipped tests | **0** |
| Null drivers that are the **production default** | **4** (payments, streaming, AI, issue tracker) |
| Feature flags defaulting `true` that gate a null-driver feature | **4** (`shop`, `masterclasses`, `coach`, `ai_curation`) |

#### HIGH RISK — implement now

| file:line | Type | Description | Risk |
|---|---|---|---|
| `app/Services/Coach/CoachService.php:48-65` | **Unmarked runtime defect** — *auditor-verified* | A live **15-second outbound HTTP call** to Anthropic/OpenAI (`$this->ai->chat(...)`, line 54) executes **inside `DB::transaction()`**. The member's message row is written, then the transaction is held open across the network round-trip. | Each in-flight coach message pins a DB connection for up to 15s. **Compounds with Dimension 14 H3** (php-fpm capped at 5 children) and **H2** (no PDO timeout): a handful of concurrent coach messages stalls unrelated requests API-wide. A provider exception rolls back and **discards the member's own message**, not just the reply. Fix: persist the user turn, call the gateway outside the transaction, then persist the assistant turn. |
| `.env.prod.example` + `config/payments.php:16` | Null driver is the production default | `PAYMENTS_DRIVER` defaults to `'null'`, and `.env.prod.example` **never mentions** `PAYMENTS_DRIVER`, `PAYFAST_*`, `STREAM_DRIVER`, `AI_DRIVER`, `SENTRY_DSN` or `OBSERVABILITY_*` — while `config/features.php:46` sets `shop.default => true`. | A deploy following the shipped example renders a **complete, navigable storefront whose Buy button returns 422**. The *code* fails closed correctly; the **deployment artifact** is what's broken. (Third independent confirmation of the `.env.prod.example` gap.) |
| `config/observability.php:27` | Fail-closed secret never set in prod | `OBSERVABILITY_ALERT_SECRET` absent from the template; `AlertWebhookController.php:41` correctly fails closed on a blank secret. | The alert receiver **rejects 100% of inbound alerts with 401** on a stock deploy. Combined with `OBSERVABILITY_ISSUE_DRIVER=null` and no `SENTRY_DSN`, production has **no working error-alerting path at all**. The fail-closed logic is right; the missing config makes the feature dead on arrival. |

#### MEDIUM RISK — monitor

- `PostController.php:65` + `routes/api_v1.php:271` — `reveal()` does an unconditional
  `increment('views_count')` on an **unthrottled** route, directly contradicting `PostSeenController`'s
  per-profile-per-day cache dedupe. (Corroborates Dimension 7 L3.)
- `config/ai.php:25` — **copy-paste bug**: the `openai` block reads `env('ANTHROPIC_TIMEOUT', 15)`.
  Harmless while both are unset; an operator tuning `OPENAI_TIMEOUT` is silently ignored.
- `config/features.php:34` + `config/ai.php:19` — `coach` and `ai_curation` default **on** while
  `AI_DRIVER` defaults to `'null'`, so users see a surface labelled "AI Coach" that is a **7-paragraph
  keyword matcher**. The canned copy is honest and the docblock explicit, but nothing tells the *user*.
- `app/Jobs/AiModerationAssist.php:27` — returns early when AI is disabled (the production default), so
  reports land with `ai_assessment` permanently NULL. Degrades gracefully, but the safety team should know.
- `config/features.php:58` + `config/streaming.php:17` — same shape for `masterclasses` + streaming.
- `apps/web/src/lib/api/public-feed.ts:32,59` — catch-alls intended to mask a missing endpoint also mask
  a 500, an auth failure, or a network outage. **Guests see a plausible empty Explore feed during a real
  incident**, with nothing logged.
- `apps/web/src/app/(auth)/register/page.tsx:173-175` — the `PATCH` persisting the user's industry and
  journey stage is wrapped in a bare `catch { }`. **Silent data loss during onboarding** of the two
  fields that drive matchmaking, brief curation and directory placement. "Non-fatal" is defensible;
  *invisible* is not.
- `config/services.php:57-59` — `NOMINATIM_ENABLED` defaults `true` while `NOMINATIM_CONTACT` defaults
  null and is absent from the template, producing `User-Agent: SBH-Community/1.0 (contact )`. An empty
  contact **violates the OSM Nominatim usage policy and is a documented cause of IP blocking** — and the
  service's own docblock states a contact is required.

#### LOW RISK — acceptable debt

- `streak-chip.tsx:27` — **stale** TODO claiming "no streak feature"; the endpoint shipped
  (`routes/api_v1.php:322`, `DailyController.php:65-74`). Delete it before it misleads someone into
  rebuilding a shipped feature; also update `UX-PATTERNS.md:172`.
- The AI driver TODOs are accurate operator documentation sitting beside the `enabled()` guard.
- `ImportOfficialOpportunities.php:22` is a **model TODO** — explicitly refuses to "ship brittle or
  unverified scraping", with terms/robots and dedupe-key guidance for the future implementer.
- `composer-defaults.ts:8`, `composer.tsx:214,577`, `register/page.tsx:179`, three migration docblocks,
  and `DailyController.php:70` — all cosmetic or forward-compatible schema headroom.

#### What Was Done Well

- **Zero FIXME/HACK/XXX/deprecated/commented-out-code/`@ts-ignore`/skipped tests** — genuinely unusual
  at this codebase size.
- **A disciplined, uniform marker convention**: every TODO is `BACKEND-TODO` and names the missing
  endpoint, the current fallback, and where to wire the real thing. `UX-PATTERNS.md:164-176` maintains
  a stub-to-fallback index. This is how TODOs should be written.
- **Null drivers fail closed, and the guard is upstream of the work** — `abort_unless(...->enabled())`
  before any order or stream is created. No null driver returns a success-shaped result on a money path.
- **Honest-UX discipline enforced in code and comments** — repeated explicit refusals to fabricate
  member counts, reach estimates, or streak countdowns. Rare, and worth preserving.
- Signed, short-lived (5-minute) download URLs for paid deliverables.

---

### Dimension 15: Logging & PII Safety

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −10) |
| **Status** | WARN |
| **Standards Source** | `quality.md` not in the always-fetch set; audited against intent + POPIA |
| **Issues Found** | 0 Critical, 4 High, 6 Medium, 4 Low |

**Summary:** **Log *content* discipline is exceptional** — across all 19 `Log::` calls in `apps/api`
there is not one email, phone, ID number, name, coordinate, message body, post body, password or
token. Zero `console.*` in all of `apps/web/src`. No query logging, no Telescope/Debugbar/Clockwork,
no body-logging middleware. **The exposure is retention and rotation, not content**: personal data
lands in durable stores with no pruning, no rotation and no retention policy anywhere in the repo —
a direct POPIA §14 problem, and on a single VPS also an availability risk.

#### HIGH

- **H1: Unbounded log growth — no `logging:` options on any of the six prod services.** With
  `LOG_CHANNEL=stderr`, supervisord's `_maxbytes=0`, and Docker's default `json-file` driver having no
  `max-size`/`max-file`, every Laravel warning, nginx access line and MySQL line accumulates forever in
  `/var/lib/docker/containers/*/*-json.log`. **MySQL is on the same host, so disk-full takes down the
  database, not just logging.** It also makes the H2/H3 retention problems structural.
- **H2: nginx access logs retain client IP + full request URL indefinitely.** `docker/nginx/prod.conf`
  contains **no `access_log`/`log_format` directive at all**, so nginx falls back to `combined`
  (`$remote_addr … "$request" … "$http_user_agent"`) written to `/dev/stdout` → the unbounded driver
  from H1. `$request` embeds `@handle` identifiers. The app's **own privacy policy**
  (`legal/privacy/page.tsx:41`) classifies IP + device data as personal data, and `:76-78` promises
  *"When you delete your account we permanently remove your personal data"* — **nginx logs are
  untouched by account deletion.**
- **H3: `activity_logs` stores IP + user agent forever, and rows survive erasure.**
  `app/Support/Activity.php:26-34` writes `ip` and `user_agent` on every login, logout, token issue,
  data export, consent and verification. `ActivityLog` does **not** use `Prunable` and nothing schedules
  a prune. Worse, `AccountController.php:60-63` **deliberately re-stamps identity into `meta`** before
  deletion (`meta.handle`, `meta.user_id`); the FK is `nullOnDelete` so `user_id` is nulled, but
  `meta.handle`, `ip` and `user_agent` persist — **re-identifying the erased subject** and partially
  defeating the §24 erasure right the same controller implements.
- **H4: Unscrubbed exception text is exported to a third party as GitHub issue bodies.**
  `GithubIssueTracker.php:100-127` posts `$alert->title`/`$alert->body` verbatim; `Alert.php:56-57`
  builds those from the **raw exception message**. `SentryScrubber` runs on *outbound Sentry* events —
  there is **no scrubber at all on this path**. Exception messages routinely embed PII
  (`Duplicate entry 'member@example.co.za' for key 'users_email_unique'`, mail-transport failures with
  recipient addresses). This is a **cross-border transfer of South African personal data (POPIA §72),
  potentially into a public repository.** `NullIssueTracker.php:18-24` writes the same content to the log.

#### MEDIUM

- **M1** Structured JSON logging unreachable in production — **third independent confirmation**, this
  time with the full three-step chain: `LOG_CHANNEL=stderr` → `stack`/`LOG_STACK` never resolved → the
  `stderr` channel's `LOG_STDERR_FORMATTER` is set in **no env file**, so Monolog falls back to
  `LineFormatter`. `docs/observability.md:14-18` overstates the shipped posture.
- **M2** `SentryScrubber` covers less than its docblock claims (also Dimension 11 H4). Three blind
  spots beyond breadcrumbs: **exception messages and the event message are not scrubbed at all** (the
  scrubber is purely key-based, so a PII *value* inside a `SQLSTATE` string passes through — the most
  likely leak in practice); user context is uncovered; and `REDACT_KEYS` omits name, handle, DOB and
  **coordinate keys**, notable for a platform handling location.
- **M3** The Next.js Sentry client has **no scrubber at all** — all three configs set
  `sendDefaultPii: false` but define no `beforeSend`/`beforeBreadcrumb`, while `client.ts:132-136`
  adds a breadcrumb on every failed call whose `path` embeds user handles.
- **M4** No request/correlation ID anywhere — **fourth independent confirmation**. Beyond triage, this
  makes the "who accessed what" question **POPIA §22 breach notification requires you to answer**
  largely manual.
- **M5** `failed_jobs` payloads retained forever — the `payload` column holds serialised Eloquent
  models, so a failed notification/mail job retains recipient data indefinitely and **survives account
  deletion** (not FK-linked to `users`). No `queue:prune-failed` is scheduled.
- **M6** `apps/api/.env.example:94` sets `MAIL_MAILER=log` in dev, writing **full email bodies —
  including password-reset links and verification tokens — to `storage/logs/laravel.log`**. Production
  correctly uses `smtp`. Mailpit is already running in `docker-compose.yml:31-34`, so
  `MAIL_MAILER=smtp` + `MAIL_HOST=mailpit` would be the safer default.

#### LOW

- **L1** `LOG_LEVEL=warning` suppresses the codebase's only `Log::info` (`GithubIssueTracker.php:70`),
  so a silently degrading GitHub search — producing duplicate issues per fingerprint — is invisible in
  production. The level is defensible; the call should be `warning`.
- **L2** `ReconcileOrders.php:97-101` logs the full array of stuck order references (pseudonymous but
  joinable to a buyer) — fine with a bounded retention window, which doesn't exist today.
- **L3** ffmpeg error strings may quote user-supplied original filenames (`sipho-mabena-id-copy.mp4`).
  Using the ULID rather than the path is the right call; the residual risk is in `$e->getMessage()`.
- **L4** The four AI-driver `catch` blocks log `$e->getMessage()`; Guzzle truncates response bodies into
  exception messages on some error classes, so there is a narrow path for prompt echo. Worth a length cap.

#### What Was Done Well

- **Zero PII in application logs** across all 19 `Log::` calls — every context array uses ULIDs,
  fingerprints, status codes or counts. The single most important result of this dimension, and it is clean.
- **The AI drivers log status codes, never payloads** — the obvious place a social platform leaks
  user-generated content into logs, avoided deliberately. **The highest-value near-miss in the codebase.**
- **Zero `console.*` across all of `apps/web/src`.**
- **No query logging, no Telescope/Debugbar/Clockwork** — bound query parameters, the classic mass-PII
  leak, are never logged.
- **Session Replay deliberately excluded** with the POPIA reasoning inline — the correct and non-obvious
  call; Replay would have captured DM content and profile data wholesale.
- **A purpose-built POPIA audit trail exists**, with `moderation_actions` deliberately omitting
  IP/user-agent — least-privilege by design — and the migration docblock citing the "record of
  processing" posture explicitly.
- **Data-subject rights are implemented, not just documented** — export (§23) and erasure (§24) with
  re-confirmation, and the erasure event is itself audited.
- The prod compose file deliberately withholds secrets from the DB container — a good instinct that
  just needs extending to log configuration.

---

### Dimension 20: Dependency Management

| Property | Value |
|----------|-------|
| **Score** | **6/10** (raw deductions −6.75) |
| **Status** | PASS (marginal) |
| **Standards Source** | `go.mod`/lib-commons mandates **N/A** — no Go. Judged on composer/pnpm equivalents. |
| **Issues Found** | 0 Critical, 3 High, 3 Medium, 3 Low |

**Summary:** Pinning discipline and build reproducibility are **genuinely strong** — zero `*`, zero
`dev-master`, zero VCS/path repos, zero `replace`, `minimum-stability: stable`, frozen installs in
both Docker and CI, and a pnpm lockfile verified in **exact** sync across all 40 specifiers. The tree
is current (most releases May–July 2026) and no locked package carries an `abandoned` flag. The gaps
are process, not state: no CVE scanning, no update automation, and one hand-edited lockfile.

- PHP: 13 prod + 8 dev direct, 203 locked | Node (web): 28 prod + 12 dev, 40 importers
- Lockfiles committed: **yes, both** | pnpm lock ↔ manifest drift: **none**
- **Explicitly not verified:** `vendor/` is absent and neither `composer` nor `php` is on PATH, so
  `composer audit` could not run. Freshness was assessed by reading locked versions and release dates.
  **This is a staleness assessment, not a vulnerability assessment.**

#### HIGH

- **H1: `composer.lock`'s content hash was hand-patched, not regenerated.** Commit `96da572`
  ("Refresh composer.lock content hash for php ^8.3 requirement") changed **2 lines** of the lockfile.
  A real `php: ^8.2 → ^8.3` constraint change forces `composer update --lock`, which rewrites the
  platform requirement in *every* affected package entry. A hand-written hash makes `composer install`
  **stop warning that the lock is stale while the resolution may no longer satisfy the manifest** — and
  both `apps/api/Dockerfile:7` and `.github/workflows/ci.yml:44` trust that hash.
- **H2: No CVE scanning anywhere in CI.** Three jobs, none running `composer audit`, `pnpm audit`, or
  any SCA scanner. With 203 locked PHP packages a known-vulnerable transitive dep ships silently.
  `composer audit --locked` needs no `vendor/` and would cost seconds in the existing install step.
- **H3: No automated dependency updates** — no `dependabot.yml`, no `renovate.json`. Combined with M3's
  exact pins on `next`/`react`, security patches for the two most exposed packages require a human to
  notice them.

#### MEDIUM

- **M1** `apps/api/package.json` is a **dead, uninstalled, unmanaged manifest** — 6 floating `^`
  devDependencies, not in `pnpm-workspace.yaml`, no lockfile, no `node_modules`, and already incoherent
  (`resources/js/echo.js` imports `laravel-echo` and `pusher-js`, **neither declared**). Its only
  consumer is the stock Laravel welcome page. Yet `composer.json:52-53` still wires `npm install` +
  `npm run build` into `composer setup`, so setup attempts an unlocked, unreproducible install.
- **M2** `apps/api/.github/workflows/{issues,pull-requests,tests,update-changelog}.yml` are tracked but
  **never execute** — GitHub Actions only reads `.github/workflows` at the repo root. Dead files that
  look like CI coverage; `tests.yml` in particular **looks like it runs the test suite and does not.**
- **M3** Exact pins on `next: 16.2.10`, `react: 19.2.4`, `react-dom`, `@playwright/test`,
  `eslint-config-next` with no update automation. Exact pinning is defensible on its own, but exact
  pins *without* automation is the one combination that reliably goes stale.

#### LOW

- **L1** No `engines` field, no `.nvmrc`/`.node-version`. Node 22 is asserted in two disconnected places
  (`apps/web/Dockerfile:1`, CI), so a local dev on Node 20 or 24 gets no warning. Also
  `@types/node: ^20` while the runtime is Node 22 — types lag by a major. **PHP is handled better**:
  `php: ^8.3` plus `config.platform.php: 8.3.0` make resolution deterministic, which is precisely why
  `--ignore-platform-reqs` in the vendor stage is safe (and the Dockerfile comment says so).
- **L2** Freshness is good — `laravel/framework v12.63.0`, `filament v4.11.8`, `symfony v7.4.13-14`,
  `guzzle 7.14.0`, `sentry-laravel 4.27.0`, `phpseclib 3.0.55`. Oldest entries are stable low-churn
  libs, none old relative to its own cadence.
- **L3** Empty root `node_modules/` (pnpm artifact, gitignored) — cosmetic.

#### What Was Done Well

- **Dev dependencies are cleanly excluded from production, and both halves were verified** —
  `--no-dev` install *and* `dump-autoload --optimize --no-dev`, plus a grep of `app/`, `bootstrap/`,
  `config/`, `routes/` for Faker/Whoops/Mockery/Pest/Collision returning **zero real hits** (the three
  matches were the English word "collision" in two comments and the `faker_locale` config key).
- **Reproducible builds genuinely protected** — no `repositories`, no `path`/`vcs`, no `replace`; all
  203 packages resolve from `zip` dists; frozen installs in both Docker and CI.
- **pnpm lockfile exactly in sync** — all 40 specifiers diffed, zero mismatches, and no `overrides`,
  `patchedDependencies` or `link:`/`file:` entries to undermine it.
- **Zero unused frontend dependencies** — all 28 runtime packages have at least one import.
- **No framework-duplicating dependencies**, and the UI stack uses the **`radix-ui` umbrella package
  consistently across all 24 primitives** rather than mixing individual `@radix-ui/react-*` packages —
  the usual source of duplicate-Radix-version bugs, absent here.
- CI deliberately omits a `version:` from `pnpm/action-setup`, with a comment explaining the
  "Multiple versions specified" failure, so `packageManager` stays the single source of truth.

---

### Dimension 19: Testing Coverage

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −14.25) |
| **Status** | WARN |
| **Standards Source** | mockgen/testify mandates **N/A** — no Go. Judged on Pest/PHPUnit/Mockery equivalents. |
| **Issues Found** | 0 Critical, 6 High, 8 Medium, 5 Low |

**Summary:** In raw breadth the Laravel suite is genuinely strong — **973 tests across 153 files**, run
against **both SQLite and real MySQL 8**, with zero skipped/todo/`only()` tests and — notably — **zero
uses of `withoutMiddleware()` or `withoutExceptionHandling()`**, so no test disables the authorization
it is meant to exercise. The problems are concentrated and specific: a CI trigger gap, two auth tests
that regression-protect a live vulnerability, one vacuous test hiding a completely broken production
path, and no meaningful frontend testing.

- API test files: **153** (146 Feature, 4 Unit) | ~**973** cases | Feature:Unit **146:4** (inverted pyramid)
- Web tests: **2 Playwright assertions in 1 file** for 340 source files
- Coverage measurement: **none** (`coverage: none`, no `<coverage>` block, no threshold)

#### HIGH

**H1: Same-repo pull requests run no jobs — and skipped jobs report green.**
`.github/workflows/ci.yml:19-24` (repeated at `:47-50`, `:88-91`) — **auditor-verified.** All three
jobs carry `if: github.event_name != 'pull_request' || head.repo.full_name != github.repository`.
**The intent is legitimate and documented** — skip the duplicate same-repo PR run because the `push`
run already covers that branch. The gap is that `push` is scoped to `branches: ["main", "claude/**"]`
(`:4-6`). So a same-repo branch outside those two patterns — `fix/payfast`, `hotfix-*`,
`dependabot/**` — gets **no push run and a skipped PR run: zero tests, PR green**, because GitHub
reports skipped jobs as successful to branch protection. Even on `claude/**` branches, the check gates
on the *branch head*, never the merge result, so semantic conflicts between concurrent PRs are
invisible. Today the whole history is squash-merged `claude/**` PRs so push CI is doing the work — the
guard is one branch name away from silently disabling CI.

**H2: `SocialAuthTest.php:44-58` asserts the account-takeover as correct behaviour.** The suite's only
assertion about this path is `assertAuthenticatedAs($existing)` — so **the vulnerability is now
regression-protected and any fix will be reported as a broken test.** (Independently found by the
auth explorer; two explorers converged on it.) Blast radius is worse than login:
`DataRightsTest.php:44` shows a password-less social account can be deleted by typing its **public
handle**, so a takeover also yields account deletion without the password.

**H3: `SocialAuthTest.php:24-42` asserts provider email claims are trusted as verified.** It asserts
`email_verified_at` is non-null after callback, locking in `AuthService.php:58,62-63` force-verifying
without inspecting any provider `verified`/`email_verified` claim.

**H4: `Notification::fake()` hides a password-reset flow that is broken in production.** Both tests in
`PasswordResetTest.php` open with the fake, which intercepts dispatch **before** `toMail()` renders —
so Laravel's default `ResetPassword::resetUrl()` → `route('password.reset')` is never called. Verified
absent: no `password.reset` named route, no `createUrlUsing()`/`toMailUsing()`, no
`sendPasswordResetNotification()` override, no reset notification in `app/Notifications/`. **Password
reset throws `RouteNotFoundException` in every non-testing environment while both tests pass.** The
second test compounds it by reading the token from the *faked object* rather than the DB. (Third
explorer to reach this, via a different route.)

**H5: Password reset does not revoke sessions or tokens, and nothing tests for it.** `TokenTest.php`
has excellent revocation coverage (expiry, listing, self-revoke, cross-user 404, revoke-all) but no
test asserts the standard post-compromise control. (Corroborates Dimension 6 H2.)

**H6: Moderation and verification admin actions are untested.** `ReportTest.php` covers report
*creation* only — **nothing tests what a moderator does**: resolving, dismissing, removing content, or
banning. `AdminAccessTest.php:45-62` only asserts HTTP 200 on a URL list. **18 of 31 Filament resources
are never named in any test**, including `Reports` and `BusinessVerifications` — and verification
status is the gate for ESD programme money (`SupplierEnrolmentApiTest.php:43`), yet nothing tests who
can flip that flag.

#### MEDIUM

- **M1** `apps/web` has no tests beyond a backend-less smoke check whose own header states it needs no
  API. **By construction it can never catch an API contract break, a broken authenticated view, a
  form-submission bug, or a state regression.** No Vitest/Jest/Testing Library/MSW.
- **M2** No coverage measurement or threshold anywhere — nobody can state what fraction of 93
  controllers the 973 tests reach, or detect regression.
- **M3** `Http::fake()` with **zero request assertions in 6 files** — notably `PayFastItnTest.php:105`
  fakes the postback but **never asserts the body posted to PayFast's validate endpoint**. A malformed
  payload would return INVALID in production while every test stays green.
- **M4** **51 of 146 Feature files contain no 4xx assertion at all**, including money- and
  privacy-adjacent ones: `FreeEnrolTest`, `CommerceDepthTest`, `PayFastItnTest`, `ActivityLogTest`,
  `DataRightsTest`, `CrmWebhookTest`, `MasterResetTest`, three ESD files, `DmPrivacySettingTest`.
- **M5** Only 2 policies for 80 models, so all authorization is inline in 93 controllers and none of it
  is unit-testable — **this is why the pyramid is inverted** and why M4's gaps exist.
- **M6** No login/token rate-limit test (only register has one); no email-verification enforcement,
  endpoint, or test; no 2FA anywhere.
- **M7** Playwright `retries: 1` in CI — with only two tests, a retry masks rather than tolerates flake.
- **M8** Framework scaffolding left in the suite (`tests/Unit/ExampleTest.php` asserting `true`;
  `tests/Feature/ExampleTest.php` passing only because `routes/web.php` still serves the stock welcome view).

#### LOW

- **L1** No factories for the **entire commerce domain** (`Order`, `OrderItem`, `Product`, `Store`,
  `Purchase`, `ProductOffer`) — four near-identical hand-rolled fixture builders that will drift.
- **L2** Datasets barely used — 5 `->with()` calls across 973 tests.
- **L3** `DemoContentSeeder.php` is 1,552 lines (67% of all seeder code) — well-tested but a single
  point of coupling for three test files.
- **L4** `UserFactory` has no `banned()`/`admin()` states, so tests reach for `forceFill`.
- **L5** Assorted cleanup.

#### Coverage by critical path

| Path | Verdict |
|---|---|
| PayFast ITN webhook (16 tests) | **Strong** — best-covered area in the repo |
| Checkout (10), signed downloads (13), messaging (63), uploads (26), block/mute (21) | **Strong** |
| API tokens (8), register (7) | **Strong / good** |
| Login (5) | Adequate — no rate-limit test |
| IDOR / authorization | **Good for tested modules** — 175 authz assertions; ESD multi-tenant tested from both sides |
| Moderation / reports | **Half-covered** — creation only |
| **OAuth / social** | **Actively harmful** (H2, H3) |
| **Password reset** | **Vacuous** (H4) |
| **Email verification** | **Absent** |
| **Frontend** | **Effectively none** |

#### What Was Done Well

- **Dual-database CI** — the full suite runs twice, SQLite `:memory:` *and* a real MySQL 8 service
  container, catching collation/strict-mode/JSON/date divergence that single-DB Laravel suites ship. Rare.
- **Every Feature test hits a real database** — no stubbed repositories, no mocked Eloquent.
- **Zero test-hygiene debt**, and critically **zero `withoutMiddleware()`/`withoutExceptionHandling()`** —
  no test disables the authorization or throttling it exists to exercise. Very few suites this size are this clean.
- **Every `fake()` is paired with a matching `assert` in the same file** (32 files checked, 0 orphans).
- **Regression tests are annotated with their origin** (`Payment-loss regressions (audit CB-9 / CB-13)`,
  `Double-charge regressions (audit CB-6)`, `Token lifetime + revocation (audit CB-2)`), each explaining
  the failure mode being prevented — future maintainers know exactly what breaks if they delete the test.
- **Payment-loss reasoning is unusually sophisticated** — the suite distinguishes "transport failure →
  503 so PayFast redelivers" from "invalid signature → 200 and drop", and separately asserts a *receipt*
  failure must still 200 because retrying would find the order paid and skip receipts forever, with
  `shop:reconcile-orders` covering replay. **Production-incident-informed testing.**
- **Multi-tenant isolation tested from both sides** — "sees only its own" *and* "cannot reach another's".

---

## Batch 3 Results

### Dimension 24: Container Security

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −12) |
| **Status** | WARN |
| **Standards Source** | `devops.md` **UNAVAILABLE (404)** — audited against CIS Docker Benchmark / NIST SP 800-190 |
| **Issues Found** | 1 Critical, 4 High, 5 Medium, 2 Low |

**Summary:** Both Dockerfiles use genuine multi-stage builds, **no Docker socket is mounted anywhere**,
and — importantly — **production publishes no database or cache ports at all**, so the classic
"database exposed to the internet" critical does not exist here. The web image does privilege-drop
correctly and is the model the API image needs. The gaps: the API container's init runs as root, a
shell wrapper silently defeats Redis's own privilege drop, and no `.dockerignore` exists at either
context while `.env.prod` and DB backups sit inside one of them.

| Container | Multi-stage | Runs as | Base pinned | Healthcheck |
|---|---|---|---|---|
| `api` | Yes (3 stages) | **root** init; app code `www-data` | tag only | **No** |
| `web` | Yes (3 stages) | **`nextjs` (non-root)** ✅ | tag only | **No** |
| `nginx` / `mysql` / `redis` / `certbot` | n/a | root / mysql / **root** / root | tag only; certbot **`:latest`** | No / Yes / No / No |

#### CRITICAL

**C1: The `api` production container's init runs as root.** `apps/api/Dockerfile:20-37` never sets
`USER`; `supervisord.conf:17-20` sets `user=root`; `[program:php-fpm]` has no `user=`, so the FPM
master is root. **Stated for accuracy — the nuance matters:** `[program:queue]`, `[scheduler]` and
`[reverb]` all set `user=www-data`, and the stock FPM pool runs workers as `www-data`, **so a PHP RCE
lands as `www-data`, not root.** The exposure is that PID 1 and the FPM master hold full root with all
default capabilities and no `no-new-privileges`, so any `www-data`→root privesc (supervisord control
socket, setuid binary, runc CVE) yields a root process against the host kernel — the standard
container-escape precondition. The boot-time `chown -R` also walks a user-writable volume as root.

#### HIGH

- **H1: No `.dockerignore` at either context, and production secrets live inside the web context.**
  Web builds with `context: .` and `COPY . .`, while the deployed repo root holds **`.env.prod`**
  (APP_KEY, DB/Redis passwords, SMTP, OAuth secrets, `VAPID_PRIVATE_KEY`, `REVERB_APP_SECRET`),
  **`.vapid-keys.txt`**, and **`./backups/`** (full MySQL dumps + user media/PII). These land in a
  **build-stage layer**. They do *not* reach the final runner image (which copies only
  `.next/standalone`/`static`/`public`) — **which is why this is HIGH, not CRITICAL** — but the layer
  persists in the VPS builder cache and becomes CRITICAL the moment inline cache, `--target build`, or
  registry cache export is introduced. Context transfer is also 1.1 GB per build.
- **H2: Redis runs as root in production because the `command:` override bypasses the image's own
  privilege drop.** `docker-compose.prod.yml:34` uses `command: sh -c 'redis-server …'`. The official
  entrypoint only `exec gosu redis` when `$1 = "redis-server"` — here `$1 = "sh"`, **so the drop never
  fires.** Dev is unaffected (no override). A Redis exploit (Lua escape, module load,
  `CONFIG SET dir` file write) then runs as root instead of uid 999. **One-line fix: `user: "999:999"`.**
- **H3: Floating tags, including `certbot/certbot:latest` in production** — and certbot has write
  access to the cert volume nginx serves TLS from, so **the highest-trust component is on the loosest
  tag**. Also `composer:2` (moves across all of 2.x), `php:8.3-*-alpine`, `node:22-alpine`, `mysql:8.0`,
  `redis:7-alpine`, `nginx:1.27-alpine` — none digest-pinned.
- **H4: Dev publishes MySQL and Redis on `0.0.0.0`, Redis with no password.** Compose port mappings
  bind all interfaces. On café Wi-Fi, an office LAN or a cloud dev box that is an **unauthenticated
  Redis** — the most-scanned mass-exploitation target — plus MySQL root with password `secret`.
  Dev-only, hence HIGH. **Production gets this right.**

#### MEDIUM

- **M1** Zero occurrences of `security_opt`, `cap_drop`, `read_only`, `user:`, `tmpfs`, `pids_limit`
  across both compose files. Every container keeps the full default capability set (`CAP_NET_RAW`
  enables ARP/DNS spoofing on the shared bridge) — and combined with C1/H2, **two production
  containers are root *with* all default caps**.
- **M2** No `HEALTHCHECK` in either Dockerfile; 1 of 6 prod services has one. `restart: unless-stopped`
  cannot detect a *hung* php-fpm or Next.js process. (Fourth confirmation.)
- **M3** The dev `web` service runs `pnpm install` **as root over a writable bind mount of the entire
  repo** — so one compromised transitive dependency's lifecycle script has read-write access to
  `.env.prod`, `.git` and `backups/` on any machine holding them.
- **M4** Composer and the full `-dev` toolchain are left in the production runtime image
  (`Dockerfile:27` copies the composer binary into the *prod* stage and never removes it). **A live
  `composer` binary in production is a ready-made "fetch and execute arbitrary code from the internet"
  primitive** for an attacker who lands as `www-data`. `COPY . .` also bakes in `tests/`, `docs/`,
  `phpunit.xml` and `.github/`.
- **M5** nginx master runs as root (only needed for :80/:443 binding, which `CAP_NET_BIND_SERVICE`
  covers) and serves `apps/api/public` straight off the host checkout, so anything an operator drops
  there is instantly web-reachable. The `:ro` flag is already correct.

#### LOW

- **L1** 1.1 GB build context and an oversized runtime image — both consequences of H1/M4.
- **L2** `deploy-vps.sh:112-113` instructs setting `NEXT_PUBLIC_VAPID_PUBLIC_KEY` as a build arg that
  **does not exist** in the Dockerfile; the documented step silently no-ops. (No security impact — the
  VAPID *public* key is public by design. Corroborates Dimension 13 L3.)

#### What Was Done Well

- **Production publishes no MySQL or Redis ports at all** — not even `expose:` for mysql; `api` and
  `web` use `expose:` only, so nothing but nginx is reachable off the bridge network. **This is the
  correct topology and closes what would otherwise be a CRITICAL.**
- **`apps/web/Dockerfile:25,29` — `addgroup -S nodejs && adduser -S nextjs -G nodejs` then
  `USER nextjs`.** Textbook, and exactly the pattern the API image needs.
- **No Docker socket mounted anywhere**; no `privileged: true`, no `cap_add`, no `network_mode: host`.
- **No secrets passed as build args** — the only `ARG`s are `NEXT_PUBLIC_*`, public by definition;
  runtime secrets arrive via `env_file`, which never lands in image history.
- **Genuine multi-stage discipline**, with the web runner copying only the standalone output — the
  reason H1 stayed HIGH rather than CRITICAL.
- **Every nginx bind mount is `:ro`**, including the media and cert volumes.
- **Application PHP source is root-owned and read-only to `www-data`** (only `storage` and
  `bootstrap/cache` are chowned) — **an RCE cannot rewrite application PHP files.**
- **`nosniff` is re-asserted inside the `/storage/` location** — a subtlety most nginx configs miss.
- Deliberate MySQL secret scoping with a comment explaining why; signal-correct `exec`/`trap` handling.

---

### Dimension 25: HTTP Hardening

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −6.75) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 2 High, 6 Medium, 3 Low |

**Summary:** TLS is enforced end-to-end with a modern, AEAD/ECDHE-only cipher list, and **CORS is
correct and notably so** — single env-driven origin, empty `allowed_origins_patterns`, no wildcard
with credentials, and a localhost dev fallback so a missing `FRONTEND_URL` **fails safe**. The gaps
are a total absence of CSP and a header-inheritance bug on the user-media location.

#### Auditor note — P1-9 verified, with a correction that matters

`docs/PRODUCTION-READINESS-PLAN.md` P1-9 claims "No CSP, and headers dropped on user media."
**Both halves are true, but the second is imprecise in a way that changes the risk.** The `/storage/`
block does drop HSTS, X-Frame-Options and Referrer-Policy — **but it re-asserts
`X-Content-Type-Options: nosniff`**, which is the one header actually blocking stored XSS on that
surface. The plan's phrasing implies nosniff is gone; it is not. **This correction should be carried
back into the plan**, because it changes the remediation priority: the media surface is not currently
XSS-exposed, it is HSTS- and framing-exposed.

| Header | Present | `location /` | API + `@laravel` | `^~ /storage/` | `:8080` Reverb |
|---|---|---|---|---|---|
| Strict-Transport-Security | Yes | inherited | inherited | **DROPPED** | **absent** |
| X-Content-Type-Options | Yes | inherited | inherited | **re-asserted** ✅ | **absent** |
| X-Frame-Options | Yes | inherited | inherited | **DROPPED** | **absent** |
| Referrer-Policy | Yes | inherited | inherited | **DROPPED** | **absent** |
| **Content-Security-Policy** | **No** | — | — | — | — |
| Permissions-Policy / COOP / CORP / COEP | **No** | — | — | — | — |

#### HIGH

- **H1: No Content-Security-Policy anywhere** — not in nginx, not in `next.config.ts` (no `headers()`
  in the `withSentryConfig` chain), no `middleware.ts`, no Laravel header middleware. For a social app
  rendering user-authored content, CSP is **the only defence-in-depth layer under a reflected/DOM XSS**.
  No `frame-ancestors` either, so clickjacking protection rests entirely on the legacy
  `X-Frame-Options`, which isn't honoured for `<embed>`/`<object>`. And no `connect-src` bound, so an
  injected script can exfiltrate to any origin. Fix requires a **nonce-based CSP in Next.js
  middleware** — nonces are per-request and must be injected into the RSC payload, so nginx cannot
  supply them. `connect-src` must include the Reverb `wss` origin; Sentry needs no exception because
  `tunnelRoute: "/monitoring"` is same-origin.
- **H2: `/storage/` drops three of four headers.** `prod.conf:50-57` — the `^~` modifier suppresses the
  regex block, so **every user-uploaded file is served here**, and two local `add_header` directives
  discard the server-level set. The comment at `:53-54` shows the author **knew the inheritance rule
  and still under-applied it**. What is genuinely lost: HSTS is **never sent on any media response**,
  so a user whose first contact with the origin is an `<img>` on `/storage/` never gets the pin —
  defeating HSTS's first-visit assumption; framing protection is gone; and full URLs leak on
  media-triggered navigations. **Why `nosniff` is load-bearing here:** `UploadService.php:103` derives
  the stored extension from a **client-declared** MIME and `assemble()` never content-verifies the
  bytes, so a user *can* store arbitrary content at a `.mp4` path — `nosniff` plus nginx's
  `video/mp4` type is what stops that becoming stored XSS. (Direct-upload paths *are* content-checked
  via Laravel's `mimes:`.)

#### MEDIUM

- **M1** HSTS lacks `preload` (2-year max-age and `includeSubDomains` are correct); the `:8080`
  WebSocket vhost sends **no headers at all**.
- **M2** No `Permissions-Policy` — camera/microphone/geolocation/payment remain delegable to any
  embedded frame. Audit before blocking mic/camera outright, given web push and live sessions.
- **M3** **The `Secure` cookie flag works only by accident.** `config/session.php:172` resolves to
  `null`; it becomes `true` solely because `prod.conf:76` sets `fastcgi_param HTTPS on`, so
  `Request::isSecure()` is true and Symfony's `setSecureDefault(true)` applies. **Remove or typo that
  one line and every session and XSRF cookie silently loses `Secure`, with no error and no test
  failure.** (Third confirmation of the missing env key, with the clearest mechanism.)
- **M4** `SESSION_DOMAIN=.example.com` — the leading dot scopes the session cookie to **every**
  subdomain, though web and API are the same host behind one nginx. Any future or compromised
  subdomain (staging, a CNAME'd SaaS vendor) can read and set the session cookie.
- **M5** TLS: no OCSP stapling (clients pay a full round-trip, some fail open), `ssl_session_tickets`
  left on with keys generated at startup and never rotated — **eroding forward secrecy for resumed
  sessions** on a long-lived process. The `:8080` block also omits `ssl_session_cache`, so every
  WebSocket reconnect does a full handshake.
- **M6: The body-size chain is incoherent, and PHP is the binding constraint.**
  `client_max_body_size 25m` exactly equals `deliverable_max_kb` (25600 KiB) with **zero headroom for
  multipart boundary overhead**, so a genuine 25 MiB deliverable 413s before Laravel validates — the
  documented maximum is unreachable. Worse: `apps/api/Dockerfile:32` copies **only** `opcache.ini`, so
  no php.ini is active and PHP's defaults apply — **`upload_max_filesize=2M`, `post_max_size=8M`. Any
  single-request upload above 8 MB is discarded by PHP** before either the nginx or Laravel limit is
  reached. The 1 MiB chunked path is unaffected, which is probably why this has gone unnoticed.
  (Independently reaches the same missing-php.ini root cause as Dimension 5 M3.)

#### LOW

- **L1** `server_tokens off` appears nowhere and `expose_php` is not disabled (no php.ini), so
  `Server: nginx/1.27.x` and `X-Powered-By: PHP/8.3.x` give version-precise fingerprints.
- **L2** Duplicate `Cache-Control` on media — `expires 7d` already emits one, then `add_header` appends
  a second; `immutable` arrives without `max-age` on its own line.
- **L3** `return 301 https://$host$request_uri` with `server_name _` — not browser-exploitable, but a
  reflector for non-browser clients and log poisoning.

#### What Was Done Well

- **CORS is correct** — single env-driven origin, `supports_credentials` with an **empty**
  `allowed_origins_patterns`, paths scoped to `api/*`/`sanctum/*`/`broadcasting/*` rather than `*`, and
  a localhost dev fallback so a missing `FRONTEND_URL` in production **fails safe rather than opening up**.
- **`fastcgi_param HTTPS on` with an explanatory comment** — the single most commonly-missed line in a
  TLS-terminating-proxy + Laravel setup; its absence produces `http://` URL generation and unflagged
  cookies. **No mixed-content risk found** as a result.
- **The `@laravel` named-location fallback**, with a comment about `try_files` re-running location
  matching — a subtle nginx trap that routinely leaks API traffic into an SPA proxy.
- **`always` on the four server-level headers**, so they cover 4xx/5xx too.
- **The Next.js image optimizer is not a wildcard** — `remotePatterns` derived from the API URL with an
  explicit comment about `hostname: "**"` being an open-proxy/SSRF vector. Frequently gotten wrong.
- **The plan's own accounting is honest** — it credits HSTS and X-Frame-Options as live rather than
  over-claiming.

---

### Dimension 26: CI/CD Pipeline

| Property | Value |
|----------|-------|
| **Score** | **3/10** (raw deductions −23.5) |
| **Status** | FAIL |
| **Standards Source** | `devops.md` **UNAVAILABLE (404)** — audited against general GitHub Actions / deploy practice |
| **Issues Found** | 3 Critical, 6 High, 7 Medium, 8 Low |

**Summary:** CI itself is clean where it counts — **no script injection anywhere**, **no secrets in CI
at all**, and `permissions: contents: read` at the workflow root with a comment explaining why. The
failures are all on the deploy side: the update script recreates containers **before** backing up and
**before** migrating, there is **no code rollback path of any kind**, and CI builds nothing
deployable — the VPS builds from source, so the artifact CI tested is never the artifact that runs.

- Workflows that execute: **one** (`ci.yml`, 3 jobs). No deploy job — **CI never touches the server.**
- Deploy: manual SSH → `update-vps.sh` → `git pull` → `up -d --build` → `migrate --force`
- **Rollback: DB yes (pre-migration dump), code none.** Staging: none.

#### CRITICAL

**C1: The update script recreates production containers before backing up and before migrating.**
`scripts/update-vps.sh:52-67` — `up -d --build` (L53) → backup (L64) → `migrate --force` (L67). Three
compounding failures: (1) new code serves **public traffic against the old schema** for the whole
rebuild+mysqldump window, 30-120s, so any request touching a new column 500s or **writes partial
rows**; (2) the "pre-migration" backup is taken *after* the new code has been writing, so it is **not
a clean restore point**; (3) `set -euo pipefail` with no trap means a migration failure aborts with
new containers already live — half-deployed, no revert. (Third confirmation, with the backup-ordering
consequence newly identified.)

**C2: No code rollback path.** Deploy is `git pull` + build-from-source. No image tag, no digest, no
registry, no `rollback-vps.sh`. The previous good state exists **only as a git SHA**, and returning to
it means a full rebuild — PHP extensions compiled from source plus a Next.js production build — many
minutes of broken service, **on the same CPU trying to serve users**. MTTR for a bad deploy is tens of
minutes and the procedure is undocumented and untested.

**C3: No `.dockerignore`; the web build context is the repo root holding live secrets and PII backups.**
Second independent confirmation, and this explorer adds the deploy-cost angle: every build transfers
gigabytes of backup archives, **materially widening the C1/C2 rebuild window**.

#### HIGH

- **H1: The skip guard defeats required status checks, not just duplicate runs.** GitHub reports a
  *skipped* job as a **successful required check**, so the guard silently converts branch protection
  into a no-op for branches outside `main`/`claude/**`. And even where push CI runs, it tests the
  **branch head, not the merge result** — `origin/main` is 21 commits ahead of the feature branch, so
  semantic conflicts are never exercised. **Fix: drop the guard, scope `push` to `main` only, and let
  PRs carry all testing** — that removes duplication *and* the green-check hole.
- **H2: `deploy-vps.sh` is still pinned to the old feature branch — the sibling fix was missed.**
  `scripts/deploy-vps.sh:16` is `BRANCH="claude/social-engagement-pwa-5yayus"` and the documented
  bootstrap URL at `:5` fetches from that same branch, while `update-vps.sh:15` was corrected to
  `main` by PR #21. **Verified by the auditor.** `origin/main` is 21 commits ahead of that branch with
  nothing unique on it. So **any fresh VPS provisioned today installs 21-commit-stale code**, and the
  first `update-vps.sh` run then yanks it forward all 21 commits at once — the largest, least-tested
  possible first migration. Compounding: `origin/HEAD` still resolves to that branch, so the GitHub
  default branch is likely stale too, meaning new PRs target it by default.
- **H3** All third-party actions float on mutable major tags (`shivammathur/setup-php@v2`,
  `pnpm/action-setup@v4`). Blast radius is currently modest — read-only token, no secrets — but the
  runner has network egress and the full source tree, and the tokens become valuable the moment a
  deploy job or registry credential is added.
- **H4** **Zero lint or static analysis on the PHP application.** `laravel/pint` is in require-dev but
  grep finds **no invocation anywhere**; no PHPStan/Larastan/Psalm/Rector, no config files. The web app
  gets eslint + `tsc --noEmit`; the API gets tests only. Pint is installed and never runs.
- **H5** No CVE scanning, no dependency automation, and `certbot/certbot:latest` re-resolves on every
  `up --build` — **production silently changes underneath you.**
- **H6** **Backups are documented but never scheduled and never leave the host.**
  `backup-vps.sh:13-18` includes the exact crontab line and warns the default target is the same host —
  but `deploy-vps.sh` never installs it and never configures off-box replication. A freshly provisioned
  server has **no scheduled backups at all**; losing the VPS loses the database, the media, and every
  backup simultaneously.

#### MEDIUM

- **M1** CI builds nothing deployable. `pnpm build` runs on ubuntu-latest in CI, then separately inside
  `node:22-alpine` on the VPS against a different libc, and PHP extensions compile from source there.
  **A build that passes in CI can fail on the box — at which point production is already mid-deploy (C1).**
- **M2** No staging and no post-deploy smoke test. The script's last act is `compose ps` and an
  "Update complete" echo — **containers in a crash-restart loop still print it.** `/api/v1/status`
  exists and is never called.
- **M3** Dormant `pull_request_target` workflow with `pull-requests: write` calling
  `laravel/.github@main` (a mutable third-party ref) in `apps/api/.github/`. Inert today, but a live
  landmine if `apps/api` is ever split into its own repo.
- **M4** `cancel-in-progress: true` applies to `main` too, so **two merges in quick succession leave the
  commit that ships to production with no CI result at all** — only a "cancelled" status.
- **M5** `curl | bash` bootstrap as root from a mutable branch, no checksum, no signature — for a system
  the backup script itself describes as one "that takes payments".
- **M6** No `timeout-minutes` on any job (6-hour default). **M7** Branch protection cannot be verified
  from the tree — H1's severity depends entirely on it.

#### LOW

Duplicated SQLite/MySQL jobs that a matrix would collapse; Composer never cached (Node is — an
inconsistency, not a design); Playwright browsers re-downloaded every run; a stale
`PLAYWRIGHT_BROWSERS_PATH` comment; redundant `sleep 15` despite `service_healthy`;
`|| true` on admin creation followed by an unconditional "Done! Your app is live"; no JUnit artifact
from either PHP job.

#### What Was Done Well

- **No script injection anywhere.** Every `${{ }}` was checked: the only `github.event.*` references
  are in `if:` expressions, never interpolated into a `run:` block. **This is the single most commonly
  botched thing in GitHub Actions and it is clean here.**
- **No secrets in CI at all** — grep for `secrets.` across `.github/` returns zero hits.
- **`permissions: contents: read` at the workflow root with an explanatory comment**; no job widens it.
- **The API is tested against both SQLite and MySQL 8** with a real health-checked service container.
- **The backup script verifies its own output before it prunes** — greps the decompressed tail for
  mysqldump's `Dump completed` marker and refuses to prune older backups if absent; same for `tar tzf`.
  **This is the difference between having backups and thinking you have backups.**
- **The restore script verifies the dump *before* dropping the database**, prints an explicit
  destructive plan, and requires typing `RESTORE`. Textbook.
- **`MYSQL_PWD` instead of `-p<password>`** in both scripts, with a comment explaining it keeps the
  password out of the container's process list.
- **The VAPID private key is written to a mode-600 file rather than stdout**, with a comment explaining
  it's to stay out of terminal scrollback and screen shares.
- **Comment density throughout the shell scripts is excellent** — including `update-vps.sh:60-62`
  explaining why `migrate:rollback` is *not* a backup. Whoever wrote these was thinking about the reader.

---

### Dimension 29: Naming Conventions

| Property | Value |
|----------|-------|
| **Score** | **9/10** (raw deductions −1.75) |
| **Status** | PASS |
| **Issues Found** | 0 Critical, 0 High, 2 Medium, 3 Low |

**Summary:** **The strongest dimension in the entire audit.** `snake_case` dominates every wire-facing
layer with **zero casing deviations found** across 740 DB columns, ~335 JSON response keys, ~130
request fields, 595 TypeScript properties and ~150 route segments. Request and response conventions
**match**, so no client-side key translation is needed in either direction — and correctly, none exists.
The only findings are semantic (same concept, two names), not casing.

| Layer | Convention | Sample | Deviations |
|---|---|---|---|
| DB columns | `snake_case` | 740 declarations | **0** |
| JSON response fields | `snake_case` | ~335 keys, 26 Resources | **0** |
| Request body fields | `snake_case` | ~130 fields | **0** |
| TS API types | `snake_case` props, `PascalCase` names | 595 props | **0** |
| Route segments | `kebab-case` | ~150 | **0** |
| PHP classes/methods | `PascalCase`/`camelCase` | app-wide | **0** |

A regex sweep for `'[a-z0-9]+[A-Z]'` across all of `app/` returned exactly two hits, and **neither is
a response field**: `'dateModified'` on a third-party OCDS payload being *consumed*, and
`'updateEnabled'` on an *outbound* webhook to an external consumer. Both correctly conform to the
foreign contract rather than the internal standard.

#### MEDIUM

- **M1** `parent_comment_id` accepted but `parent_comment_ulid` returned — same field, same value.
  `CommentService.php:38` resolves it via `where('ulid', ...)`, so the value is unambiguously a ULID,
  and the `_id` suffix is **actively misleading** because the DB column of that name holds an internal
  integer FK. A client reading a reply must rename the key to post a sibling reply. Every other such
  field in the API uses `_ulid` (`post_ulid`, `campaign_ulid`, `product_ulid`, `reply_to_ulid`, …).
- **M2** `media_ids` accepted but carries ULIDs — `StorePostRequest.php:86,92` literally validates
  `['string', 'ulid', 'distinct']` under an `_ids` name, while `MediaResource` returns `ulid`.
  **Genuinely ambiguous for clients** because the codebase also has legitimate integer `_ids` fields
  (`topic_ids`, `business_category_id`) whose resources really do expose integer `id`.

#### LOW

- **L1** Boolean prefix wobbles: `is_*` covers 25+ response booleans, but six use the bare adjective
  (`deleted`, `liked`, `promoted`, `revealed`, `limited`, `hidden`). `CommentResource.php:20,25,27`
  **mixes both styles three lines apart in one array** — the clearest instance.
- **L2** `public-feed.ts:11,31,33` re-maps `next_cursor` → `nextCursor`, the only such rename in the
  frontend; the canonical type correctly declares `next_cursor`.
- **L3** The `id` vs `ulid` split is a real two-name-per-concept split, but **deliberate and
  consistently applied** — user-generated/enumerable entities expose `ulid`, stable reference tables
  expose integer `id`, and `types.ts` mirrors the split exactly. Not a defect; flagged only because a
  client must know which key applies per entity, and the rule **isn't written down anywhere**, which
  is what let M1 and M2 creep in.

#### What Was Done Well

- **Perfect JSON response casing across 26 Resource classes** — not one field deviates.
- **Request and response conventions match**, so the frontend needs no transform layer and correctly
  doesn't have one.
- **740 column declarations across 103 migrations, all `snake_case`.**
- **TypeScript is a faithful mirror, correctly split** — `snake_case` props matching the wire,
  `PascalCase` type names, `camelCase` locals. The developers **resisted the common mistake** of
  camelCasing TS props and then needing to translate.
- **Eloquent relations are camelCase throughout**, with resources correctly translating
  `relationLoaded('lastMessage')` into the `'last_message'` JSON key.
- **External-boundary casing is handled correctly** — foreign payloads keep their own casing.

---

### Dimension 23: Migration Safety

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −16) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 8 High, 6 Medium, 4 Low |

**Summary:** A notably disciplined tree in the ways that usually go wrong — **102/102 migrations have a
real `down()`**, **zero `ADD COLUMN NOT NULL` without a DEFAULT**, and **zero column renames or drops
in any `up()`**, so rolling-deploy safety passes completely. The failures are concentrated in `down()`
methods that narrow columns `up()` deliberately widened, and in two data migrations that are
non-resumable by construction.

- Total: **102** | with `down()`: **102 (100%)** | destructive `down()` that hard-fails: **3**
- `ADD COLUMN NOT NULL` without DEFAULT: **0** ✅ | renames/drops in `up()`: **0** ✅
- `->change()` (MySQL `ALGORITHM=COPY`): **4** | `ADD FOREIGN KEY` on existing table: **8**

#### Standards adaptation note

The skill mandates `CREATE INDEX CONCURRENTLY`. **That is Postgres-only and does not apply here.**
Every post-hoc index in this tree is a plain `CREATE INDEX`, which **MySQL 8 executes
`ALGORITHM=INPLACE, LOCK=NONE` — fully online with concurrent DML permitted.** Check (3) is a
non-issue for this stack. The DDL that *does* lock on MySQL is `MODIFY COLUMN` and `ADD FOREIGN KEY`
— see H4-H6, which is where the real risk sits.

#### P1-2 verification — real, correctly located, but the stated failure mode is imprecise

`2026_07_30_110000_widen_encrypted_columns.php:29-39`. The plan says the `down()` "either throws … or
truncates … to 255 bytes." **Under this app's actual configuration the "throws" branch is what
happens**, and on `settings` first, before `webhook_endpoints` is even reached:

1. `settings.value → json`: values are `Crypt` payloads (base64 blobs, not JSON) via the
   `EncryptedJson` cast → MySQL **ERROR 3140 Invalid JSON text**. It aborts; it does not truncate.
2. `webhook_endpoints.secret → varchar(255)`: a plaintext secret ≥32 bytes — which any HMAC signing
   secret or provider API key will be — encrypts to **≥256 chars**. With
   `config/database.php:60 'strict' => true` that is **ERROR 1406 Data too long**, not silent truncation.

**The truncation branch is one config change away** (`strict => false`, or a server-side `sql_mode`
override), so the risk is real but currently latent. **The operational harm is exactly as the plan
describes**: MySQL has no transactional DDL, so a failed rollback leaves the schema partly reverted and
the `migrations` table inconsistent. There is also **a second harm the plan doesn't state**: if
`settings` is empty, the `down()` *succeeds* and leaves a `json` column the live cast can never write
to again — a schema silently incompatible with the code.

**And two more migrations have the identical defect, not mentioned in the plan** (H2, H3).

#### HIGH

- **H1** P1-2 as above — `down()` narrows encrypted columns and wedges rollback.
- **H2 (not in the plan)** `2026_08_07_090000_widen_profiles_kind_for_corporate.php:21-26` — `down()`
  re-narrows `profiles.kind` to `enum('personal','business')`, but `up()` widened it *precisely* so
  `'corporate'` could be stored. Any corporate profile makes it fail (strict) or **silently rewrite
  every corporate profile's kind to `''`**, orphaning the entire
  programmes → cohorts → supplier_enrolments → disbursements tree from its owning identity. Same
  defect class as P1-2, on the most central table in the schema.
- **H3 (not in the plan)** `2026_07_11_120000_add_profile_fields_to_users_table.php:22-28` — `down()`
  re-imposes `NOT NULL` on `users.password`, which `up()` made nullable *because OAuth users have no
  password*. Strict → rollback wedges. Non-strict → **every OAuth user's password silently becomes
  `''`**, a security-relevant state, not just data loss. Line 25 also drops `banned_at`/`ban_reason`,
  so rolling back **unbans every banned user**.
- **H4** `2026_07_13_100000:24` — `MODIFY ad_events.kind` forces `ALGORITHM=COPY` on the
  **fastest-growing table in the schema** (one row per ad impression). Full rebuild under `LOCK=SHARED`:
  reads continue, **all writes block for the duration** — minutes at multi-million rows.
- **H5** Same `COPY` rebuild on `profiles`, which is read on essentially every request.
- **H6** **8 `ADD FOREIGN KEY` on existing tables**, each degrading to a full rebuild because Laravel
  doesn't disable `foreign_key_checks` — including two on `ad_events` and one on `posts`.
- **H7** `2026_07_19_120000_create_profile_members_table.php:28-40` — data migration mixed with DDL,
  `->get()` hydrating every business profile into memory, **one INSERT per row**, and
  **non-resumable**: MySQL commits the `CREATE TABLE` immediately, so a mid-loop failure leaves the
  table existing with the migration unrecorded, and the next `migrate --force` dies with
  *"Base table already exists"*. **The deploy is then stuck requiring manual DBA intervention.**
- **H8** `2026_08_04_090000:24-33` — full-table `UPDATE` inside a schema migration, unchunked, same
  non-resumability. The file's own docblock correctly identifies the blast radius if skipped:
  `shop:reconcile-orders` would **email a receipt to every historical customer**.

#### MEDIUM

- **M1** `2026_07_13_100000:28-33` — `down()` reverses only one of three `up()` actions. **Accidentally
  the safe choice** (reverting would destroy `link_click` rows), but undocumented, so a future
  maintainer may "fix" it into a data-loss bug.
- **M2** `conversation_participants.last_read_message_id` is a foreign key in all but name — no
  constraint, so hard deletes leave dangling pointers and unread counts silently mis-count.
- **M3** `xp_ledger.action_key` is an unconstrained string reference. Arguably correct for an
  append-only ledger (you *want* the historical key preserved) — but undocumented.
- **M4** **Zero `CHECK` constraints anywhere**; ~30 domain columns validated only in PHP. Highest-value
  gap: `coupons.value` is documented as "percent: 0-100" but is an `unsignedBigInteger` with nothing
  stopping `value = 5000` on a percent coupon — **a 5000% discount**.
- **M5** `daily_action_completions` unique key is `['profile_id','completed_on']`, not
  `['daily_action_id','profile_id','completed_on']` — so **one completion per member per day across
  all actions**. If the product ever ships two daily actions on one day, the second insert 500s.
- **M6** `post_topic` has no primary key — functions today (InnoDB promotes the unique index) but
  blocks Group Replication and some CDC/online-schema-change tooling.

#### LOW

Six duplicate timestamp groups (ordering is deterministic and currently correct — all pairs traced,
none cross-dependent, but latent); two ULID column idioms; `push_subscriptions` resolves its table
name from package config at migrate time — **the one genuine fresh-DB-vs-existing-DB divergence**;
`onUpdate` never specified (correct here, all parent keys immutable).

#### What Was Done Well

- **100% `down()` coverage** — no empty stubs, no missing methods, across 102 files.
- **Zero `ADD COLUMN NOT NULL` without a DEFAULT** — the single most common production-migration
  failure mode, entirely absent.
- **Zero renames and zero drops in any `up()`** — no migration can break an old app instance still
  serving traffic mid-deploy.
- **Correct multi-table `down()` ordering** — children dropped first throughout, so no FK-ordering
  rollback failures.
- **`dropConstrainedForeignId()` used consistently** rather than a bare `dropColumn`, which would fail
  on MySQL with the constraint attached.
- **Explicit `onDelete` on every single FK**, with deliberate `nullOnDelete` where history must survive
  — and a comment on `activity_logs.user_id` explaining that the account-deletion event must remain in
  the trail. Exactly right for POPIA.
- **`2026_08_04_090000:17-19` deliberately omits `->after()` with a docblock explaining the INSTANT-DDL
  rationale** — real, correct, MySQL-8-specific migration engineering, rare to see written down.
- **Composite indexes consistently ordered to match query shape** — someone thought about the
  leftmost-prefix rule.
- **Uniqueness enforced at the database layer** — 30+ unique constraints on pivots, so races can't
  create duplicates.
- **Named indexes where Laravel's auto-generated name would exceed MySQL's 64-char limit** — a bug that
  only surfaces in production MySQL, pre-empted.
- **The deploy script already knows about the P1-2 risk** — it takes a DB backup before
  `migrate --force` and names the encrypted-column migration as why `migrate:rollback` is not a backup.

#### Key recommendation

**Add a CI job that runs `migrate` then `migrate:rollback` against MySQL 8, not SQLite.** `phpunit.xml`
uses SQLite, which will not reproduce ERROR 3140, 1406 or 1265 — **all three HIGH `down()` bugs are
invisible to the current test suite.** One service container catches the entire class.

---

### Dimension 21: Performance Patterns

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −17.5) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 6 High, 13 Medium, 8 Low |

**Summary:** The `ViewerReactions`/`ViewerSatelliteState` bulk-hydration pattern is **exemplary and
enforced by a query-count regression test** — but that test scopes itself to *satellite* tables only,
so the profile-relationship N+1 sitting directly beside it is invisible to the guard. The messaging
inbox has a worse, unguarded loop that is **polled every 20 seconds**. On the frontend, 100% of the
authenticated surface is `"use client"`, making every route a three-hop waterfall.

- **N+1 sites: 9** | **Missing indexes: 11** | **P1-3: NOT FIXED — verified present, unchanged**

#### P1-3 verification — NOT FIXED

The plan's prescribed fix was **not applied**. `ProfileResource.php:20` still calls
`relationshipStateFor($viewer)` per rendered profile; `Profile.php:402` still routes to
`SafetyService::viewerBlocked()`, which at `SafetyService.php:96-99` runs an **uncached**
`Block::where(...)->exists()` — **bypassing the memoised `blockedProfileIds()` cache sitting 12 lines
above it**. `Profile.php:406-409` adds a second uncached `Follow::...->value('state')`. `app/Support/`
contains only `ViewerReactions.php` and `ViewerSatelliteState.php` — **no relationship bulk-hydrate
helper was added**, and there is no `Model::preventLazyLoading` anywhere. Exactly one line of the fix
landed: `ProfileResource.php:25` does use the cached `isBlockedBetween()`.

#### HIGH

- **H1: 2 extra queries per rendered profile on every feed page**, not deduped — the same author
  appearing 5× costs 10 queries. 20 posts × 2 = **~40 extra queries per feed page**, matching the
  plan's estimate, plus 2 more per repost. Affects all 7 feed variants, search, and both timelines.
- **H2: Worse in the comment thread** — 20 top-level comments each with up to 2 preloaded replies =
  up to 60 `ProfileResource` renders → **~120 extra queries on one `GET /posts/{ulid}/comments`.**
  Eager loading of `profile` is correct; the cost is entirely H1's per-profile viewer state.
- **H3: A COUNT query per conversation, in a loop, polled every 20 seconds.**
  `ConversationController.php:139-143` runs one `COUNT(*)` per conversation, and `unreadCount` is
  **unbounded** — every conversation the profile ever joined. `MessagesProvider` polls
  `/me/unread-messages-count` on a 20s interval whenever Reverb is unconfigured — **which, per
  Dimension 13 H4, is exactly the shipped production state.** A user in 50 conversations = 50 COUNTs
  every 20s per open tab. Fixable with one grouped `JOIN`.
- **H4: `posts.geohash` has no index** — `profiles.geohash` does, `posts` doesn't. The nearby feed does
  `orWhere('geohash','like',$prefix.'%')` across ~9 prefixes then a haversine `whereRaw` → **full scan
  of the largest table plus per-row trig**. The prefix `LIKE` is index-usable, so this is a one-line fix.
- **H5: `notifications` — unindexable JSON filter + filesort, polled.** The hot query filters
  `data->target_profile_ulid` where `data` is declared `text`, so MySQL runs
  `json_unquote(json_extract(...))` on every row, then `latest()` forces a filesort on an unindexed
  `created_at`. Also polled every 20s. And the table has **no retention prune** — it grows unbounded.
- **H6: Profile directory + search ordering unindexed.** `DirectoryService` filters
  `kind`+`country_code`+`city` and orders by `is_verified, followers_count` — **filesort over every
  business profile on every directory page**. Search uses `whereRaw('LOWER(name) LIKE ?')`, where the
  function-on-column defeats any index even for the anchored case. **Combined with the missing
  throttle (Dimension 3 H2), this is the cheapest DoS surface in the app.**

#### MEDIUM (13)

Highlights: `AnalyticsService::overview()` materialises every post id into an `IN (...)` list;
`AnalyticsService::posts()` aggregates the whole `post_stats_daily` table with no profile filter;
N+1 on the topics list — **notably `TopicController::tree()` already solves this correctly** with one
pluck+flip, the Resource just doesn't reuse it; counting in PHP via `->get()->count()` instead of SQL;
queries inside `foreach` in checkout bump pricing and mentions; missing composite on
`follows(follower_profile_id, state)` used on **every feed request**; missing indexes on
`posts.is_question` (though `is_win` got one for the identical query shape) and `country_code`/`city`;
uncached directory/search/rank paths.

- **M10: The N+1 guard test has a blind spot** — `PostTypeRenderingTest.php:51-64` scopes
  `$satelliteTables` to polls/quizzes/events/jobs. **Adding `follows`, `blocks` and `profiles` to that
  array would have caught H1 the day it was written.**
- **M11: The whole authenticated app is client-rendered** — `(app)/layout.tsx:1` is `"use client"`,
  and 206 of 340 source files carry it. The critical path is HTML → download+parse JS → hydrate →
  `fetch /me` → *then* each card's own fetch: **three sequential round trips before any content.**
  `pusher-js` + `laravel-echo` ship in the shared bundle on **every** route.
- **M12** SEO pages fetch server-side in `generateMetadata` (blocking the response), then hand off to a
  client component that **refetches the same record**.
- **M13** The home screen composes ~10 self-fetching cards with **no client cache or dedupe layer**
  (no SWR/react-query), so every navigation refetches everything.

#### LOW (8)

Unguarded `whenLoaded` accesses in three Resources (currently safe by accident of caller behaviour);
a per-request `profile_members` query for member-shared profiles; one UPDATE per row in a reorder loop;
3 raw `<img>` tags bypassing the image optimiser; `recharts` statically imported in four components.

#### What Was Done Well

- **`ViewerReactions` and `ViewerSatelliteState` are exemplary** — grouped by morph class, one
  `whereIn` per type, transient state set on models. **Exactly the pattern H1/H2 need**, already
  written and working.
- **`PostService::EAGER` is a single shared constant** tapped consistently by all 7 feed variants —
  no eager-load drift between them.
- **`SafetyService` is a per-request memoised singleton** with correct flush-on-mutation. The design is
  right; only `viewerBlocked()` escapes it.
- **The message timeline itself is clean** — both `ConversationController::index` and
  `MessageController::index` eager-load correctly.
- **`PublicSitemapController` selects explicit columns** rather than `SELECT *`, and caches for an hour.
- **Cursor pagination at 30 call sites** rather than OFFSET.
- **`TopicController::tree()` solves the viewer-state problem the right way** — one pluck, flip to a
  hash, annotate in PHP.
- **A query-count regression test exists at all** — it just needs its table list widened.

#### Key recommendation

Fix H1+H2 with one `ViewerRelationships` helper mirroring the existing `ViewerReactions`, then **widen
`PostTypeRenderingTest`'s `$satelliteTables` to include `follows`, `blocks`, `profiles`** — that single
line makes the fix permanent. Then enable `Model::preventLazyLoading(! app()->isProduction())`; note
dev/CI run SQLite where lazy loads are cheap and silent, so this is the **only** mechanism that will
surface the LOW findings before they reach MySQL.

**Instrumentation caveat, stated honestly:** there are no measured numbers in this repo. Every figure
above is reasoned from row counts and page sizes, not profiled.

---

### Dimension 22: Concurrency Safety

| Property | Value |
|----------|-------|
| **Score** | **3/10** (raw deductions −20) |
| **Status** | FAIL |
| **Issues Found** | 2 Critical, 8 High, 4 Medium, 0 Low |

**Summary:** The single most useful framing in this audit: **the correct patterns exist in this
codebase and were applied per-incident rather than as a policy.** The same author who wrote
`->where('votes_count','>',0)->decrement(...)` in `PollVoteService.php:54` wrote
`if ($x->likes_count > 0) { $x->decrement(...) }` in `ReactionService.php:195` — a stale in-memory
read guarding an atomic write. `lockForUpdate()` appears **3 times in 511 files**; `Cache::lock` once;
`ShouldBeUnique` **zero times**.

#### CRITICAL

**C1: The XP economy is farmable — idempotency and daily caps are both unenforced.**
`GamificationService.php:67-76` performs both guards **outside** the transaction that starts at `:77`,
and `xp_ledger` has **no unique index** on `(profile_id, action_key, subject_type, subject_id)`. The
class docblock states the invariant — *"an award is only ever written once per subject"* — and
**nothing enforces it**. Two concurrent `award()` calls both see "not yet awarded" and both insert:
**2N XP for one lesson, two ledger rows**. Same path for goals, daily actions, quizzes, polls,
followers, likes and upvotes. Corrupts `profiles.xp_total`, ranks, badges, and both leaderboards.
Notably `DailyController.php:54` **correctly** uses `insertOrIgnore` for the completion row — and the
award sitting beside it is unprotected.

**C2: Coupon `max_redemptions` can be exceeded — real money.** `Coupon.php:92` reads a possibly-stale
`redeemed_count`; `CheckoutController.php:104-111` increments with no lock and no re-check. With
`max_redemptions = 100` and `redeemed_count = 99`, ten concurrent buyers all pass `99 < 100` and all
increment → **109 redemptions, ten discounted orders on a 100-redemption budget**. The
`unique(coupon_id, buyer_profile_id)` index bounds it to distinct buyers — **which is exactly the
realistic flash-sale case.**

#### HIGH

- **H1: Queued notifications dispatched inside open transactions.** `config/queue.php` sets
  `'after_commit' => false` on **all four** connections, and every `ActivityNotification` subclass is
  `ShouldQueue`. A worker can pick the job up in <1ms and `SerializesModels` runs `findOrFail()`
  against a row **not yet committed** → `ModelNotFoundException`; and if the transaction rolls back,
  the notification is queued for a post that will never exist. **`RecomputePostScore` is correctly
  dispatched with `->afterCommit()` at all three sites — proving the author knows the hazard** — but
  the notifications on the same call path are not. **One-line fix: `'after_commit' => true`.**
- **H2: `messages_count` lost update** — `MessagingService.php:206-209` computes `messages_count + 1`
  **in PHP** from a stale instance. Two concurrent group messages both write `41`. **This is the only
  counter in the codebase computed in PHP; every other one uses `increment()`.**
- **H3: Capacity overrun at three sites** (masterclasses, supplier enrolments, cohorts) — unlocked
  `COUNT(*) >= capacity` then insert. Ten concurrent enrolments on 49/50 → **59 in a 50-seat cohort.**
  `SupplierEnrolmentController` has **no transaction at all**, and `masterclass_participants` appears
  to lack a `unique(masterclass_id, profile_id)`, so a double-tap permanently consumes two seats.
- **H4: Stale-attribute guards on atomic decrements — 7 sites.** Read an in-memory attribute, branch,
  then issue an unguarded `col = col - 1`. Two concurrent unlikes on `likes_count = 1` both pass the
  stale `1 > 0` guard → **`likes_count = -1`**, which breaks `ForYouScorer` and renders as "-1 likes".
  **The correct pattern is already in the repo** at `PollVoteService.php:54`.
- **H5: Concurrent unfollow double-decrements; concurrent follow 500s.** The unfollow reads the row
  outside the transaction and ignores `delete()`'s return value, so the second request decrements again
  on a stale `$wasAccepted` → **`followers_count` drops by 2 for one unfollow**, compounding with H4.
  The follow path's existence check is outside the transaction against a unique index → **500 where the
  method contract says "returns the follow (existing or new)"**.
- **H6: Scheduled posts can publish twice.** `PublishDuePosts` never marks a post claimed, so if the
  queue lags >60s — **entirely plausible, since `ProcessVideoUpload` has a 600s timeout on the same two
  workers** — minutes N and N+1 both enqueue the same post. Both workers pass the advisory
  `isPublished()` check → `posts_count` +2, notifications sent twice, XP awarded twice (and C1 has no
  unique index to stop it).
- **H7: Campaign budget overspend.** Status read at `:38` is stale relative to the atomic spend at
  `:64`, and `settle()` runs **after**. Twenty concurrent impressions on 9900/10000 → **11900 spent**,
  billing the advertiser past exhaustion.
- **H8: Daily brief — duplicate AI spend + unique-violation 500.** The scheduler's `briefs:generate`
  iterates every profile while a member opens the app; both miss the SELECT, **both spend 5-15s in two
  paid AI round-trips**, then the loser hits `unique(profile_id, brief_date)` → **500 on the Home screen**.

#### MEDIUM

- **M1: Deadlock from inconsistent `profiles` lock ordering.** `SafetyService::block()` acquires
  actor→target; a mutual block (A blocks B while B blocks A — plausible in a social app) is a classic
  AB/BA deadlock → 500, and the block is **silently not applied for one party**. Compounding: **every
  `DB::transaction` in this codebase uses the default `attempts: 1`**, so Laravel's automatic deadlock
  retry never engages.
- **M2: Cache stampede on six expensive computations.** The leaderboard is worst — a **global** key, so
  at the 5-minute boundary every concurrent request across all users runs the same full-table
  aggregate. `PublicSitemapController` is **unauthenticated**, so its stampede is externally
  triggerable. **The primitive is already in the repo** (`GeocodingService.php:51` uses `Cache::lock`).
- **M3: Unique-column generation races → 500s** — `Handles.php:56` (`while (exists)` against a unique
  index) means two users named "Thabo Nkosi" registering simultaneously produce a **registration 500**;
  higher collision rate on the OAuth nickname path. Same shape in `StoreController` (both `profile_id`
  *and* `slug` unique) and `VerificationController`.
- **M4: Two lost-update patterns** — `PostSeenController` read-modify-writes a cache *array*, so
  overlapping batches **erase entries from the dedupe set** and inflate `views_count` (a Redis `SADD`
  is both the check and the write atomically); and `syncRank()` can send `RankUnlocked` **twice** and
  run the badge detach/attach concurrently.

#### What Was Done Well

- **`Order::markPaid()` is the model implementation** — re-reads under `lockForUpdate()` *inside* the
  transaction, carries the caller's dirty attributes forward, grants via `firstOrCreate` on a unique
  index, and syncs the in-memory instance back, with a docblock naming the exact PayFast retry race.
- **`PollVoteService` and `EventRsvpService`** scope the whole read-modify-write under
  `lockForUpdate()` and carry the `> 0` guard **in SQL** — exactly the fix H4 needs applied elsewhere.
- **`insertOrIgnore` + `DB::raw('col + n')`** in three services, with a comment explaining the
  SQLite/MySQL portability motive.
- **`REDIS_QUEUE_RETRY_AFTER` raised 90s → 660s with a comment naming the exact bug it fixed** — a real
  concurrency post-mortem encoded in config.
- **`withoutOverlapping()` on every scheduled entry**, with a documented decision to defer
  `onOneServer()` until the scheduler scales horizontally.
- **`->afterCommit()` correctly applied to `RecomputePostScore` at all three dispatch sites** — the
  awareness exists; it just needs to be made global.

#### Structural recommendation

**Adopt "the database is the arbiter."** Almost every defect here is a `SELECT … if (ok) INSERT/UPDATE`
where the check and the act are separated. The three correct call sites in this repo all work because
**the write itself is conditional**. Make conditional-write the house style, and add unique indexes
wherever a uniqueness invariant is *stated in a docblock* — `xp_ledger`, `masterclass_participants`,
cohort enrolments, `business_verifications` open-status. Then set `attempts: 3` on transactions
touching shared counters so deadlocks retry transparently instead of surfacing as 500s.

---

### Dimension 27: Async Reliability

| Property | Value |
|----------|-------|
| **Score** | **3/10** (raw deductions −22.25) |
| **Status** | FAIL |
| **Standards Source** | `messaging.md` RabbitMQ/DLQ mandate mapped to Laravel `failed_jobs` + retries |
| **Issues Found** | 3 Critical, 6 High, 6 Medium, 5 Low |

**Summary:** Only 7 first-party jobs exist, but the real queue population is far larger — **10
`ShouldBroadcast` events, 13 `ActivityNotification` subclasses and 2 queued mailables** all become
framework jobs on the same queue, and **none declares retry settings**. 5 of 7 jobs inherit everything
from `supervisord.conf`, so retry policy lives in an infra file rather than in code, and **three
environments have three different semantics**. Zero occurrences of `failed()`, `Queue::failing`,
`$maxExceptions`, `retryUntil`, `$deleteWhenMissingModels`, `onQueue`, `ShouldBeUnique`, or
`queue:prune-failed` anywhere in the repo.

#### CRITICAL

**C1: A poison scheduled post generates an unbounded failed-job loop, forever, silently.**
`PublishDuePosts` re-dispatches every due post **every minute**, and `ensureReadyForPublish()` throws
if any attached media is still `processing` — a state that (per H4) is permanent when a transcode dies.
The job doesn't catch it, doesn't change status, and has no `failed()`. So one poison post writes
**~4,320 rows/day into `failed_jobs`** indefinitely. **Laravel's `$tries` isolation is completely
bypassed because the *scheduler* is the retry loop, not the queue.** The author never learns their post
will never publish.

**C2: CRM purchase events are permanently lost after 3 attempts — and the reconciler only covers the
other half.** `fulfil()` does two things after payment commits: fire the `purchase.completed` webhook
and send receipts. **`ReconcileOrders` was purpose-built as the safety net and replays only receipts**
(`whereNull('receipts_sent_at')`). There is **no stamp, no table and no reconciliation for the webhook
half.** A rotated CRM API key (401 → `->throw()`) exhausts 3 tries in ~370s and the purchase never
reaches the CRM, with **no record it was ever attempted.** Same for `contact.created` on signup —
a lost lead with no trace.

**C3: Realtime events broadcast during a Reverb restart are lost, with no client-side recovery.**
Two compounding halves. *Server:* broadcasts inherit `--backoff=3`, so the total retry window is
**≈9 seconds** — every deploy restarts Reverb and takes far longer, so every in-flight `MessageSent`,
`ReadReceipt`, `CommentAdded` and notification-broadcast fails all 3 attempts into the unmonitored
table. *Client:* `echo.ts:141` reads `if (!enabled || isRealtimeConfigured()) return;` — **polling is
disabled precisely when Reverb IS configured, i.e. in production** — and there is **no
`pusher:connection` state listener, no reconnect handler, no `visibilitychange` refetch** anywhere.
On laptop sleep, WiFi change, deploy or Cloudflare idle timeout, Echo silently reconnects **with a
permanent hole where the missed events were.** A user with an open chat tab across a deploy sees a
conversation silently missing messages.

#### HIGH

- **H1: `failed_jobs` is a write-only black hole** — nothing monitors, alerts, retries or prunes it.
  **Ironically the repo *has* an alerting pipeline** (`AlertWebhookController` → `FileIssueForAlert` →
  GitHub issue) that is never pointed at job failures — and **that pipeline is itself a queued job, so
  an alert about a broken queue cannot be filed by the broken queue.**
- **H2: The effective retry window for 5 of 7 jobs — and all broadcasts, notifications and mail — is
  9 seconds.** Any dependency outage longer than that is a permanent failure. `ProcessVideoUpload` is
  worst: a transcode OOM-killed at 400s is retried 3 seconds later and OOMs again, three times.
- **H3: A single `default` queue.** No `--queue` argument, no `onQueue()` anywhere. **Two concurrent
  video transcodes consume both workers for up to 10 minutes**, during which realtime chat is dead,
  notifications don't arrive, receipts aren't sent and CRM webhooks don't fire — with zero backpressure
  signal. Classic head-of-line blocking.
- **H4: No `failed()` anywhere**, so every hard failure leaves a permanently stuck state. Most striking:
  **`Media::STATUS_FAILED` is declared and never assigned anywhere in the codebase, while the frontend
  already implements the `failed` state** — it is unreachable from the server. The client gives up
  after 5 minutes and *locally fabricates* `status: "failed"`, which is discarded on reload. The row
  then blocks the post from ever publishing — **feeding C1.**
- **H5: A killed scheduler can hold a `withoutOverlapping()` lock for 24 hours**, and because
  `CACHE_STORE=redis` with `appendonly yes` **the orphaned lock survives the restart** — so
  `posts:publish-due` can stop publishing for a full day after a deploy with no error and no alert.
- **H6: A failing scheduled command is not noticed by anything.** The sharpest instance:
  `ReconcileOrders.php:45` returns `self::FAILURE` when orders are stuck, with the comment *"so a cron
  wrapper can alert."* **There is no cron wrapper.** The exit code is discarded and the command's
  entire manual-review design is inert.

#### MEDIUM

- **M1** No `$deleteWhenMissingModels`, so a hard-deleted `Media`/`Report`/`WebhookEndpoint` **bypasses
  retries entirely** and goes straight to `failed_jobs`. An admin deleting a webhook endpoint fails
  every in-flight delivery for it.
- **M2** `ReactionService.php:207-208` — `RecomputePostScore` gets `->afterCommit()`, `ReactionUpdated`
  **on the very next line does not**, so the broadcast can fire pre-increment counters before commit,
  leaving the client permanently one behind with no reconciliation event. **A single missed line, not
  a missing concept.**
- **M3** Webhook payloads carry **no idempotency key**, so a timeout *after* the receiver processed the
  request creates duplicates. Brevo mode is safe via `updateEnabled`; **generic mode is not.**
- **M4** `->throw()` retries non-retryable 4xx — a rotated key (401) burns 370s of guaranteed-futile
  work per event per endpoint, which with a signup burst can saturate both workers (feeding H3).
- **M5** All three notification channels run in one job with no per-channel isolation, so **Reverb being
  down means webpush never runs** — and the retry re-executes the `database` channel.
- **M6** No queue depth, latency or worker-liveness signal; a worker wedged on a hung ffmpeg looks healthy.

#### LOW

`--max-time=3600` can restart both workers in the same window; scheduled tasks run serially with no
`runInBackground()` (`briefs:generate` iterates every profile with an AI call, unchunked);
`AiModerationAssist` inherits a 600s timeout for a 15s call; `job_batches` exists and is never used;
dev/prod retry divergence across three environments.

#### What Was Done Well

- **The `retry_after` > `--timeout` chain is correct and, unusually, documented in-place** — the single
  most commonly-botched setting in Laravel queue deployments, and it is right here.
- **`DeliverWebhook` and `FileIssueForAlert` are the model** — explicit `$tries = 3` with a genuinely
  sensible `$backoff = [10, 60, 300]`. Exactly what the other five should copy.
- **Every job re-reads its subject with `->fresh()` and guards on current state** before acting, which
  makes redelivery after a `retry_after` expiry safe.
- **`ReconcileOrders` is a genuinely well-designed reconciler** — idempotent replay of the
  auto-repairable case, explicit refusal to guess on the ambiguous case, and a documented rationale for
  reporting rather than resolving. It only needs someone to consume its exit code.
- `->afterCommit()` at three call sites shows the transaction-boundary hazard was understood.

#### Top recommendation

**`Queue::failing()` → Sentry in `AppServiceProvider::boot()` — five lines.** It makes every other
finding in this dimension visible instead of theoretical. Pair with `queue:prune-failed` on a schedule.

---

### Dimension 30: Domain Modeling

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −13.5) |
| **Status** | WARN |
| **Standards Source** | ToEntity/FromEntity + private-fields mandate **N/A** — a Go/DDD idiom that conflicts with Laravel's Active Record. Judged on coherence within Laravel's conventions. |
| **Issues Found** | 0 Critical, 3 High, 8 Medium, 6 Low |

**Summary:** Judged as Laravel, this is a **coherent** model — hydration and identity in the model,
orchestration in services, the wire contract in Resources, and real constraints in the DB. **The
Resource boundary is airtight: across 93 controllers and 26 Resources, not a single direct model
serialisation was found.** The gaps are invariants that live in the wrong layer — most consequentially
a state machine enforced in the UI rather than the aggregate.

- 80 models, 65 services, 93 controllers (mean ~86 lines), 26 Resources, 17 Form Requests
- **Enums: zero.** All statuses are `const` strings. 20 migrations use DB `enum()` as a backstop, but
  newer tables (`orders.status`, `supplier_enrolments.status`, `programmes.status`) use plain `string`
  — **so those have no enforcement at any layer.**
- Anemia: **~36 rich / ~43 thin** — a defensible aggregate-vs-leaf split, not accidental anemia.

#### HIGH

- **H1: Mixed-currency order totals.** `resolveBumps()` filters by visibility and bump-configuration
  but **never by currency**; `CheckoutPricing` sums `unit_cents` with no currency check; the order
  stamps `currency` from the **primary product only**, and product currency is validated as
  `['sometimes','string','size:3']` — **any 3 characters, no allowlist**. A ZAR product with a USD bump
  persists `total_cents = 100000, currency = 'ZAR'`, and `markPaid()` splits platform/vendor fees off
  that fictional total.
- **H2: Coupon redemption is consumed at order *creation*, not at payment.** Three reachable bad states:
  a coupon can hit `max_redemptions` with **zero paid orders** (100 abandoned carts kill the
  promotion); the unique on `(coupon_id, buyer_profile_id)` means **a buyer who abandons can never use
  that coupon again**; and the check-then-act races past the cap. (Converges with Dimension 22 C2 from
  a modelling angle.)
- **H3: The ESD enrolment state machine is completely unguarded on the corporate API.**
  `Corporate/EnrolmentController.php:56-70` validates only the *action name*, never the *current
  status*, and every model method is a bare `$this->update()` with no precondition — **while the
  member-facing sibling controller guards correctly and Filament gates with `->visible()`.** So the
  invariant is understood everywhere except the one path that enforces it nowhere. A **withdrawn**
  supplier can be POSTed `{"action":"complete"}` → becomes `completed`, which is in `OPEN_STATUSES`,
  so it **re-occupies a cohort seat and is reported to a B-BBEE sponsor as having finished the
  programme.**

#### MEDIUM

- **M1** ~30% of controllers do direct writes (a *good* ratio — most writes are delegated), but
  `CommentController::markHelpful()` performs **four coupled mutations with no transaction**, and the
  `if (! isHelpful())` guard makes a retry a no-op — so a mid-way failure leaves the state permanently
  inconsistent.
- **M2** Challenge date ordering is enforced on create and **dropped on update**, so a challenge can be
  PATCHed into `ends_at < starts_at` — simultaneously *upcoming* and *ended*.
- **M3** Campaign spend increments unconditionally then settles afterwards, so the advertiser is billed
  past a hard cap. (Converges with Dimension 22 H7.)
- **M4** Disbursements are **unbounded by programme budget and currency-blind** — sums ignore currency
  while the CSV export labels the columns "(ZAR)" for a **B-BBEE verification agency**. Compliance
  reporting, so a wrong number has legal weight.
- **M5** Rank resolution is duplicated with **divergent tie-breaks** — the service orders by
  `min_xp, position`, the controller omits `position` and ignores the persisted `rank_id`, so badge and
  API response can disagree.
- **M6** `messages_count` read-modify-write. (Third confirmation.)
- **M7** `order_items.product_id` is nullable and `markPaid()` silently `continue`s past a null — so if
  a product is force-deleted between checkout and the ITN, **the buyer is charged, the vendor credited,
  and no entitlement is created.** The comment explains what the code does, not that money changed
  hands for nothing.
- **M8** `users.settings` is an unvalidated free-form JSON bag that round-trips through the API.

#### LOW

No backed enums anywhere; no value objects (money is consistently `int` cents with `vat_rate_bp` in
basis points and **no floats in any money path** — that part is right); `activeProfile()` copy-pasted
into 39 controllers; `ProgrammeReport` reimplements rollups that exist as model methods *and which the
same class calls elsewhere*; only 2 Policies for 80 models; `WebhookEndpoint`/`Setting` hold live
credentials with no `$hidden` (encrypted at rest and Filament-only, so not currently reachable).

#### What Was Done Well

- **The Resource boundary is airtight** — every `response()->json()`, `broadcastWith()` and `present()`
  helper enumerates fields explicitly. `$appends` is used nowhere; `$hidden` appears once, correctly.
- **`ProfileResource` is exemplary privacy-aware serialisation** — and the detail that shows real care:
  it deliberately returns `'none'` rather than `'blocked'` when the *subject* blocked the *viewer*, so
  **the block is never revealed to the blocked party.**
- **`Order::markPaid()` is textbook** and, with `PayFastWebhookController`'s documented 503-vs-200
  contract, is the strongest code in the repo.
- **`StorePostRequest` builds its rule set dynamically from `PostTypeRegistry`** — twelve post types,
  one Form Request, no duplication, with `prohibited` for fields a type doesn't allow.
- **Checkout idempotency without an idempotency key**, with an inline comment about `where('coupon_id',
  null)` compiling to `= NULL` and needing `whereNull` — exactly the kind of note that prevents a
  future regression.
- **`$fillable` on all 80 models** — no `$guarded = []`, and the privilege flags are outside it.
- **The comments are genuinely load-bearing** — `GamificationService`'s design-notes block explains why
  reversals aren't clawed back; `AdTrackingService` explains why tracking is inline rather than queued.

#### Top recommendation

**Add a `TRANSITIONS` allowlist to `SupplierEnrolment` and `BusinessVerification`, enforced in the
model methods** — not in Filament `->visible()` or per-controller `abort_unless`. This is the single
change that best fits the Bee "always-valid aggregate" spirit while staying idiomatic Laravel: the
aggregate refuses illegal transitions no matter which of the three callers invokes it.

---

## Batch 4 Results

### Dimension 41: Data Encryption at Rest

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −11) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 6 High, 3 Medium, 2 Low |

**Summary:** Password handling is **textbook** (bcrypt cost 12, `hashed` cast, `$hidden`, nullable-password
guard for social accounts), and the **single biggest control here was designed in rather than bolted on**:
no card, bank, SA ID-number, passport or date-of-birth column exists anywhere, and PayFast's hosted
checkout keeps the platform entirely out of PCI scope. But field-level encryption is applied to exactly
**3 columns — all credentials, zero PII** — and one of those three is **defeated by the cache tier**.

- Password hashing: **bcrypt, cost 12** ✅ | field encryption: **3 columns** | backup encryption: **No**
- Verification documents (SA ID/CIPC/B-BBEE): **plaintext on disk**, admin-gated | TLS to MySQL/Redis: **No**

#### HIGH

- **H1: Backups are entirely unencrypted and contain the full PII corpus.** `backup-vps.sh:72,90`
  produce plaintext `gzip` SQL and plaintext `tar.gz`. The media tar sweeps in
  **`storage/app/private/verifications/` — every uploaded SA ID document and CIPC certificate as raw
  PDFs/JPEGs.** The script's own header instructs the operator to rsync/rclone these off-box, **so
  unencrypted ID documents are explicitly designed to leave the trust boundary.** Under POPIA s22 a
  leak is a mandatory notifiable breach to the Information Regulator *and* every data subject.
- **H2: Special Personal Information (health) in plaintext.** `wellness_checkins.mood` + `.note` are
  self-reported mental-health data — **POPIA s26 classes health data as special personal information**
  with the Act's strictest safeguard duty. The migration comment says "private, never gamified, never
  ranked" — a good *application-layer* posture with **no storage-layer protection at all**. Never
  queried by value, so encryption costs nothing functionally.
- **H3: Verification documents stored unencrypted on disk.** **Authorisation is genuinely correct** —
  admin middleware, per-access audit logging, a MIME allow-list excluding SVG and archives, and nginx
  aliasing only the `public/` subtree so the private tree is unreachable from the web. **The gap is
  at-rest confidentiality, not authorisation.**
- **H4: Encrypted secrets are cached back to Redis in plaintext — defeating `EncryptedJson`.**
  `Setting::get()` calls `Cache::rememberForever` on `$setting->value`, which has **already passed
  through the decrypting cast**. So the decrypted PayFast passphrase, AI keys and SMTP password are
  written to Redis — which runs `--appendonly yes`, **persisting those cleartext secrets to the AOF
  file forever, with no TTL.** The cast's own docblock names "a leaked backup, a replica" as its threat
  model; **the cache tier sitting behind it bypasses exactly that.**
- **H5: Precise geolocation at ~1 cm resolution, unencrypted.** `decimal(10,7)` lat/lng plus a
  9-character geohash (≈4.8 m). **For entrepreneurs whose registered business address is their home,
  this is home-address-grade data.** The `share_location` boolean is a display toggle — the coordinates
  persist regardless. POPIA's minimality principle doesn't support 7 decimal places for "businesses
  near me".
- **H6: SARS VAT number in plaintext** — a regulated tax identifier, never queried by value, and
  (unlike a CIPC number) not public-register data.

#### MEDIUM

- **M1: No key-rotation procedure, and rotation silently corrupts 3 columns.** The plumbing is right —
  `APP_PREVIOUS_KEYS` is wired, which most Laravel apps never touch. The operational half is missing,
  and there is a **silent-failure hazard**: both casts swallow `DecryptException` and return the raw
  ciphertext *as if it were plaintext*. That legacy-tolerance is deliberate and correct for the
  one-time plaintext→ciphertext migration, but after a rotation without `APP_PREVIOUS_KEYS`,
  `Setting::get('payments.passphrase')` returns a base64 blob rather than throwing — **so the PayFast
  ITN signature silently mismatches on every transaction.** `APP_PREVIOUS_KEYS` is absent from
  `.env.prod.example`, so operators have no signal it exists.
- **M2** No TLS to MySQL or Redis, no InnoDB tablespace encryption, unencrypted VPS filesystem —
  combined with H1/H2/H3, **there is effectively no at-rest encryption boundary for PII anywhere in the
  stack.**
- **M3** Private DMs and AI-coach transcripts unencrypted; users disclose business-financial distress
  to the coach.

#### LOW

- **L1: MD5 in the PayFast signature is NOT a defect** — it is mandated by PayFast's ITN specification
  and the codebase cannot choose otherwise. **The team clearly knows**: `AppServiceProvider.php:128`
  documents that the signature is forgeable and that the out-of-band postback is the real control.
  Correct handling of a bad upstream spec. **No action.**
- **L2** `consents`/`activity_logs` retention unbounded (corroborates Dimension 15 H3).

#### What Was Done Well

- **Password handling is textbook**, including a subtle bug avoided: nullable password for social-only
  accounts, with both login controllers guarding `! $user->password` before `Hash::check`.
- **No card, bank, ID-number, passport or DOB column exists anywhere.** Deliberately minimal schema —
  **the single biggest control in this dimension, and it was designed in rather than bolted on.**
- **Credential encryption with a thoughtful zero-downtime migration path** — the casts tolerate legacy
  plaintext and upgrade on write, and the widening migration correctly changes `json`→`text` because
  ciphertext is not valid JSON.
- **Verification-document authorisation is right** — admin middleware, ownership-checked streaming,
  per-access moderation-trail logging, MIME allow-list without SVG, nginx aliasing only `public/`.
- **Secret compartmentalisation in Compose**, with the comment explaining why the DB container has no
  business holding APP_KEY or provider keys.
- **Backup integrity verification** — greps for mysqldump's completion marker and tests the tar before
  pruning, refusing to delete a known-good backup on the strength of a bad new one.
- POPIA scaffolding exists: versioned server-side consents, append-only activity log surviving account
  deletion, and a self-contained subject-access/erasure service.

#### Top recommendations

1. **Encrypt backups** — one `| age -r $PUBKEY` after the gzip and the tar. **Covers the DB, the ID
   documents and the off-box copy at once.**
2. **Enable LUKS on the VPS** — one control closing the at-rest gap for `mysql-data`, `media-storage`,
   `redis-data` and on-box `backups/` simultaneously, at near-zero code cost.
3. **Fix the Redis plaintext-secret leak** — cache ciphertext, decrypt per read.

---

### Dimension 32: Makefile & Dev Tooling

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −8.75) |
| **Status** | WARN |
| **Standards Source** | `devops.md` **UNAVAILABLE (404)**. The 17-target Makefile mandate is **N/A** — no Makefile, Justfile or Taskfile exists anywhere (verified), and this is a PHP/Node monorepo with no Make convention. Judged on the actual workflow. |
| **Issues Found** | 0 Critical, 2 High, 4 Medium, 3 Low |

**Summary:** The workflow has a **partial, fragmented entry point**. Root `package.json` exposes 5 thin
passthroughs, but migrate, seed, reset, web tests, PHP lint and docker lifecycle have no root script.
**There is no single entry point** — a developer must know pnpm (root), pnpm (`apps/web`),
composer/artisan (`apps/api`), raw `npm` (the API's Vite pipeline) and raw `docker compose`: **five
tool surfaces across two directories.** CI is genuinely strong and is effectively the real workflow
spec — but it invokes commands that **exist as scripts in no manifest**, so CI and local dev have diverged.

#### HIGH

- **H1: `composer setup` invokes npm against a package.json with no lockfile, outside the workspace.**
  `composer.json:52-53` runs `npm install` + `npm run build`, but `pnpm-workspace.yaml` lists only
  `apps/web` and `apps/api` has no JS lockfile. So setup produces a **non-reproducible, unpinned**
  dependency tree and a stray `apps/api/node_modules` + `package-lock.json` that no tool manages — in a
  repo that otherwise mandates pnpm. **The single most likely fresh-clone breakage.**
- **H2: The README's documented first-run command is wrong and will fail.** `README.md:72` documents
  `php artisan make:admin` with no arguments, but the signature requires `{email}`. The documented
  invocation exits with *"Not enough arguments"* — **a new developer cannot create the first admin by
  following the README**, and therefore cannot reach `/admin`.

#### MEDIUM

- **M1** No `typecheck` script anywhere, though CI runs `tsc --noEmit` — **a red CI can't be reproduced
  with any documented command.**
- **M2** `laravel/pint` is installed with no script, no `pint.json`, and no CI step — **851 source files
  with zero enforced PHP style gate.** A stock `.styleci.yml` leftover points at a SaaS not in use.
  (Corroborates Dimension 26 H4.)
- **M3** **`dev:api` is misleadingly incomplete** — it maps to `artisan serve` only, so a developer gets
  an app where scheduled posts never publish, media never transcodes and realtime is silently dead,
  with no error. `composer dev` is the correct multi-process entry point and **isn't mentioned in the README.**
- **M4** No root scripts for the highest-frequency operations (migrate, seed, reset, web tests, docker).

#### LOW

`README.md:53` says "PHP 8.2+" while `composer.json` requires `^8.3` and pins platform `8.3.0` — **a
developer on 8.2 fails `composer install` after being told it's supported**; the four operational
`scripts/*.sh` are undocumented in the README; stock Laravel skeleton CI leftovers under `apps/api/.github/`.

#### Fresh-clone breakage chain

1. `pnpm install` installs only `apps/web`. 2. `composer setup` reaches for unpinned npm (H1).
3. The README's Docker path runs `artisan migrate --seed` **on the host, not in the container** — needing
a host PHP 8.3 with extensions the README never lists, pointed at the wrong DB. 4. `make:admin` fails
as documented (H2). 5. No documented typecheck, web-test or reset command.

#### What Was Done Well

- **CI is a genuinely well-built pipeline** — dual-database API matrix, lint + typecheck + build +
  Playwright for web, least-privilege token, concurrency cancellation, and reasoning written into comments.
- `packageManager` pinned; `--frozen-lockfile` in CI.
- **`docker-compose.yml` models the full runtime honestly** — separate `api`, `queue`, `scheduler`,
  `reverb`, `mailpit` services rather than pretending one process suffices.
- Both `.env.example` files exist and the README documents every variable with its purpose.
- `playwright.config.ts` boots its own `next start` webServer, so E2E is self-contained.

---

### Dimension 34: License Headers

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −4.5) |
| **Status** | WARN |
| **Per-file header mandate** | **N/A with evidence** — see below |
| **Issues Found** | 0 Critical, 1 High, 2 Medium, 3 Low |

**Summary:** **No LICENSE, COPYING, NOTICE or COPYRIGHT file exists anywhere** (verified; the ~700
`LICENSE*` matches are all inside `node_modules`). **Stated plainly: with no LICENSE file this
repository is proprietary by default — all rights reserved.** For a closed commercial product that is
the *correct* posture, and it is consistent with `"private": true` on all three package manifests.
There is one real contradiction, and it's in the composer manifest.

#### Per-file header mandate — N/A, not a failure

Zero of 851 source files carry a copyright/SPDX header, and **zero is the internally consistent state
here.** Per-file SPDX headers are a convention for **redistributed open-source** code where files
travel independently of the repo. Nothing here is published: all three manifests are `private: true`,
the API is a deployed application, and CI has no registry publish step. Scoring "0% of files carry a
header" as a failure would score against a mandate that does not apply to this distribution model.

#### HIGH

**H1: `apps/api/composer.json:7` declares `"license": "MIT"` on a repo with no LICENSE file.**
Compounded by two more unchanged skeleton values on the surrounding lines — `"name": "laravel/laravel"`
(`:3`) and `"description": "The skeleton application for the Laravel framework."` (`:5`). **The MIT
declaration is a machine-readable public grant of an irrevocable license to the entire proprietary API
codebase.** The Laravel *framework* is MIT; this field describes *this package* — all of
`apps/api/app`. It directly contradicts the all-rights-reserved default, and **it is in git history**,
which makes it expensive to walk back. Change to `"license": "proprietary"` (a value Composer
explicitly supports) and fix the name/description.

#### MEDIUM

- **M1** `apps/api/README.md:57-59` ships a stock *"## License — The Laravel framework is open-sourced
  software licensed under the MIT license"* section plus a Packagist license shield. In context — a
  `README.md` at the root of your API application — **it reads as a statement about this application**,
  reinforcing H1.
- **M2** **No copyright holder is named anywhere in the repo** — no LICENSE, no `author` field, no
  copyright line in the root README. For a proprietary codebase, ownership attribution is the one thing
  that should be unambiguous.

#### LOW

- **L1: OSM attribution is CORRECT and not a violation.** `nearby-map.tsx:42` sets
  `attributionPrefix={false}`, which in pigeon-maps controls only the library's self-credit — the
  ODbL-required "© OpenStreetMap contributors" is the separate `attribution` prop, left at its default
  and still rendering. **Flagged only as something not to regress.**
- **L2** Bundled Inter webfonts (SIL OFL 1.1) with no OFL notice in the repo. Also note the doubled
  `filament/filament/` path segment, suggesting a publish-path misconfiguration.
- **L3** Unreferenced create-next-app scaffold SVGs (`next.svg`, `vercel.svg`) — **Vercel trademarks
  publicly served from your domain**, referenced by no source file. Delete.

#### What Was Done Well

- **`"private": true` on all three package manifests** — prevents accidental npm publication and is the
  right proprietary signal.
- **No `license` field in any `package.json`** — the correct choice for private packages. **The
  "MIT with no LICENSE file" trap was avoided entirely on the JS side**; it survives only in composer.
- **The Nominatim integration is a standout** — it treats a third-party service's *usage policy* as a
  real obligation: requirements documented in comments, a distributed 1-req/sec lock, an identifying
  User-Agent with contact address, and a feature toggle. **More third-party-obligation care than most
  codebases show.**
- OSM/pigeon-maps chosen over a proprietary tile provider, with attribution preserved.
- **No vendored third-party source trees** — all dependencies flow through pnpm/composer, so their
  licenses are resolvable from lockfiles.

---

---

### Dimension 36: Resilience Patterns

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −14.25) |
| **Status** | WARN |
| **Issues Found** | 2 Critical, 4 High, 5 Medium, 3 Low |

**Summary:** An unusual and worth-stating-plainly result: **timeout discipline on explicit `Http::`
calls is 10/10 — verified at the call sites, not just in config** — and the env → config → call-site
chain is intact for every one of AI, PayFast, Mux, tenders and GitHub. The gaps are entirely
elsewhere: **zero circuit breakers, zero frontend timeouts, no bulkheads, and two inverted rungs in
the cascade.**

- Backend `Http::` sites: **10/10 with explicit timeouts** ✅ | ambient clients (Reverb, SMTP, Sentry): **0/3**
- Frontend `fetch`/XHR: **9 sites, 0 with a timeout or abort deadline**
- **Circuit breakers: 0.** None anywhere — no breaker, no half-open probe, no failure counter.
- Jitter on any application backoff: **0**

#### The cascade has two non-functional rungs

```
Browser fetch                 ∞      NO TIMEOUT
 └─ nginx (implicit)          60s
     └─ php-fpm request_terminate_timeout   0 = UNLIMITED
         └─ PHP max_execution_time          30s  ← cannot interrupt a hung socket
             └─ Guzzle transfer             5-20s (explicit) ✅
```

Numerically `60 > 30 > 20` reads coherent, but: (1) **`request_terminate_timeout` is unset**, so nginx
504s the client at 60s while the fpm child keeps running — with a 5-child cap, ~5 stuck upstream calls
exhaust the pool; and (2) **`max_execution_time` uses `setitimer(ITIMER_PROF)`, which counts CPU time,
not wall time blocked in `recv()`** — so the "30s" rung does **not** protect against a slow provider.
**The Guzzle timeouts are the sole enforced bound on the request path**, which is exactly why 10/10
coverage matters so much here.

#### CRITICAL

- **C1: Every frontend fetch is unbounded.** Not one of the 9 sites passes `signal`, and browsers
  impose no response timeout. Because `client.ts:92` is the chokepoint every screen funnels through, an
  fpm pool exhaustion becomes **permanently-spinning skeletons rather than an error state the user can
  retry from.** `postMultipart`'s XHR sets no `timeout` either. **One edit at the chokepoint covers
  every screen.**
- **C2: SSR fetches to the API have no timeout and block Next.js rendering.** `seo.ts` and `sitemap.ts`
  both run on the Next server; `revalidate` does **not** bound the fetch that populates the cache, so a
  hung API hangs the render worker, not just one request. (The `try/catch` degradation in `seo.ts` is a
  good instinct that doesn't cover this.)

#### HIGH

- **H1: Inverted queue cascade on the `database` driver — and the documented invariant only covers
  redis.** `supervisord.conf:7-14` explicitly asserts "retry_after (660s) > --timeout (600s)", but that
  holds only for `config/queue.php:75`. The **default connection is `database`** (`:16`, and
  `.env.example`), whose `retry_after` is **90s** — so any job over 90s is **redelivered while still
  executing.** The jobs most likely to cross 90s are precisely the ones that must not double-fire:
  `DeliverWebhook` (duplicate CRM upserts), ffmpeg transcodes (**the very workload the 600s timeout was
  raised for**), and `FileIssueForAlert` (duplicate issues, defeating its own de-dup).
  **The comment asserting the invariant makes this more dangerous, not less — it reads as verified.**
- **H2: No circuit breaker on any dependency.** Per-provider consequence of a *slow* (not down)
  provider: AI still pays the full 15s before falling back; PayFast holds an fpm child 15s **per
  redelivery, and redeliveries amplify**; Mux 15s per call; Nominatim 5s + up to 1s throttle;
  OpenProcurement **up to ~62s — retries make an outage worse, the classic no-breaker failure mode.**
  **The fallback layer a breaker needs already exists** — only the trip logic is missing, which makes
  this unusually cheap to fix.
- **H3: No `request_terminate_timeout`, no explicit nginx fastcgi timeouts.** Interacts with the
  already-reported `CoachService` 15s-AI-inside-`DB::transaction`: **a stuck child also pins an open
  MySQL transaction with row locks held**, so the failure spreads from the fpm pool into the database.
- **H4: Synchronous AI on the request path can chain to ~30s+.** `ensureBrief()` short-circuits only
  when today's row exists, so the **first request of the day per profile pays two serial 15s AI calls**
  — and at the daily rollover every active user hits it simultaneously against a 5-child pool. No lock,
  no queue handoff.

#### MEDIUM

- **M1: No bulkhead** — one fpm pool and one 2-worker queue pool serve every dependency. Sharpest edge:
  `DeliverWebhook` posts to **arbitrary admin-configured customer URLs**, so one dead customer endpoint
  consumes both queue workers 15s at a time, delaying transcodes, mail and broadcasts.
- **M2** Reverb/Pusher `client_options` is an empty array, so the SDK's Guzzle runs with no transfer
  timeout. Broadcasts are queued (`ShouldBroadcast`, not `...Now` — verified), so blast radius is
  bounded by `--timeout=600` — but **two hung broadcasts stall the whole 2-worker pool for 10 minutes**,
  and messaging fires these constantly.
- **M3** No jitter anywhere — `DeliverWebhook` and `FileIssueForAlert` share the identical fixed ladder
  `[10, 60, 300]`, so on a shared blip **every failed job retries in lockstep**.
- **M4** `OpenProcurementClient` retry is flat, not exponential, and can reach ~62s — safe today only
  because it is CLI-only (verified, no controller path), but it **exceeds nginx's implicit 60s**.
- **M5** SMTP timeout explicitly `null` → PHP's 60s socket default. **The correct value sits
  commented-out at `config/mail.php:60`.**

#### LOW

`config/ai.php:25` reads `ANTHROPIC_TIMEOUT` inside the **openai** block — a tuning trap (third
independent confirmation); two hardcoded timeouts bypassing config; no `connectTimeout()` anywhere, so
the 5s Nominatim call's real worst case is 15s.

#### What Was Done Well

- **Universal timeout coverage on explicit `Http::` calls — 10/10, verified at the call sites.** The
  single most important control in this dimension, and it is complete.
- **PayFast correctly distinguishes "not valid" from "could not ask"**, with a comment documenting the
  exact bug it replaced. Textbook failure semantics and rare to find.
- **AI failures degrade rather than propagate** — try/catch → log → null → canned reply, so a provider
  outage never surfaces as a 500. **The fallback layer a circuit breaker needs already exists.**
- **Every external call sits behind a single injectable funnel method** — so breakers can be added at
  exactly seven points with no call-site churn.
- **Client-side rate limiting on Nominatim** — respecting an upstream's published policy before being
  forced to.
- The shutdown/redelivery cascade is deliberately designed and documented; `stopsignal=QUIT` on php-fpm
  for graceful drain. **The reasoning was right — it just missed one driver (H1).**

---

---

### Dimension 31: Linting & Code Quality

| Property | Value |
|----------|-------|
| **Score** | **7/10** (raw deductions −4.25) |
| **Status** | PASS |
| **Standards Source** | golangci-lint mandate **N/A** — no Go. Judged on Pint/PHPStan and ESLint/tsc. |
| **Issues Found** | 0 Critical, 1 High, 3 Medium, 5 Low |

**Summary:** The web pipeline is in **genuinely excellent shape**; the PHP pipeline has **no static
analysis gate at all**. The explorer actually **ran ESLint — clean, zero errors and zero warnings** —
and verified the headline result several ways because it looked implausible.

- **`any` in `apps/web/src`: 0 across 340 files / ~41.7k lines.** Also **0** `@ts-ignore`,
  `@ts-expect-error`, `@ts-nocheck`; 63 deliberate uses of `unknown` at genuinely untyped boundaries.
- TS `strict: true` ✅ | `eslint-disable`: **23, all line-scoped**, zero file- or block-level
- PHP lint in CI: **none** — 511 PHP files / ~34k lines covered by tests only

#### HIGH

**H1: No PHP quality gate exists in CI.** `laravel/pint` is declared in `require-dev` and **invoked
nowhere**. The only mention outside `composer.json` is a convention note in `docs/BUILD-STATE.md:27`
("always before commit") — **a pre-commit convention held in a markdown file is not a gate.** 511 PHP
files including checkout, payments, permissions and moderation have no lint, format-check or static
analysis. Adding `vendor/bin/pint --test` to the existing `api-tests` job is **two lines reusing the
already-installed vendor tree.**
**Context that changes how this should be read:** the team already knows — it's flagged in
`docs/PRODUCTION-READINESS-PLAN.md:676` and two prior audits. This is tracked-and-deprioritised, not
an oversight.

#### MEDIUM

- **M1** `"lint": "eslint"` has no `--max-warnings=0`, and the inherited Next preset deliberately
  downgrades `no-unused-vars`, `no-unused-expressions` and **five `jsx-a11y` rules** to `warn` — so
  they can accumulate indefinitely without ever reddening CI. **Today the count is zero, which is
  exactly the cheapest moment to close it.** Note the preset *does* keep `no-explicit-any` at `error`
  — so the 0-`any` result is enforced by config, not discipline alone, and is **one config line away
  from being lost.**
- **M2** No `pint.json`, so even a manual run uses an unpinned default preset — the team's style is
  undeclared.
- **M3** `.styleci.yml` is unmodified skeleton cruft pointing at a SaaS not wired to this repo, and its
  **only active statement disables `no_unused_imports`** — dead config contradicting the rule you'd want.

#### LOW

- TS headroom: missing `noUncheckedIndexedAccess` (**highest-value remaining flag, but expect a
  non-trivial diff — schedule it**), `noUnusedLocals`, `noImplicitOverride`. `skipLibCheck: true` is
  standard and low-risk here precisely *because* there are no `any` escapes for it to mask. The
  `include` array correctly covers `next.config.ts`, `playwright.config.ts` and `e2e/` — **many
  projects miss this.**
- **No Prettier, and no formatting drift found** — 1797 double-quoted imports and **0** single-quoted;
  1205 `@/`-alias imports and **0** deep-relative; 0 tab-indented files; PHP has 0 trailing-whitespace
  files and 0 `?>` closing tags across 511 files. Nothing to fix — but nothing enforcing it either.
- Dead code is small and well-contained: 5 unreferenced shadcn registry primitives (expected),
  11 unused `lib` exports, **1 unused PHP import in 511 files** — which Pint's `no_unused_imports`
  would catch, a neat demonstration of H1. **0 unreferenced classes** across services/support/actions.
- Duplicated money formatter — `esd.ts::rand()` and `shop.ts::formatPrice` independently convert
  cents → ZAR. **Two sources of truth for currency display.**
- Size outliers: `composer.tsx` at **1177 lines** holding 20 post-type variants (a per-type registry
  mirroring the API's own `PostTypeRegistry` is the natural seam); `Integrations.php::form()` at 207
  lines (declarative, low-risk); **`CheckoutController::store()` at 95 lines — the longest imperative
  method on the money path, and in a controller rather than a service, unlike the rest of the codebase.**

#### What Was Done Well

- **Zero `any` in 41.7k lines of TypeScript**, with no suppression comments anywhere. Verified multiple
  ways. Far better than typical.
- **Every `eslint-disable` is line-scoped and justified** — 19 are `no-img-element`, which is a direct,
  coherent consequence of the security decision elsewhere to restrict `remotePatterns` against
  open-proxy abuse. The suppressions trace back to a deliberate architectural choice.
- **Magic numbers in PHP business logic are essentially absent** — the check expected to go worst went
  best. 234 class constants and 122 `config()` calls, with per-domain config files. `config/ads.php` is
  exemplary: every money value carries a comment explaining *why* (`cpi_cents` is snapshotted onto each
  campaign at creation "so changing this value never alters the economics of campaigns already running").
- **`CheckoutPricing.php` — the most safety-critical file for magic numbers — contains zero numeric
  literals** beyond `max(0, …)` clamps, with a docblock stating it is the single source of truth so
  the quote endpoint and the real order build "never diverge."
- **XP values live in the database, not in code** — the right seam.
- **Formatting consistency without a formatter**, documented in BUILD-STATE alongside a hard-won
  project-specific ESLint rule note.

#### Top recommendation

**Add `vendor/bin/pint --test` to the existing `api-tests` job — two lines, seconds of runtime.** Land
the first-run reformat as its own commit so it never pollutes a feature PR. If only one thing is done
in this dimension, do that; PHPStan/Larastan has a lower marginal return here than usual given one
unused import in 511 files and zero unreferenced service classes.

---

---

### Dimension 35: Nil/Null Safety

| Property | Value |
|----------|-------|
| **Score** | **4/10** (raw deductions −14.75) |
| **Status** | WARN |
| **Issues Found** | 2 Critical, 4 High, 3 Medium, 5 Low |

**Summary:** TypeScript hygiene is **excellent** — `strict: true`, **zero** `as any`, **zero**
`@ts-ignore`, only **3** non-null assertions across 401 files and **all three provably correct**, and
**25 of 25** `.find()`/`.get()` sites guarded. The PHP side has strong `->first()` discipline (61 of
63 sites null-checked). **The dominant root cause of everything below is a single structural
contradiction: soft deletes vs `cascadeOnDelete`.**

- PHP: 162 `?->` uses, 8 `firstOrFail`, **4 genuinely reachable null relation paths**
- TS: 244 `?.`, 312 `??`, **4 "type lies"** (type says non-null, API returns null/absent)
- **Static analysis: absent** — no PHPStan/Larastan, no `phpstan.neon`, no `analyse` script

#### Root cause — `SoftDeletes` silently makes `NOT NULL` FKs nullable

`Post`, `Product`, `Store`, `Lesson`, `LessonTrack`, `Masterclass`, `Goal`, `LibraryResource`,
`WellnessResource` and `BriefItem` all `use SoftDeletes`. Their FKs are declared
`NOT NULL … cascadeOnDelete`, **so the code reads as if the relation is guaranteed** — but
**`cascadeOnDelete` never fires on a soft delete**, and Eloquent's `SoftDeletingScope` makes the
`belongsTo` return `null`. Every finding except CRIT-1 traces to this gap. **The code assumes a
tombstone; the ORM delivers a null.**

#### CRITICAL

- **C1: Unguarded `activeProfile` dereference on the XP endpoint.** `GamificationController.php:58-60`
  is **the only one of 24** `attributes->get('activeProfile')` sites in the controller layer missing
  `abort_unless($profile instanceof Profile, 422, …)` — and **the `@var Profile` docblock actively
  hides it.** `SetActiveProfile.php:29` falls back to `$user->personalProfile`, a
  `hasOne(...)->where('kind', KIND_PERSONAL)` that returns **null** for corporate-only accounts and for
  any authenticated request omitting the header → 500. The sibling method 25 lines away correctly
  treats `$viewer` as nullable.
- **C2: `campaign.post` typed non-nullable; the API returns `null` after a promoted post is
  soft-deleted.** The **API handles this correctly** — `postLite()` returns null — and because
  `whenLoaded` with a *loaded-but-null* relation emits `"post": null` (not a dropped key), and the
  controller always eager-loads, this is **deterministic, not incidental**. The client then does
  `campaign.post.type` → TypeError **during render**, which unmounts the whole `/ads` route — list
  *and* detail page blank, not just the one card. An advertising-spend surface.

#### HIGH

- **H1: Checkout pricing dereferences a soft-deletable store on the money path.**
  `CheckoutPricing.php:33,59,65,66` — `couponUsable()` takes a non-nullable `Store` type hint.
  Partially mitigated because `resolveProduct` uses `Product::visible()`, whose `whereHas('store')`
  applies the soft-delete scope — **but `quote()` is public and takes a bare `Product`**, and the
  `$bumps` collection is filtered by the *bump's* visibility, not the parent product's store. On a
  money path with a type hint asserting non-null, this should be defended explicitly rather than
  relying on a scope two call-frames away.
- **H2: Public product page dereferences a possibly-null store.** `ShopController.php:57` writes
  `$product->store->is_active` on a **public, crawlable** URL. **This is a direct inconsistency inside
  the same codebase** — `CourseController.php:186` writes the identical check correctly as
  `$product->store?->is_active`. `ShopController` is the outlier.
- **H3: Course lesson access passes `null` into a `Product`-typed parameter.**
  `CourseController.php:77,102,126` — a vendor soft-deleting a product leaves modules and lessons
  alive, so a buyer with the lesson bookmarked gets a `TypeError` on the argument type. Note
  `canAccess()` **is** defensively written (`$product->store !== null`) — **the null arrives one level
  earlier than the author defended.**
- **H4: `XpSummary.rank` typed non-nullable; the API can return `null`.** The sibling field
  `next_rank` is correctly typed `| null` **and correctly guarded** in the same destructure —
  `rank` got neither. `RankSeeder` does seed a `min_xp: 0` row, so production is likely safe today,
  **but the type asserts an invariant only a seeder enforces**: any new environment, partial
  migration, or an admin deleting the Newbie rank in Filament yields a blank home screen.

#### MEDIUM

- **M1** The `Profile` TS type doesn't model the `limited` response shape — `ProfileResource` returns
  two distinct shapes and the interface models only one, marking 9 conditionally-omitted fields as
  required. Impact is currently soft only because `formatCount()` degrades to `"NaN"` rather than
  throwing. **The tell: `rank-chip.tsx:7` already writes `profile.badges?.find(...)` — defending
  against a field the type says cannot be missing.** A developer hit this and patched the symptom.
- **M2** `Post.profile` and `Post.media` typed required but emitted via `whenLoaded`. Not reachable
  today because every producer routes through `PostService::EAGER` — **latent: one new endpoint that
  forgets `->load(EAGER)` turns this into a CRITICAL across the whole feed.**
- **M3** `Product.store` typed `store?:` but returned as `null` — `?:` means "may be absent", not "may
  be null". Correctness issue, not a crash; the PHP side is safe here because `whenLoaded`
  short-circuits.

#### LOW

8 `$profile->user->notify(...)` sites are **genuinely safe** (`User` does not soft-delete) — noted only
because adding `SoftDeletes` to `User` would convert all 8 into crashes at once; ~25 `$request->user()->id`
behind `auth:sanctum`; `readCookie()` triplicated across three files (all three handle the miss
correctly — a DRY issue, not a null-safety one); two appropriately-paranoid defensive checks.

#### What Was Done Well

- **The `activeProfile` pattern is near-perfect** — 23 of 24 controllers use the identical guard, and
  the read-only surfaces that legitimately accept a guest consistently treat it as nullable.
  **That consistency is exactly what made C1 findable.**
- **`->first()` discipline is genuinely strong** — 61 of 63 non-`OrFail` sites null-check immediately.
- **TypeScript hygiene beats most production React codebases** — 3 non-null assertions in 401 files,
  all three provably correct, and every `.find()`/`.get()` guarded.
- **The realtime boundary is properly hardened** — `messages.ts:87-153` validates every field of an
  untyped Echo broadcast before constructing a `Message`, with the reasoning documented inline.
  **This is the single highest-risk null source in a React app and it is fully defended.**
- **The money path is the most carefully written code in the repo** — `orderFromItn` null-checks
  signature, postback, status, lookup and amount; `markPaid` re-reads under `lockForUpdate` and
  null-checks the refetch; `OrderFulfilment` uses full nullsafe chains and stamps `receipts_sent_at`
  last so a failure is recoverable. **`PurchaseController.php:31-36` uses `?->` throughout for exactly
  the soft-deleted-`Product` case that H3 misses** — the pattern exists, it just wasn't applied there.
- **Public/SEO endpoints validate the full chain before serialization**, and
  `PublicPostResource`'s docblock **states the contract the controller upholds**. This is how the other
  resources should read.

#### Top recommendations

1. **Adopt Larastan at level 5.** It understands that `belongsTo` returns `?Model` and **would have
   flagged C1, H1, H2 and H3 mechanically.** The codebase is clean enough that the baseline will be small.
2. **Resolve the soft-delete / `cascadeOnDelete` contradiction explicitly per relation** — either add
   `->withTrashed()` where a tombstone should render (likely `Campaign::post`, `OrderItem::product`),
   or treat the relation as nullable everywhere. **Right now the code assumes the former while the ORM
   does the latter.**
3. **Generate `types.ts` from the API rather than hand-maintaining it.** All four type lies are drift
   between a Resource and a hand-written interface. **Highest-leverage change on the list.**

---

---

## Batch 5 Results

### Dimension 44: CORS Configuration

| Property | Value |
|----------|-------|
| **Score** | **7/10** (raw deductions −2.5) |
| **Status** | PASS |
| **Issues Found** | 0 Critical, 0 High, 3 Medium, 4 Low |

**Summary:** **The one thing that matters most is right** — a single env-driven origin with
`supports_credentials => true` and an **empty** `allowed_origins_patterns`, so the classic catastrophic
bug (`['*']` + credentials, or a `patterns` regex that `evil-example.com` matches) is absent. Middleware
ordering is correct: `HandleCors` runs in Laravel 12's default global stack **before** route dispatch,
Sanctum's stateful middleware, `throttle` and `SetLocale` — so **preflight `OPTIONS` cannot 401**.
And the real win is architectural: SPA and API are same-origin behind one nginx, making CORS
defence-in-depth rather than the primary control.

- Origin source: single `env('FRONTEND_URL')`, **fails closed** if unset | production value **is** set
- Ordering: **correct** | manual CORS anywhere: **none** — one source of truth
- **Reverb origin validation: `['*']` — hardcoded wildcard**

#### Two wildcards that are NOT problems — recorded to prevent a false positive later

`allowed_methods => ['*']` and `allowed_headers => ['*']` are **normal Laravel and not findings.** The
dangerous combination is `Access-Control-Allow-Origin: *` *with* credentials, which browsers reject
outright. For headers and methods, `asm89/stack-cors` **does not emit a literal `*` when
`supports_credentials` is true — it reflects the incoming request headers back.** The effect is "any
header the trusted origin asks for is permitted", and exactly one trusted origin is configured, which
is already fully trusted with cookies. This only becomes leverage if `allowed_origins` ever loosens.

#### MEDIUM

- **M1: Reverb accepts websocket handshakes from any origin.** `config/reverb.php:85` is
  `'allowed_origins' => ['*']`, **hardcoded with no `env()` escape hatch**. This is the websocket
  equivalent of a CORS wildcard, and it is the *only* origin control on that path — **WebSockets are
  exempt from the browser's same-origin policy**, so any site can open
  `wss://<host>/app/{public_app_key}`. **Mitigations that hold:** private/presence channels still
  require `POST /broadcasting/auth`, which *is* CORS-locked and cookie-gated, so an attacker page
  cannot obtain a channel signature. **What remains exposed:** public-channel subscription and
  unauthenticated connection-slot consumption — and `REVERB_APP_MAX_CONNECTIONS` is unset.
- **M2: The `:8080` Reverb vhost proxies *every* path, including the Pusher HTTP API.**
  `prod.conf:104-111` is a bare `location / { proxy_pass http://api:8080; }`, but Reverb also serves
  `/apps/{appId}/events`, `/channels` and `/users` — **HMAC-signed HTTP endpoints now published to the
  internet** via the `8080:8080` port map. Security rests entirely on `REVERB_APP_SECRET`, **which
  ships as `change-me`.** No CORS layer applies — these never pass through Laravel.
- **M3: CORS is never exercised in production and has zero test coverage.** Because SPA and API are
  same-origin, a regression — wrong `FRONTEND_URL`, a wildcard slipping in, `HandleCors` dropped by a
  future full-stack middleware replacement — would be **invisible in prod** and surface only in dev or
  on a future split-domain deploy. `grep` across `apps/api/tests` returns **no** CORS assertion.

#### LOW

- **L1 (functional bug, found incidentally): the websocket client port doesn't match the vhost.**
  `docker-compose.prod.yml:68` sets `NEXT_PUBLIC_REVERB_PORT: "443"` with scheme `https`, so the client
  dials `wss://<host>:443` — which lands on the **`:443` vhost, whose Laravel regex at `prod.conf:64`
  does not include `app`**, so `/app/{key}` falls through `location /` to **Next.js, not Reverb**.
  The `:8080` vhost that *is* wired to Reverb is never dialed.
  **This is a second, independent reason realtime is broken in production** — the first being the
  missing `NEXT_PUBLIC_REVERB_APP_KEY` build arg (Dimension 13 H4). Two unrelated defects on the same
  feature, each individually sufficient to break it.
- **L2** `/storage/` bypasses Laravel entirely so it can never carry CORS headers. Fine today
  (same-origin `<img>`), but `.env.prod.example:42-47` documents `FILESYSTEM_DISK=s3` as a drop-in
  switch and **there is no S3/R2 bucket CORS policy anywhere in the repo** — nginx's alias silently
  stops being the media path at that point.
- **L3** `max_age => 0` — every cross-origin request pays a full preflight. Zero prod impact; makes dev
  slower and a future split-domain deploy chattier.
- **L4** `exposed_headers => []` while the app relies on throttling — `X-RateLimit-*` and `Retry-After`
  are unreadable cross-origin. **Verified not a live bug** (zero `headers.get(` calls in `apps/web/src`),
  but a latent trap for rate-limit-aware UI.

#### What Was Done Well

- **A single env-driven origin with credentials and no patterns** — the catastrophic misconfiguration
  is structurally absent.
- **Fail-closed default.** `env('FRONTEND_URL', 'http://localhost:3000')` is the correct *direction* for
  a fallback: a missing var breaks the app loudly instead of opening it up — **the opposite of the
  common `env('FRONTEND_URL', '*')` mistake.**
- **`paths` is properly scoped** to `api/*`, `sanctum/*`, `broadcasting/*` — both the CSRF-cookie route
  and the broadcasting auth endpoint included, Filament/Livewire deliberately excluded.
- **Origin, stateful domains and session domain are consistent** across `.env.prod.example` — the most
  common Sanctum-SPA failure is these three disagreeing.
- **Same-origin-by-default architecture is the real win**, and it is clearly intentional — both
  `next.config.ts` and `prod.conf` carry comments saying so. **A genuinely stronger posture than a
  correctly-configured cross-origin setup.**
- **No manual CORS anywhere** — no nginx `add_header Access-Control-*`, no OPTIONS short-circuit, no
  hand-rolled middleware, no Next.js `headers()` block. One source of truth.
- **The Sentry tunnel is same-origin by construction**, avoiding a cross-origin POST to Sentry ingest —
  and it doesn't collide with the Laravel path regex.
- **The image optimizer was locked down with the same instinct**, with a comment explaining why
  `hostname: "**"` is dangerous. **Consistent reasoning across the codebase.**

---

### Dimension 39: Graceful Degradation

| Property | Value |
|----------|-------|
| **Score** | **3/10** (raw deductions −20.75) |
| **Status** | FAIL |
| **Issues Found** | 2 Critical, 7 High, 7 Medium, 3 Low |

**Summary:** The pervasive theme is that **the app degrades competently and tells almost nobody.** The
PayFast ITN path is genuinely excellent and should be the template for the rest of the codebase, all
four null drivers fail in the correct direction, and the feature-flag system is well built. But **Redis
is an un-failovered single point of failure on the authentication path**, an API outage is presented to
the user as "you are signed out", and **the single mechanism built for announcing degradation is dead
code.**

- Critical-path fallback coverage: **2 of 7**
- Feature flags: **yes, real kill switches** (11 flags, server + client enforced, no deploy needed) —
  **but flag resolution itself requires Redis**
- Offline support: **partially real, partly non-functional**

#### CRITICAL

- **C1: Redis is an un-failovered SPOF on the auth path.** `.env.prod.example:26-28` puts `CACHE_STORE`,
  `QUEUE_CONNECTION` **and** `SESSION_DRIVER` all on Redis, and `statefulApi()` starts a session on
  every API request — so `redis-server` dying makes login and **every authenticated read** return 500.
  **The remarkable part: `config/cache.php:94` already defines a `failover` store and
  `config/queue.php:89` a `failover` connection. Both are unused.** The fix is largely configuration
  that someone already wrote.
- **C2: The money path has no Redis-independent route.** `shop/checkout` needs Redis twice — `throttle:checkout`
  and the session. A blip during checkout produces a 500 that the client converts to "signed out"
  (see H2), so **the buyer loses their basket with no explanation.** The ITN side is correctly hardened;
  the initiation side is not.

#### HIGH

- **H2: Any API failure is presented to the user as "you are signed out."** `client.ts:92` lets network
  `TypeError`s escape un-normalised, and `auth-store.ts:116-125` catches **everything** — network error,
  500, 503, 419 — and sets `status: "guest"`, after which the layout hard-redirects to `/login`.
  **A backend outage is indistinguishable from a logout, and the user's instinct — re-enter credentials
  — also fails.**
- **H3: The only user-facing degradation announcement is dead code.** `StatusController.php:16-20`
  returns its payload **unwrapped** (confirmed by `SettingsTest.php:36-38` asserting top-level paths),
  while both consumers read a `data` envelope. Both throw `TypeError` inside `.then()`, and both are
  swallowed by a fail-silent `.catch()`. **Net effect: the maintenance banner can never appear**, and
  the registration gate silently fails open client-side. The banner is also mounted only inside the
  authed shell, so even once fixed it could never warn guests or users at the login screen.
- **H4: The PWA offline fallback never renders.** `sw.ts:126-134` registers `/~offline` via
  `fallbacks.entries`, which Serwist resolves through `matchPrecache()` — but `@serwist/next`'s webpack
  path precaches only `public/**` plus JS/CSS assets, **no HTML routes**. Compounded by
  `layout.tsx:4` calling cookie-backed `getLocale()`, so no route is prerendered at all. **The
  carefully written `~offline/page.tsx` is unreachable; users get the browser's offline error.**
- **H5: Feature-flag kill switches are unusable during the incident they exist for.** `Features::resolve`
  → `Setting::get` → `Cache::rememberForever` with no guard, so `EnsureFeatureEnabled` throws **500
  instead of its intended 404** when Redis is down — and the Filament page you'd use to flip a switch is
  itself Redis-session-backed. **The switchboard is only available while the platform is healthy.**
- **H6: Going live is all-or-nothing on Mux** — `->throw()` uncaught at `LiveSessionController.php:87`
  gives the host a raw 500 mid-broadcast-setup, while `deleteLiveStream` **is** correctly guarded.
  Inconsistent within one class.
- **H7: Redis down disables every recovery mechanism simultaneously.** `withoutOverlapping()` on all six
  scheduled tasks uses the cache store, so the whole scheduler throws — **including
  `shop:reconcile-orders`, the designed safety net for exactly this class of failure.** And
  `AlertWebhookController` dispatches to the Redis queue, so **the incident is never filed.**
  The failure modes are fully correlated.
- **H8: One container, four responsibilities, no prod health gating** — php-fpm + 2 queue workers +
  scheduler + Reverb share one container, and neither `api`, `web` nor `redis` defines a healthcheck.

#### MEDIUM

- **M9** Zero `error.tsx`/`not-found.tsx` anywhere, so a render throw escalates past every layout to
  `global-error.tsx`, which **replaces the entire shell** — the opposite of partial degradation.
  Data-fetch errors *are* handled well per-component (24 files with a `phase === "error"` retry state),
  so the gap is specifically render-time crashes.
- **M10: Guests are redirected to a page that is empty by construction.** `public-feed.ts` calls
  `/api/v1/public/feed` and `/public/business/directory`, **neither of which is routed** — the
  catch-alls return `[]`, so Explore always renders empty. And the layout sends users there on any auth
  failure. **The "graceful degradation" comment masks a permanently broken surface.**
- **M11** `GeocodingService.php:46,93` reads the cache **outside** its try/catch, so a Redis outage turns
  a documented never-throws helper into a 500.
- **M12** No maintenance mode during deploys, and the banner that would cover it is broken (H3).
- **M13** No branded 502 — nginx has no `error_page` directives.
- **M14** AI degradation is invisible — the response carries no marker, so a user cannot tell a provider
  outage from the real coach.
- **M15** No offline write path — no `BackgroundSyncPlugin`, no outbox.

#### LOW

No degraded-state indicators at all (no `navigator.onLine`, no online/offline listeners); `/up` is a
liveness lie that returns 200 while MySQL *and* Redis are down; `Setting::set` is non-atomic across
stores, and `FeatureFlags::save` loops per flag so a mid-loop failure **half-applies the switchboard**.

#### What Was Done Well

- **The PayFast ITN path is genuinely excellent and should be the template for everything else** —
  `PaymentGatewayUnavailable` separates "invalid notification" from "couldn't ask", with a docblock
  naming the exact bug that collapsing them causes; idempotent `markPaid()`; side effects deliberately
  swallowed post-commit; `receipts_sent_at` as an explicit recovery marker; and `ReconcileOrders` which
  repairs what it can and **refuses to guess** on stuck-pending orders, returning non-zero so cron can
  alert. **That judgement — "reporting a real unknown beats silently pretending it's resolved" — is the
  right instinct.**
- **All four null drivers fail in the correct direction** — money and streaming fail *closed* with a
  clear 422; AI and issue-tracking degrade *open* with useful output.
- **The feature-flag system is well built** — single registry serving both the server gate and the
  `/me` payload, super-admin only, and `useFeature` defaults to `true` so surfaces don't flash hidden.
- **The service-worker `/api/` NetworkOnly rule** with its comment about `X-Profile-Id` not being part
  of the cache key, plus an **allow-list-not-deny-list** purge — exactly the right reasoning about
  *safe* stale-serving, deliberately limited to `/me`, feeds and notifications.
- **Home degrades partially, not wholly** — each card gated independently, self-hiding when empty.
- `IntegrationSettingsProvider.boot()` falls back to env rather than bricking boot.

#### Top recommendation

**Break the Redis SPOF using the failover stores already defined in config** — `SESSION_DRIVER=database`,
`CACHE_STORE=failover`, `QUEUE_CONNECTION=failover`. **This single change downgrades C1, C2, H5 and H7
from "total outage" to "slow."**

---

### Dimension 40: Caching Patterns

| Property | Value |
|----------|-------|
| **Score** | **3/10** (raw deductions −13.75) |
| **Status** | FAIL |
| **Issues Found** | 2 Critical, 3 High, 5 Medium, 3 Low |

**Summary:** Server-side cache scoping is **clean — no cross-user leak found in Redis**, and every
genuinely per-user key includes the profile ulid. The `GeocodingService` cache is a model
implementation. **The CRITICAL findings are both in the service worker**, and the first is the single
most serious finding in this entire audit.

- `Cache::` sites: **31** | distinct logical caches: **13** | no-TTL: **2** (both `Setting`)
- Cached reads with **no write-path invalidation: 4**
- **Service-worker verdict: INCOMPLETE — a cross-user vector remains, by documented design**

#### CRITICAL

**C1: The service worker caches three authenticated, profile-scoped endpoints under URL-only keys.**
`apps/web/src/sw.ts:30` (`/api/v1/me`), `:45` (`/api/v1/feeds/*`), `:59` (`/api/v1/notifications`) —
**verified directly by the auditor.**

**The framing matters, and it is not "the fix missed them."** The `NetworkOnly` guard at `:104-123`
carries an 18-line comment that **correctly and completely diagnoses the exact mechanism**: that
profile scoping travels in the `X-Profile-Id` *header*, which is not part of a Cache Storage key, so
identical keys across users "could then serve the previous user's private data to the next one." It
then states: *"The three endpoints deliberately cached for offline use are matched by the rules above;
runtimeCaching is first-match-wins, so they still win."*

**So `6f538d4` consciously exempted them, with the reasoning written down. The defect is a design
decision that is wrong for these three specifically — because they are the most sensitive endpoints in
the app, not the least:**
- `/api/v1/me` — identity itself: name, handle, avatar, **every profile the account owns**, feature flags
- `/api/v1/feeds/*` — **private and followers-only posts**, filtered per viewer
- `/api/v1/notifications` — private activity

`maxEntries: 4` on `sbh-api-me` means effectively one entry: **the last user's identity.**

**Exploit path:** shared device; user A closes the tab without logging out, so no purge fires. User B
opens the app; `fetchMe()` issues `GET /api/v1/me`; `NetworkFirst` with `networkTimeoutSeconds: 3` on a
slow network returns **A's cached `/me`**; the store sets `status: "authed"` with A's user and profile
list, then stamps `X-Profile-Id: A` onto every subsequent request.

**The only mitigation is best-effort in three separate ways:** (1) it uses
`serviceWorker?.controller?.postMessage`, which **silently no-ops when there is no controller** (first
navigation, hard reload, SW updating) with no page-side `caches.delete()` fallback; (2) it is wired
only to `logout()` and `switchProfile()` — **not `login()`, not `register()`, and not any 401/session-expiry
path** (and `client.ts` has no 401 handler at all); (3) it is fire-and-forget and never awaited.

**C2: The `NetworkOnly` guard is `sameOrigin`-only, and `defaultCache` ends in a cross-origin
`NetworkFirst` catch-all.** `sw.ts:120-121` is `sameOrigin && url.pathname.startsWith("/api/")`, while
`defaultCache`'s penultimate rule caches any non-same-origin GET under URL-only keys. **The moment the
API moves to a different origin, every authenticated API GET is cached again** — the exact leak the
commit set out to fix. This is not hypothetical: `NEXT_PUBLIC_API_URL` defaults to a cross-origin
value, and `sw.ts:29`'s own comment says the `/me` rule "matches the API host **whether same-origin or
not**" — the author expected cross-origin. **Today's deploy is safe only by accident of topology.**

#### HIGH

- **H1: `business:categories` — no invalidation on any write path.** Neither Filament page nor the model
  forgets the key, so an admin renaming a category serves stale data for up to an hour. **Confirmed by
  the test suite having to forget it manually.** Compounded client-side by a **module-level cache with
  no TTL and no invalidation**, so an open tab never sees the change at all.
- **H2: `topics:tree` — no invalidation, and the counters inside it are written on hot paths.** Follow
  and unfollow increment `followers_count`, and post publish/delete move `posts_count`, none of which
  bust the key. **`is_following` *is* layered per-request, so the toggle looks right while the number
  lies — the most confusing possible failure.** Also confirmed by a manual bust in the tests.
- **H3: Blocking someone does not evict them from your cached business matches.** `forget()` is called
  only from need create/update/delete — nothing in the block path — so **a profile you just blocked
  keeps appearing in your matches for up to 5 minutes. A safety guarantee expressed through a cache
  that the safety action cannot reach.**

#### MEDIUM

- **M1: No `Cache-Control` or `Vary` on any API response.** Nothing declares `Vary: X-Profile-Id` even
  though the middleware makes the body depend on it. **Adding it is the single highest-leverage fix
  here** — honoured by the Cache API, the browser HTTP cache, and any future CDN, which would neutralise
  C1 even if a future rule caches something it shouldn't.
- **M2** Eloquent models serialized into Redis in three places — carrying `$hidden` values and
  rehydrated without `refresh()`, so a cast/column change unserializes stale shapes.
- **M3** `Cache::flush()` is safe **only because of an implicit Redis DB split** — the correctness of
  "master reset doesn't log everyone out or drop the queue" rests on two **unset** env vars keeping
  their framework defaults.
- **M4** Three different TTL idioms, and values that don't track volatility (topic tree 10 min vs
  categories 60 min, where categories change *less* often).
- **M5** The purge nukes the media-thumbnail cache on every profile switch — a justified exception,
  since `/storage/` media is public-by-URL.

#### LOW

`geo:rev:last` is a global throttle token in a flushable store; `seen-day:`/`shop-seen-day:` are
uncapped read-modify-write arrays where concurrent batches lose each other's writes (undercounting, not
a leak); `switchProfile` is synchronous while its purge is not.

#### What Was Done Well

- **No server-side cross-user leak.** Every genuinely per-user cache includes the profile ulid.
  **The Redis layer is clean on scoping.**
- **Viewer-dependent data is deliberately kept outside the cached blob** — `topics:tree` caches the
  viewer-independent tree and layers `is_following` per request; the leaderboard caches only the public
  top-50 and computes the viewer's own row outside it. **This decomposition is exactly right and is what
  keeps those two from being CRITICAL.**
- **`GeocodingService` is a model third-party cache** — 30-day TTL, coordinate rounding for hit rate,
  `Cache::lock` to serialise outbound calls, **a double-check of the cache after acquiring the lock**,
  `LockTimeoutException` handled, `finally { release }`. The one place a lock was used, used correctly.
- **All dedupe caches fail open** — a miss over-counts a view rather than blocking the request.
- **The SW purge as an allow-list rather than a deny-list is the correct architecture**, and the comment
  explaining why the deny-list failed is genuinely valuable. **The reasoning is right; the boundary was
  drawn in the wrong place.**
- **Next.js cache usage is conservative and correct** — the only `revalidate` sites hit unauthenticated
  public endpoints, with the sitemap's TTL deliberately matched to the API side. No `use cache`, no
  `force-cache` on authenticated fetches. Nothing to fix.

#### On a Redis flush

Sessions and queues survive (separate DB), so nobody is logged out. But `seen:` sets vanish so users
re-see scrolled posts, and `ad-imp:` dedupe flags vanish so **impressions double-count — analytics
inflation and, for budgeted campaigns, real CPI double-billing.**

---

### Dimension 38: API Versioning

| Property | Value |
|----------|-------|
| **Score** | **6/10** (raw deductions −4.25) |
| **Status** | PASS (marginal) |
| **Issues Found** | 0 Critical, 1 High, 2 Medium, 2 Low |

**Summary:** Versioning coverage is **structurally guaranteed rather than a matter of discipline** —
`bootstrap/app.php:21-25` prefixes an entire route file, so **all 267 routes are versioned (100%)** and
there is no way to add a route and forget. `routes/api.php` is deliberately emptied with a pointer
comment, closing the obvious loophole, and a grep of `apps/api/app` for route registration returns
**zero** hits. The absence of Sunset/Deprecation machinery is **the correct call, not a gap** — a
deprecation window exists to give third parties time to migrate, and there are none. **The real risk is
PWA staleness, and it is unmitigated.**

- Strategy: URI path, single version | versioned: **267/267** | unversioned: framework-owned only
- Breaking changes inside v1: **1 field rename + 1 validation narrowing** out of 39 resource commits

#### HIGH

**H1: `skipWaiting` replaces the service worker but nothing reloads the page.** `sw.ts:23-24` sets
`skipWaiting: true` + `clientsClaim: true`, so a new SW activates immediately and Serwist drops the old
precache — **but there is no `controllerchange` handler, no `updatefound` listener, no version
handshake, and no reload prompt anywhere.** Combined with `display: "standalone"`, a resident installed
PWA is precisely the client that stays open for days without a hard reload. The sequence: deploy lands →
old bundle's chunks are deleted from cache *and* gone from the replaced container → the tab keeps
executing old JS against a changed API → a lazy `import()` 404s → **ChunkLoadError** → `global-error.tsx`
offers "Try again" wired to `reset()`, **a React re-render that cannot fix a missing chunk, so it
re-throws.** The user is stuck in a loop until they manually kill the app.
Also: `/_next/static/**.js` is CacheFirst with `maxEntries: 64`, so **LRU eviction can produce a
ChunkLoadError during normal use with no deploy involved at all.**

#### MEDIUM

- **M1: Cached API bodies can be up to 24 h older than the client reading them** — the three
  NetworkFirst rules use `maxAgeSeconds: 24*60*60` with a 3-second network timeout, so **new client code
  can be handed a pre-deploy response body**. `/api/v1/me` carries the feature-flag map. **This is
  Dimension 40 C1 reached from the opposite direction** — that dimension found old data served to the
  wrong *user*; this one finds old data served to new *code*.
- **M2: A field rename shipped inside stable v1** — `avatar_path` → `avatar_url` and
  `cover_path` → `cover_url` on the most-consumed resource, **with a semantic change layered on
  (relative path → absolute URL)** and no alias retained. Harmless in the pre-launch window it landed
  in, and the commit *is* genuinely lockstep (resource + `types.ts` + both consumers in one commit) —
  but nothing in CI or docs stops the same edit landing the week after launch.

#### LOW

Validation narrowed inside v1 (`max:10` → `in:en,bn,ar,es,fr`) — security-motivated and defensible;
`/api/v1` hardcoded at **273 call sites across 114 files** plus 3 SW matchers, so a future v2 is a
114-file sed rather than a one-constant change — cheap to centralise now.

#### What Was Done Well

- **Single-point version registration makes 100% coverage structural**, not disciplinary.
- **Zero route definitions outside the route files** — no provider or package smuggles in an unversioned endpoint.
- **The unversioned set is exactly the framework-owned set** (health, CSRF, broadcast auth, Filament,
  static media, Sentry tunnel), and nginx's allowlist documents the boundary explicitly.
- **Additive-by-default resource evolution** — across 39 commits, all but one are pure additions,
  `whenLoaded` guards, or docblock cleanups, and request-validation changes overwhelmingly **loosen**
  rather than tighten.
- **Lockstep is real, not aspirational** — one commit changes resource, types and both consumers; one
  command rebuilds both services. **This is why skipping a deprecation policy is right here** — it
  should just be written down as a deliberate decision rather than left implicit.
- **PWA caching is correct in every dimension except this finding** — documents and RSC payloads are
  NetworkFirst so reloads self-heal, immutable hashed assets are CacheFirst, and **there is no service
  worker at all in dev**, avoiding the classic "stale SW poisons local development" trap.

#### Top recommendation

**Make `global-error.tsx` hard-reload on chunk failures** — detect `ChunkLoadError` and call
`window.location.reload()` instead of `reset()`. **This single change converts the stuck-loop scenario
into a self-healing one and is the highest value-per-line fix available.**

---

### Dimension 43: Rate Limiting

| Property | Value |
|----------|-------|
| **Score** | **2/10** (raw deductions −26.25) |
| **Status** | FAIL |
| **Issues Found** | 4 Critical, 6 High, 8 Medium, 5 Low |
| **Verification caveat** | `vendor/` is absent, so framework-internal claims rest on `laravel/framework v12.63.0` semantics (pinned in `composer.lock`) rather than local source reads. Everything else is read from the repo. |

**Summary:** **Coverage is 48 of 251 route definitions (19.1%) — 203 routes are unlimited.** But the
single most important thing is **right**: 8 of the 9 named limiters key on
`$request->user()?->id ?: $request->ip()`, so they are **genuinely per-account and entirely unaffected
by the Cloudflare IP-collapse problem.** The failure is concentrated in the `auth` limiter, the inline
numeric throttles, and the 203 uncovered routes.

#### Correction to an earlier characterisation in this report

Earlier dimensions described IP-keyed limiters as broadly "defeated by Cloudflare, one shared bucket
for all users." **That is accurate only for the `auth` limiter (8 routes) and the 7 unauthenticated
inline routes.** The other 8 named limiters — `engagement`, `comments`, `messages`, `reports`,
`suggest-topics`, `coach`, `uploads`, `checkout` — are per-account for authenticated traffic and are
**not** affected. The narrower statement is the correct one.

Also verified: **middleware ordering is correct by construction.** No `$middlewarePriority` override
exists, so Laravel's default puts `AuthenticatesRequests` before `ThrottleRequests` and
`$request->user()` is populated when the limiter closure runs. **Had someone "tidied" the priority list,
every authenticated limiter would silently degrade to IP-keyed** — worth an assertion test to lock in.

#### CRITICAL

**C1: All inline numeric throttles share one bucket per identity.** `throttle:60,1`, `throttle:120,1`
and `throttle:20,1` are passed **no 5th `$prefix` argument**, so the cache key derives purely from
`resolveRequestSignature()` — which contains **no route, URI or limit**. So all 6 authenticated
inline-throttled routes hit **the same counter**, each checked against its own ceiling:
- `GET geo/reverse` (limit 20) is **starved by** `POST ads/track` (limit 120) — 20 ad impressions and
  reverse-geocoding starts 429ing.
- On the guest side, **`POST shop/payfast/itn` shares a bucket with the 4 `public/*` SSR routes** —
  **a payment ITN can be 429'd by SEO crawl traffic.**

**C2: `GET /api/v1/public/*` is a 60/min cap for the entire site's SSR.** Those endpoints are fetched
**server-side** from the `web` container, so they egress through Cloudflare and arrive with one edge IP
→ **60 requests/minute total for all profile pages, post pages and the sitemap, platform-wide** — and
shared with the webhooks per C1. This throttles SEO crawling and every cold page load, not per visitor.

**C3: `GET search/posts` is an unindexable full-table scan with zero rate limit.**
`LOWER(body) LIKE '%term%'` on the largest table with `whereHas` and full eager-loading — **the code
comment itself acknowledges Scout can't back it.** Companions, also unthrottled: `GET search`,
`GET search/profiles` (leading-wildcard `LOWER(name) LIKE`), and `GET business/directory`, which
**loads every matching id into PHP memory before paginating.**

**C4: The `auth` limiter is IP-only, so it is simultaneously ineffective and a self-DoS.**
*Brute force:* **no per-email or per-account counter anywhere** — `LoginController::login()` does a bare
`Hash::check` with no `RateLimiter` call, no lockout, no failed-attempt tracking, and **logs only
successes**. Credential stuffing distributed across CF POPs is unbounded per victim account.
*Self-DoS:* 5/min is shared by everyone on that edge, and it guards **account deletion and token
revocation** as well as login. **An attacker who steals a token can spam login to keep the victim from
revoking it.**

#### HIGH

- **H1: No graceful degradation — a Redis outage 500s every throttled route.** A `failover` store exists
  but is **wired to nothing**, and its chain is `database → array` — **it does not even include redis as
  its primary.** Current behaviour is "500", which is neither fail-open nor fail-closed.
- **H2: All media/image write paths are unthrottled** — `POST media`, `POST posts`, avatar, cover, and
  **`POST uploads/{upload}/complete`**. So chunk *submission* is capped at 30/min while **chunk
  *assembly* — the expensive half — is not. That inverts the cost curve.
- **H3: The limiter is on the wrong endpoint of the geo pair.** `GET geo/nearby-users` runs a
  geohash OR-chain plus **two** full haversine evaluations and an unindexable `ORDER BY distance_km`
  with `radius_km` up to 100 — **unthrottled** — while the *cheap, cached* `geo/reverse` got the 20/min cap.
- **H4: `GET geo/reverse` blocks a php-fpm worker for up to 4 seconds** — it blocks on a cache lock for
  3s then `usleep`s up to 1000 ms **while holding the lock, inside the request cycle.** N concurrent
  cache-miss coordinates serialise at 1/sec and pin N of the 5 workers.
- **H5: The AI coach has no per-account daily or spend ceiling** — 15/min ≈ **21,600 calls/day per
  account**, with no token budget or monthly cap. And **`POST me/profiles` has no throttle and no
  profile-count cap**, so an account can mint unlimited profiles and multiply the daily-brief AI spend.
- **H6: The Filament admin panel has no route-level rate limiting** — so `POST /livewire/update` (every
  table filter, sort, search and bulk action) is unlimited for any authenticated admin, and the login
  lockout is IP-keyed and therefore also Cloudflare-collapsed.

#### MEDIUM

`GET me/export` unthrottled (full dataset, no pagination); 6 analytics endpoints unthrottled with a
caller-supplied `days` window and no caching; **all 7 feed endpoints unthrottled**; 4 ranking/matching
endpoints unthrottled; **`throttleWithRedis()` not enabled**, so the limiter is non-atomic and every
ceiling can be overshot under concurrency — **most consequential for `checkout` at 12/min, which the
plan already relies on as the only double-submit mitigation**; Reverb rate limiting disabled with
`allowed_origins: ['*']` and `max_connections` unset; bulk endpoints unthrottled; **message *reads* and
conversation creation unthrottled while message *writes* are capped**.

#### LOW

429 body never localised despite 5 shipped locales and `SetLocale` on all API routes; **the client
ignores `Retry-After` entirely** (zero matches for `429`/`Retry-After` in `apps/web`) though the
419-retry pattern was available and not applied; `?:` instead of `??` in every key expression; **only 2
429 assertions in the whole suite**, so 7 of 9 named limiters and all 13 inline attachments are
untested; signed download rate-unbounded within its signature window.

#### What Was Done Well

- **The named limiters are genuinely per-account, not per-IP** — the single most important thing to get
  right, and it is right.
- **Correct backend and isolation in production** — Redis on a dedicated cache DB separate from queues
  and sessions, with a key prefix, so buckets are shared across all php-fpm workers and queue processes.
- **The limiter names encode intent and the reasoning is documented inline** — e.g. *"a single account
  could otherwise exhaust the storage volume"* and *"cap spam that would create unbounded orders and
  fan out a webhook per call."* Rare and genuinely useful.
- **Grouping instead of repetition** — one `throttle:engagement` group covers 13 reaction/vote routes,
  so no route drifts out.
- **Money and AI paths were prioritised** — every checkout/enrolment write plus the coach and topic
  suggester carry limiters. **The right *categories* were identified**, even where ceilings are generous.
- **`Retry-After` and the full `X-RateLimit-*` set ship for free** because no custom 429 renderer was
  written. **Restraint paid off.**
- **The team already found the two worst issues** — P0-9 and P1-7 in the plan, with a `curl` reproduction
  and the exact nginx fix. Notably **P0-9 records that the original audit rated it "latent" on a wrong
  assumption and was corrected** — that intellectual honesty in an internal doc is worth more than the fix.

---

### Dimension 42: Resource Leak Prevention

| Property | Value |
|----------|-------|
| **Score** | **5/10** (raw deductions −10.75) |
| **Status** | WARN |
| **Issues Found** | 0 Critical, 5 High, 3 Medium, 7 Low |

**Summary:** **No CRITICAL findings — no path exhausts file descriptors or connections under normal
load.** Every `fopen`/`readStream` in app code is closed (3/3), all 6 outbound HTTP calls are
timeout-bounded, **zero static caches or unbounded accumulators exist in worker code**, and 7/7
observers, 6/6 listeners and 3/3 intervals are cleaned up. The real exposure is **memory** (the image
pipeline against an un-shipped 128M limit) and **Echo subscription hygiene**.

#### HIGH

- **H1: Echo private channels are never left, and `destroyEcho()` is dead code.**
  `useEchoPrivateEvents` cleanup calls `stopListening()` but **never `echo.leave(channel)`** — unlike
  its three sibling hooks, all of which do. And `destroyEcho()` is exported, documented "e.g. on
  logout", and **never called anywhere.** So every profile switch or re-login leaves
  `private-profile.OLD_ULID` permanently subscribed on both client and Reverb server.
  **Beyond the leak: because the socket is never torn down at logout, a subsequent user on the same tab
  inherits a live authorized subscription to the previous account's `profile.*` channel.**
- **H2: Three components share one channel, and one of them can unsubscribe the others.**
  `NotificationsProvider` uses `useEchoPrivate`, whose teardown calls `echo.leave()` — **destroying the
  channel object shared with `MessagesProvider` and `GamificationProvider`.** Hidden today only because
  all three mount and unmount together; any change that unmounts notifications independently
  **silently kills messaging and XP realtime, and both hooks swallow teardown failures.**
- **H3: The image pipeline peaks at two full-resolution decodes with no memory headroom.**
  `MediaService.php:28-36` holds the scaled `$image`, the encoded blob, **and a second full-resolution
  decode of the same file** — because `decodePath` decodes at native resolution *before* `scaleDown`.
  A 10 MB JPEG (permitted by `MEDIA_MAX_UPLOAD_KB`) can decode to 40–190 MB per pass, against a
  **128M default `memory_limit`** because no `php.ini` is shipped. Nothing calls `->destroy()` at any of
  the 5 decode sites.
- **H4: Chunk assembly buffers the entire file into a third copy** — every chunk is copied into
  `php://temp`, then copied again to the destination, so a 500 MB upload transiently needs **~1.5 GB of
  disk** and 2× the I/O, **inside the HTTP request rather than a job.** Also: some Flysystem adapters
  (notably S3, which `public_disk` is documented as swappable to) **close the stream they are handed**,
  so the subsequent `fclose($out)` would raise a `TypeError` in PHP 8.3.
- **H5: An in-flight chunked upload is not aborted on unmount.** The `AbortController` is only fired
  from the user-facing cancel button; **the transcode *poll* IS correctly aborted on unmount, so the
  omission looks accidental.** Closing the composer mid-upload keeps issuing PUTs, holds the `File` and
  every `Blob` slice alive, calls setState on an unmounted tree, and finally POSTs `/complete` —
  **creating an orphaned `Media` row and firing a server-side transcode nobody asked for.**

#### MEDIUM

- **M1: `tempnam()` leaks a zero-byte file on every video transcode.** `tempnam()` **creates** the file
  it returns; appending `.jpg` produces a *different* path, so the `finally` unlinks the `.jpg` while
  the file `tempnam` actually created is orphaned forever. **Otherwise the temp-frame handling is sound**
  — the `try/finally` correctly removes the frame even when the thumbnail write throws. Just an
  off-by-a-suffix.
- **M2** laravel-ffmpeg temporary directories are never cleaned — latent until someone sets
  `MEDIA_PUBLIC_DISK=s3`, **which config/media.php explicitly advertises as a no-code-change switch.**
- **M3** Crop object URLs leak on unmount in two components (4 of 6 sites revoke correctly).

#### LOW

Module-level `seen` Set grows for the session (~50-100 KB, intentional dedupe); several
handler-scoped timers uncleared (all ≤260 ms, plus a 2600 ms reaction timer during live streams); the
native-HLS branch has no cleanup so **Safari/iOS keeps buffering a live stream after unmount** (the
hls.js branch *is* correctly destroyed); `GenerateDailyBriefs` uses `each()` rather than the explicit
`chunkById` its sibling commands use.

#### What Was Done Well

- **Every `fopen`/`readStream` in app code is closed** — chunk assembly closes each stream **inside the
  loop** rather than accumulating handles. Zero unbalanced handles.
- **All 6 outbound HTTP integrations set an explicit timeout** — the most common source of real
  fd/connection exhaustion, closed off.
- **No static caches, memoization arrays or unbounded accumulators anywhere** in services, support or
  models — the grep came back empty. Combined with `--max-time` and `--timeout`, **worker memory growth
  is structurally bounded.**
- **Every IntersectionObserver (7/7) is disconnected**, and two components correctly tear down *both*
  the observer **and the timer the observer created** — the exact composite case that usually gets missed.
- **Every `addEventListener` (6/6) has a matching removal**, including a 4-listener touch set and an
  `AbortSignal` listener removed on all three of load/error/abort.
- **`hls-player.tsx` is a textbook dynamic-import cleanup** — a `destroyed` flag guards the async race so
  a resolved import after unmount cannot construct an orphaned instance.
- **Three of four Echo hooks fully unsubscribe**, and all four use a ref-latching pattern so callers can
  pass inline closures **without re-subscribing every render** — which is what prevents the classic
  per-render subscription pile-up.
- The upload poll aborts on unmount *and* on id change, with a hard deadline so it cannot poll forever.

---

### Dimension 37: Secret Scanning

| Property | Value |
|----------|-------|
| **Score** | **8/10** (raw deductions −1.5) |
| **Status** | PASS |
| **Issues Found** | 0 Critical, 0 High, 1 Medium, 4 Low |

**Summary:** **Zero real secrets found — across the entire git history, not just HEAD.** A 193-commit
`--diff-filter=A` sweep surfaced only the three `.example` templates, so **no `.env` was ever committed
and later removed**, which is the usual finding in this dimension. No `.env`, key, cert or backup file
is tracked. **No rotation is required.** The one substantive finding is preventive: the root
`.gitignore` protects the *paths this repo happens to use* rather than the *class of file*.

- Files scanned: **1,417 tracked** | history: **193 commits, all refs** | real secrets: **0**
- `.env` tracked: **0** ✅ | key files tracked: **0** ✅ | private keys/certs: **0** ✅

#### MEDIUM

**M1: The root `.gitignore` has no generic env or key patterns.** Ignores are enumerated by **exact
name** (`.env.prod`, `.vapid-keys.txt`) rather than by pattern. `git check-ignore` confirms these are
**committable today**: `.env`, `.env.local`, `.env.production`, `private.pem`, `server.key`, `cert.p12`,
`id_rsa`, `docker/nginx/privkey.pem`.

The two app-level ignore files cover their own subtrees well — `apps/web/.gitignore` has `.env*` with an
`!.env.example` allowlist plus `*.pem`. **The exposure is the repo root, `docker/`, and `scripts/` —
precisely where production material lands.** One `git add -A` on a VPS checkout commits `.env.prod`
(APP_KEY, DB root password, SMTP, VAPID private key, three OAuth client secrets). **This is the single
realistic path from "clean repo" to "full compromise" here.**

#### LOW

- **L1** `.env.prod` is ignored by exact name, so `.env.prod.bak`, `.save`, `~` and `.swp` all leak
  through — **and `.bak`/`.save` copies are exactly what hand-editing on a VPS produces.**
- **L2** The VAPID private key is written to `.vapid-keys.txt` (mode 600, gitignored) and **deletion is
  left to a printed instruction the operator must read and act on.** The script should splice the values
  and delete the file itself, or never touch disk.
- **L3** No automated secret scanning in CI. The repo is clean today; **given M1, a push-time scanner is
  the compensating control.**
- **L4** Test fixtures and CI service passwords — **verified fake, no action.** Stubs like
  `sk-ant-<3 chars>` are structurally invalid (real keys are 100+ chars) and too short to trip
  `sk-[A-Za-z0-9]{20,}` detectors, and the CI MySQL password is on an ephemeral runner-local container.

#### .gitignore analysis — evaluated with `git check-ignore`, not by reading

**Covered correctly:** `apps/api/.env` and every `apps/web/.env*` except the example; the Laravel OAuth
key via `/storage/*.key`; **`backups/` with a genuinely good inline comment explaining that dumps
contain live PII and encrypted secrets** (and it matches the script's default output path); all 11
nested Laravel `storage/`+`bootstrap/cache/` sentinels intact; `*.sqlite*` so the dev DB can't be
committed. `apps/web/.next/` exists on disk with **0 files tracked.**

**Gaps:** no root `.env*` glob; no `*.pem`/`*.key`/`*.p12`/`id_rsa*` anywhere at root, leaving `docker/`
uncovered; `apps/api` scopes keys to `/storage/*.key` only; no `*.sql`/`*.dump` pattern, so a dump
written outside `backups/` (the script supports `--out`, and operators improvise) is committable.

#### What Was Done Well

- **Zero secrets across the entire 193-commit history**, not just HEAD.
- **Every `.env.example` value is blank or an obvious `change-me`** — all 22 secret-bearing keys ship
  empty, **with generation commands in comments instead of sample values.**
- **Secrets are generated, never authored** — `deploy-vps.sh` mints DB, Redis, Reverb and APP_KEY from
  `/dev/urandom` at deploy time, so **there is no committed default to forget to change.**
- **Least-privilege secret distribution in compose**, with the reasoning in a comment; every value is an
  interpolation, **not one literal.**
- **TLS material never enters the repo** — certs live only in named Docker volumes, mounted `:ro`, and
  the nginx config references container paths with a placeholder domain.
- **Password hygiene in shell scripts** — `MYSQL_PWD` with the comment "avoids the password appearing in
  the container's process list", credentials read at runtime, hard-fail on empty rather than defaulting.
- **No secrets in CI** — all three jobs regenerate `APP_KEY`, and `permissions: contents: read` is pinned
  with the rationale in a comment.
- **Test fixtures use self-evidently fake, structurally-invalid stand-ins throughout** — no copy-pasted
  real values, **which is where most codebases leak.**

---

---

# Appendix: Delta vs the 2026-08-03 Audit

The prior audit (`production-readiness-2026-08-03T22:25:16.md`, commit `6718601`, committed in
`8a0c933`) recorded **13 critical blockers**. This appendix tracks each against the current tree.

**Method note:** this audit did **not** read the prior report during its run — it used
`docs/PRODUCTION-READINESS-PLAN.md` (derived from it) to seed verification targets for five specific
items. The two runs are therefore close to independent, which is what makes the convergences
meaningful.

## Headline comparison

| | 2026-08-03 @ `6718601` | 2026-08-07 @ `c496f2d` |
|---|---|---|
| Score | **199.5/430 (46.4%)** | **185/410 (45.1%)** |
| Dimensions | 43 claimed complete | 41 of 42 applicable |
| Findings | 13 C · 69 H · 103 M · 98 L = **283** | 38 C · 157 H · 205 M · 159 L = **559** |
| Standards loaded | `php.md`, `typescript.md`, `frontend.md`, `database.md`, `sre.md` | **`sre.md` only** |
| `devops.md` | 404 | 404 (same, 5 days later — a persistent repo gap) |

**The near-identical score does not mean nothing improved.** Six of thirteen blockers are genuinely
fixed. The flat number is explained by two things that have nothing to do with code quality:

1. **This audit found ~2× the findings (559 vs 283)** at greater depth per dimension — more findings
   at the same code quality mechanically lowers a deduction-informed score.
2. **Different scoring calibration.** The prior run used partial-point deductions (fractional scores
   like `64.75/110`); this run used the qualitative band table with integer scores. Neither is wrong;
   they are not directly comparable.

**Do not read 46.4% → 45.1% as a regression.** On the evidence, the codebase is meaningfully safer
than it was on 2026-08-03 — but its *audited surface* is also much better understood.

## Blocker-by-blocker

| # | Prior blocker | Commit | Status now | Evidence |
|---|---|---|:---:|---|
| CB-1 | Account pre-hijacking via unverified email + OAuth auto-link | — | ❌ **NOT FIXED** | `AuthService.php:51,62-63` verified unchanged. Now **regression-protected** by `SocialAuthTest.php:44-58`. → this audit's **CB-2** |
| CB-2 | Sanctum tokens never expire, no revocation | `1b076f6` | ✅ **FIXED** | Global guard check + per-row `expires_at` + scheduled pruning + indexed column + test coverage. **Verified complete.** |
| CB-3 | Unrestricted upload — product deliverable | `b42ed16` | ✅ **FIXED** | `mimes:` allow-list + `max:`; `config/media.php` documents *why* `zip` is allowed and `svg` is not |
| CB-4 | Unrestricted upload — course attachment | `b42ed16` | ✅ **FIXED** | **Better than the plan implied — the commit covered both paths, not just the one it named** |
| CB-5 | No graceful shutdown; deploys SIGKILL in-flight jobs | `5ff25b1` | ⚠️ **REGRESSED** | See below — the fix is net-negative |
| CB-6 | Buyers charged twice for one entitlement | `c9ce6b4` | ⚠️ **PARTIAL** | Sequential case closed; **three paths remain** (bumps unchecked, stale-tab, duplicate `pf_payment_id`). → **CB-3** |
| CB-7 | N+1 on the main feed | — | ❌ **NOT FIXED** | **Exactly one line** of the prescribed fix landed. `SafetyService::viewerBlocked()` still bypasses the memoised cache 12 lines above it. No `ViewerRelationships` helper, no `preventLazyLoading` |
| CB-8 | Migration `down()` destroys encrypted secrets | — | ❌ **NOT FIXED, and worse than recorded** | Confirmed — **plus two more migrations with the identical defect the plan never mentioned**, one of which orphans the entire ESD programme tree |
| CB-9 | PayFast ITN silently drops confirmed payments | `ff439dc` | ✅ **FIXED** | `PaymentGatewayUnavailable` → 503 → redelivery. **Verified correct and complete.** Repeatedly cited by this audit as the reference implementation |
| CB-10 | Service worker serves one user's private DMs to the next | `6f538d4` | ⚠️ **PARTIAL — incomplete by design** | See below. → this audit's **top blocker, CB-1** |
| CB-11 | No backups exist anywhere | `2df6f22` | ✅ **FIXED** | Backup + restore scripts with **integrity verification before pruning** — genuinely good. Residual: never scheduled, never off-box, unencrypted (Dim 26 H6, Dim 41 H1) |
| CB-12 | Redis is an unguarded SPOF | — | ❌ **NOT FIXED** | Confirmed, and extended: **the `failover` cache and queue stores are already defined in config and wired to nothing**. → **CB-5** |
| CB-13 | PayFast receipts permanently lost on queue failure | `ff439dc` | ✅ **FIXED** | `receipts_sent_at` marker + `shop:reconcile-orders` replay, with 14 tests. **Verified.** |

**Tally: 6 fixed · 2 partial · 1 regressed · 4 untouched.**

## The two that need care

### CB-5 — the shutdown fix is net-negative

`5ff25b1` added a correct budget chain (`150s > 120s`, `retry_after 660 > timeout 600`) with the
invariants documented inline. But it also added `stopasgroup=true`, which makes supervisord signal the
**whole process group at t=0** — so ffmpeg dies immediately and the 120s budget never applies to it.
`ProcessVideoUpload.php:47-53` then catches the resulting throw, logs a **warning**, and marks the
media `STATUS_READY`.

**Before the fix:** jobs were SIGKILLed and, having never been acked, would be redelivered and retried.
**After the fix:** the job is **acked successful**, so it is never retried and never reaches
`failed_jobs` — and the user receives a silently corrupted file marked READY.

**The failure mode changed from loud-and-recoverable to silent-and-permanent.** This is the one item
where the remediation made things worse, and it is worth saying plainly.

### CB-10 — the service-worker fix is incomplete *by documented design*

`6f538d4` correctly closed the hole the prior audit named: `defaultCache`'s broad `"apis"` bucket.
Its 18-line comment diagnoses the mechanism precisely and completely.

**But the same commit deliberately exempted three endpoints** — `/api/v1/me`, `/api/v1/feeds/*`,
`/api/v1/notifications` — stating they are *"deliberately cached for offline use"* and win by
first-match. Those are the **most** sensitive endpoints in the app: identity plus every profile the
account owns, private and followers-only posts, and private activity. The guard is also
`sameOrigin`-only, so `defaultCache`'s cross-origin catch-all re-opens the class the moment the API
moves to a subdomain.

The prior audit's blocker was therefore **narrowed, not closed** — and the residue is this audit's
top finding.

## What this audit adds that the prior one did not

Beyond deeper coverage, findings with no counterpart in the 2026-08-03 report:

- **`composer.json` declared `"license": "MIT"`** over the proprietary API (fixed this session, `e66bbe9`)
- **`deploy-vps.sh` still pinned to the stale feature branch** while `update-vps.sh` was corrected (fixed, `f5cf19c`)
- **Realtime is broken in production two independent ways** — the missing `NEXT_PUBLIC_REVERB_APP_KEY`
  build arg *and* a Reverb port/vhost mismatch, each individually sufficient
- **The maintenance banner is dead code** — response-shape mismatch, so the only degradation-announcement
  channel can never fire
- **Guests are redirected to `/explore`, which calls two unrouted endpoints** and renders permanently empty
- **The CI job guard + push branch filter** leave branches outside `main`/`claude/**` untested while reporting green
- **`Media::STATUS_FAILED` is declared and never assigned**, so a poison scheduled post writes ~4,320
  `failed_jobs` rows/day forever
- **Inline throttles share one bucket per identity** — a payment ITN can be 429'd by SEO crawl traffic
- **Encrypted settings are cached to Redis in plaintext**, defeating the `EncryptedJson` cast

## What the prior audit did better

Recorded for fairness, and because it bears on how much weight this report should carry:

1. **It loaded five standards; this run loaded one.** `php.md`, `typescript.md`, `frontend.md` and
   `database.md` were available to it and not to this run. **Several dimensions this audit judged
   against "intent" had a real standard the previous run could cite.** That is a genuine limitation here.
2. **It ran adversarial verification.** Three hypotheses were *deliberately planted* in explorer prompts
   and **disproven** (root ffmpeg worker, DB/Redis published in prod, CI not running on the branch), and
   three explorer findings were **rejected or downgraded** on verification. This audit verified its
   headline claims directly but did not plant falsifiable hypotheses.
3. **Its framing caveat is better than this one's and is worth restating**: *"46.4% substantially
   understates this codebase. A large share of the deducted points come from conformance with the Bee
   standards — a third-party convention set this project never adopted. The genuine defects are
   concentrated and fixable; the conformance gaps are a choice, not a fault."* **That applies equally
   to 45.1%.**
4. **It reconciled duplicate findings across dimensions rather than double-counting.** This audit records
   cross-dimension convergence as corroboration but does not de-duplicate the totals — so **559 counts
   some issues more than once**, and is not directly comparable to 283 on that basis either.

---
