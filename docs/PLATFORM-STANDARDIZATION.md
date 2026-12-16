# Platform Standardization Roadmap

Goal: stop re-deriving the stack. Turn what this app proved into a **repeatable
platform** so the next apps ship in hours, not weeks — with one chosen Git model:

> **Repo model: template per app.** Each new app is its own repository created
> from a shared template. Shared logic arrives via versioned libraries (not
> copy-paste) so a fix propagates instead of drifting across forks.

The work splits into four pieces, treated differently because they change at
different rates:

| Piece | What it is | Reuse mechanism | Needs a new repo? |
|---|---|---|---|
| 1. Skills | Claude Code skills encoding our workflows | Travel in the template's `.claude/skills/` | No — built here |
| 2. Template | The infra shell, stripped of product code | GitHub *template repository* | Yes |
| 3. Shared packages | The horizontal platform (flags, 2FA, drivers…) | Composer + npm libraries | Yes (1–2) |
| 4. Golden image + provisioning | Prebuilt base image + VPS bootstrap | Container registry + cloud-init | Registry only |

---

## Phase 0 — Skills (in progress, in this repo)

The repeatable operations, written as Claude Code skills under `.claude/skills/`.
Because skills live in the repo, they **copy into every app made from the
template** automatically — the fastest path to consistency.

Authored now:

| Skill | Encodes |
|---|---|
| `deploy` | Safe production deploy: backup → `update-vps.sh` → migrate → verify |
| `add-feature-flag` | Wire `config/features.php` + `Features::enabled()` + middleware + web `useFeature` |
| `add-driver` | The config-driven Null/real driver pattern + binding + tests |
| `release` | Changelog entry + version bump in our format |
| `new-app` | Start a new app from the template: rename, domain, bundle id, secrets |
| `provision-vps` | First-time server bring-up and pre-flight checklist |

These double as **living documentation** of our conventions (branch naming,
commit trailers, backup-before-migrate, the MySQL enum-widening gotcha,
php-fpm tuning), so they survive across apps and teammates.

---

## Phase 1 — Template repository  `platform-starter`

Create a **GitHub template repo**: this monorepo with product specifics removed,
leaving the skeleton that every app shares.

**Keep (the shell):**
- `apps/api` Laravel skeleton (auth, admin, health, versioning, feature-flag
  plumbing) · `apps/web` Next.js PWA skeleton · `apps/mobile` Capacitor preset
- `docker/`, `docker-compose.prod.yml`, both Dockerfiles, `entrypoint.sh`
- `scripts/` (deploy, update, backup, restore) · `.env.prod.example`
- `.claude/skills/` (Phase 0) · `docs/INFRASTRUCTURE.md`
- `.github/` CI (test api + web, build images, iOS mac-runner workflow)

**Strip (product):** domain models, seeders, product copy, CIPC/gamification
specifics — those either move to Phase 2 libraries or are app-specific.

**"New app" becomes:** *Use this template* → run the `new-app` skill → `deploy-vps.sh`.

---

## Phase 2 — Shared platform packages (the real leverage)

Extract horizontal capabilities so they're **installed and upgraded**, not copied:

- **`storyadvantage/laravel-platform`** (Composer, private Packagist/Git) —
  feature-flag registry + middleware, the Null/real driver binding pattern,
  2FA, verification contracts, gamification, virus-scanner contracts, health,
  versioning/changelog.
- **`@sbh/web-kit`** (private npm) — `auth-store`, `FeatureGate`/`useFeature`,
  Serwist/PWA config, bug-report FAB, shared UI primitives.
- **`@sbh/capacitor-shell`** — Capacitor config + native-detect hook + iOS CI.

> **Timing: do this AFTER app #2, not before.** Build app #2 from the template,
> watch what you copy verbatim, and extract *that*. Premature library extraction
> guesses the abstraction wrong. Two apps is enough signal; one is not.

With the template-per-app model, these libraries are the *only* thing preventing
drift — a security fix to 2FA ships as a version bump everywhere.

---

## Phase 3 — Golden image + provisioning

Two consistency/speed wins, independent of the above:

- **Base image** (`ghcr.io/.../php-base`): `php:8.3-fpm` + ffmpeg + all extensions
  + opcache, prebuilt and pushed. Each app's `api` Dockerfile starts `FROM` it →
  builds drop from minutes to seconds and are byte-identical.
- **VPS bootstrap** (cloud-init / one-shot script): install Docker, clone, run
  `deploy-vps.sh`. "New server" becomes one command instead of a checklist.

---

## Recommended execution order

1. **Phase 0 skills** — now, in this repo (immediate payoff, zero new infra).
2. **Phase 1 template** — before app #2 starts.
3. Build **app #2** from the template.
4. **Phase 2 libraries** — extract what app #2 proved repeats.
5. **Phase 3** — when build speed or server setup starts to cost time.

What's blocked on you: Phases 1–3 need new repos / a container registry
(the `storyadvantage` org on GitHub + GHCR, a private npm/Packagist). Phase 0
needs nothing — it ships in this branch.
