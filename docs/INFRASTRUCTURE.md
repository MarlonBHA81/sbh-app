# Infrastructure Reference

A portable description of how this application is built, deployed, and run in
production. Written so the same architecture can be reused for another
application — every section notes *what the piece does* and *what you'd swap*.

> Snapshot of the live stack as of this document's date. Source of truth is the
> repo: `docker-compose.prod.yml`, `apps/*/Dockerfile`, `docker/nginx/prod.conf`,
> `apps/api/docker/supervisord.conf`, and `scripts/*.sh`.

---

## 1. Shape of the system

A **pnpm monorepo** with two applications behind one domain:

| Path | What it is | Runtime |
|---|---|---|
| `apps/api` | Laravel 12 REST API + admin + websockets | PHP 8.3 (fpm) |
| `apps/web` | Next.js (App Router) PWA front-end | Node 22 (standalone) |

Everything runs as **Docker containers on a single VPS**, orchestrated by one
`docker-compose.prod.yml`. There is no managed cloud (no RDS, no Vercel, no S3 by
default) — it is a self-contained box you own.

```
                              Internet
                                 │  443 / 80 / 8080
                        ┌────────▼────────┐
                        │   nginx (TLS)   │  reverse proxy + static media
                        └───┬────────┬────┘
            /api /admin ... │        │ everything else
                ┌───────────▼──┐  ┌──▼──────────────┐
                │  api (php)   │  │  web (Next.js)  │
                │  php-fpm     │  │  node server    │
                │  queue ×2    │  └─────────────────┘
                │  scheduler   │
                │  reverb (ws) │
                └──┬───────┬───┘
                   │       │
             ┌─────▼─┐  ┌──▼────┐
             │ mysql │  │ redis │
             └───────┘  └───────┘
```

---

## 2. Containers (production)

Defined in `docker-compose.prod.yml`. Six services, one replica each.

| Service | Image | Role | Ports |
|---|---|---|---|
| `mysql` | `mysql:8.0` | Primary datastore | internal only |
| `redis` | `redis:7-alpine` | Cache, queue, session store | internal only |
| `api` | built from `apps/api/Dockerfile` (target `prod`) | PHP app — see §3 | exposes 9000 (fpm), 8080 (reverb) |
| `web` | built from `apps/web/Dockerfile` | Next.js standalone server | exposes 3000 |
| `nginx` | `nginx:1.27-alpine` | TLS termination, routing, static media | 80, 443, 8080 |
| `certbot` | `certbot/certbot` | Auto-renews Let's Encrypt certs every 12h | — |

**Persistence** is in named volumes: `mysql-data`, `redis-data`,
`media-storage` (user uploads), `certbot-certs`, `certbot-www`. These survive
rebuilds; the containers themselves are disposable.

**Graceful shutdown** matters because of media transcoding: `api` has
`stop_grace_period: 150s` so in-flight ffmpeg jobs drain instead of being killed
mid-run on every deploy.

---

## 3. The `api` container is multi-process

Unlike a typical "one process per container" setup, the `api` image runs
**supervisord** with four long-running programs (`apps/api/docker/supervisord.conf`):

| Program | Command | Count | Purpose |
|---|---|---|---|
| `php-fpm` | `php-fpm` | pool | Serves HTTP/API requests via FastCGI |
| `queue` | `artisan queue:work --timeout=600 --max-time=3600` | **2** | Background jobs (media transcode, push, email) |
| `scheduler` | `artisan schedule:work` | 1 | Cron-style scheduled tasks |
| `reverb` | `artisan reverb:start` | 1 | WebSocket server (real-time broadcast) on :8080 |

Queue workers spawn `ffmpeg` as a child; `stopasgroup/killasgroup` ensure the
child dies with the worker so a killed deploy doesn't orphan CPU-bound ffmpeg.

> **To reuse:** if the other app has no media/real-time needs, drop `queue` count
> to 1 and remove `reverb`. If it's heavier, this is where you scale workers.

---

## 4. Request routing (nginx)

`docker/nginx/prod.conf`. TLS 1.2/1.3, HTTP/2, HSTS + security headers, 25 MB
upload cap. Routing:

- `/.well-known/acme-challenge/` → certbot webroot (cert issuance)
- `^/storage/` → served **directly from the media volume** (7-day immutable cache)
- `^/(api|broadcasting|sanctum|admin|livewire|vendor|up|js|css|fonts)` → `api:9000` (php-fpm)
- everything else → `web:3000` (Next.js)
- `:8080` (separate TLS server block) → `api:8080` (Reverb websockets, `wss://`)

