---
name: deploy
description: Deploy the app to production on the VPS. Use when asked to deploy, ship, release to prod, or push the live site after merging. Runs the safe sequence — backup, update-vps.sh, migrate, verify — and never pushes straight to main.
---

# Production deploy

This stack deploys by **git-pull-and-rebuild on the VPS**, driven by
`scripts/update-vps.sh`. There is no external CI/CD runner; the server builds its
own images. Deploys run **on the server**, from the cloned app directory.

## Before deploying
1. The change must already be **merged to `main`** (feature branches are never
   deployed directly). `update-vps.sh` defaults to `BRANCH="main"` on the server's
   copy — confirm with the user which branch is live if unsure.
2. Confirm there are no un-run, destructive migrations the user hasn't approved.

## The command (run on the VPS)
```bash
bash scripts/update-vps.sh
```
This does, in order: re-template the nginx domain from `APP_URL`, `git pull`,
rebuild + restart containers, **take a DB backup** (`backup-vps.sh --db-only`),
`php artisan migrate --force`, refresh caches, print `docker compose ps`.

- First deploy after a stale server branch may need `--branch main` once.
- `--reseed` WIPES data (full backup first) — only when the user explicitly asks.

## Verify the deploy landed
- `docker compose --env-file .env.prod -f docker-compose.prod.yml ps` — all services `Up`.
- Hit `https://<domain>/up` (Laravel health) and the app home.
- If a footer/version marker exists, confirm it shows the new version.
- "Nothing to migrate" is normal when a release has no schema change.

## Rules
- Never `git push` to `main` to deploy — merge via PR, then deploy.
- A DB backup is taken automatically pre-migration; don't skip it.
- Some migrations (e.g. encrypted-column widening) are **not** reversible, so
  `migrate:rollback` is not a recovery path — the backup is.
- On a bigger VPS, concurrency is tuned via `PHP_FPM_*` in `.env.prod`
  (see `docs/INFRASTRUCTURE.md`), applied on restart — no rebuild.
