---
name: new-app
description: Scaffold a new application from this platform template. Use when starting a brand-new app on this stack (not a feature in the existing one) — setting its name, domain, bundle id, and secrets so it is deployable. Assumes the template-per-app model.
---

# Start a new app from the template

The platform uses a **template-per-app** model: each app is its own repo created
from the `platform-starter` template (the stripped-down version of this stack).
This skill is the procedure to make a fresh copy deployable.

> If `platform-starter` does not exist yet, this repo *is* the template —
> see `docs/PLATFORM-STANDARDIZATION.md` Phase 1.

## 1. Create the repo
*Use the GitHub template* → new repo under the org. Clone it.

## 2. Identity
- App name: `APP_NAME` in `.env.prod.example` → `.env.prod`, and the web
  manifest / titles.
- Domain: set `APP_URL`, `FRONTEND_URL`, `SANCTUM_STATEFUL_DOMAINS`,
  `SESSION_DOMAIN`, `REVERB_PUBLIC_HOST` to the new domain.
- Mobile bundle id (if wrapping with Capacitor): `appId` in
  `apps/mobile/capacitor.config.ts` (reverse-DNS, e.g. `com.org.appname`).

## 3. Secrets (never commit)
Copy `.env.prod.example` → `.env.prod` and fill:
- `APP_KEY` (`php artisan key:generate --show`), DB + Redis passwords,
  Reverb app id/key/secret, VAPID keys (`php artisan webpush:vapid`),
  SMTP, any social-login OAuth.
- `deploy-vps.sh` generates several of these on first run — prefer it over
  hand-filling where it does.

## 4. Size the box
Set `PHP_FPM_MAX_CHILDREN` in `.env.prod` to the VPS RAM (4 GB → ~10,
8 GB → 24, 16 GB → ~48). See `docs/INFRASTRUCTURE.md`.

## 5. First deploy
Run the `provision-vps` skill on a fresh server, then the `deploy` skill for
subsequent updates.

## 6. Strip/replace product content
Remove the template's demo models/seeders/copy and build the new app's domain.
Horizontal capabilities (feature flags, 2FA, drivers) come from the shared
libraries once Phase 2 exists; until then they're in-repo.