The domain is templated in at deploy time from `APP_URL` (see §6), so the
committed file ships with `example.com` as a placeholder.

---

## 5. Data, state, and secrets

- **Database:** MySQL 8. Note: migrations that widen encrypted columns are *not*
  cleanly reversible, so `migrate:rollback` is **not** a backup strategy — take a
  DB dump first (the deploy script does this automatically).
- **Cache / Queue / Session:** all Redis (`CACHE_STORE`, `QUEUE_CONNECTION`,
  `SESSION_DRIVER` = `redis`). Redis requires a password in new deploys.
- **Auth:** Laravel Sanctum, **stateful cookie** auth (SPA-style), not bearer
  tokens — `SANCTUM_STATEFUL_DOMAINS` + `SESSION_DOMAIN` must match the domain.
- **Media storage:** `FILESYSTEM_DISK=local` by default (files on the
  `media-storage` volume). **S3/R2 is supported by config** — switch the disk and
  credentials to move media off-box (recommended at scale; see §8).
- **Secrets** live in `.env.prod` on the server (never committed). Template:
  `.env.prod.example`. Includes APP_KEY, DB creds, Redis password, Reverb
  app id/key/secret, SMTP, social-login OAuth, and VAPID web-push keys.

---

## 6. Deploy & operations (scripts)

All operational flows are shell scripts in `scripts/`, run on the server from the
cloned repo directory:

| Script | What it does |
|---|---|
| `deploy-vps.sh` | First-time bring-up: generates secrets, issues certs, builds, migrates, seeds |
| `update-vps.sh` | Routine deploy: re-templates nginx domain, `git pull`, rebuild, **DB backup**, `migrate --force`, refresh caches. `--branch <name>` to pick branch, `--reseed` to wipe+reseed demo data |
| `backup-vps.sh` | `mysqldump` (gzip, integrity-checked) + media tarball; prunes to newest N; `--db-only`, `--keep`, `--out` |
| `restore-vps.sh` | Restore from a DB dump and/or media archive |

**Deploy model:** git-pull-and-rebuild on the box. No CI/CD pipeline, no image
registry — the server builds its own images. A deploy is `./scripts/update-vps.sh`.

**Backups are on-box by default** — they protect against a bad migration, *not*
against losing the VPS. Copy `backups/` off-box (rsync/rclone/S3) for real DR.

**Build performance:** PHP uses OpCache + JIT (`docker/opcache.ini`:
192 MB opcache, 64 MB JIT, `validate_timestamps=0` so code is read once at boot).
Next.js ships as a standalone server (minimal node_modules baked in).

---

## 7. What it costs to run

- **1 VPS** (all six containers co-located). No per-service cloud bills.
- **Domain + Let's Encrypt** (TLS is free, auto-renewed).
- Optional: SMTP provider, S3/R2 bucket, push infrastructure — all pluggable via
  `.env.prod`, none required to run.

See `COST-AUDIT.md` for the detailed cost breakdown.

---

## 8. Scaling notes (read before reusing at higher load)

This architecture is a **single-box, vertically-scaled** design. It is simple and
cheap, with three things to watch as concurrency grows:

1. **php-fpm pool size is the throughput ceiling.** The pool is rendered at
   container start from `PHP_FPM_*` env (`apps/api/docker/entrypoint.sh`),
   defaulting to `pm.max_children=24` (≈24 concurrent API requests, sized for an
   ~8 GB box). Tune it to the VPS in `.env.prod` — 4 GB → ~10, 16 GB → ~48 —
   and restart; no rebuild. (Historically this shipped as the stock php-fpm
   default of `max_children=5`, which capped the whole app at ~5 concurrent
   requests regardless of host size.) Budget ~30–80 MB RAM per child.
2. **RAM is the binding resource**, not CPU. MySQL + a real php-fpm pool +
   Next.js + Reverb want ~8 GB to be comfortable; 4 GB is tight.
3. **Media is served from local disk.** At scale, move `FILESYSTEM_DISK` to
   S3/R2 + a CDN so the VPS isn't streaming every video and backups stay small.

Beyond one box, the next step is to split `mysql`/`redis` onto managed services
and run multiple `api`/`web` replicas behind the proxy — the stateless app
containers already support it (state is all in MySQL/Redis/volume).
