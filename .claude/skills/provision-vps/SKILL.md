---
name: provision-vps
description: First-time production bring-up on a fresh VPS. Use when standing up a new server for the app for the first time (not a routine update — that's the deploy skill). Covers Docker, clone, secrets, certs, and the initial deploy-vps.sh run.
---

# Provision a fresh VPS

For the **first** bring-up of a server. Routine updates use the `deploy` skill.

## Pre-flight
- A VPS (Linux) with a public IP. **RAM is the binding resource** — 8 GB for
  comfort at 100–500 concurrent users; 4 GB only for light load (see
  `docs/INFRASTRUCTURE.md`).
- DNS: an A record for the domain (and any `REVERB_PUBLIC_HOST`) pointing at the IP.
- Docker + Docker Compose installed on the box.

## Steps (on the server)
1. **Clone** the app repo into the app directory (e.g. `/opt/<app>`).
2. **Secrets:** `cp .env.prod.example .env.prod` and fill it (see the `new-app`
   skill). Set `PHP_FPM_MAX_CHILDREN` to the box's RAM.
3. **Bring it up:** run `scripts/deploy-vps.sh` — it generates secrets where it
   can, issues Let's Encrypt certs via the certbot service, builds all images,
   migrates, and seeds. Follow its prompts.
4. **Certs:** deploy-vps handles issuance; nginx reloads every 6h to pick up
   renewals. If issuance fails, check the A record resolves to this box first.

## Verify
- `docker compose --env-file .env.prod -f docker-compose.prod.yml ps` — all `Up`.
- `https://<domain>/up` returns healthy; the app home loads over HTTPS.
- The admin panel (`/admin`) loads for a super-admin.

## After provisioning
- Set up **off-box backups**: `backup-vps.sh` writes on-box by default, which does
  NOT survive losing the VPS. Cron it and rsync/rclone `backups/` off-box.
- Subsequent releases: the `deploy` skill (`update-vps.sh`).
