# Platform skills

Claude Code skills that encode this stack's repeatable workflows. They are
**project skills** — any Claude Code session opened in this repo (or in an app
made from this template) discovers them automatically, so the conventions travel
with the code.

| Skill | Use it when you want to… |
|---|---|
| `deploy` | Ship to production (backup → update-vps.sh → migrate → verify) |
| `release` | Cut a release: changelog + version marker |
| `add-feature-flag` | Put a feature behind a super-admin toggle, end to end |
| `add-driver` | Integrate an external capability as a swappable Null/real driver |
| `new-app` | Scaffold a new app from this template |
| `provision-vps` | Stand up a fresh production server the first time |

See `docs/PLATFORM-STANDARDIZATION.md` for how these fit the wider plan (template
repo, shared packages, golden image). `hallmark/` is an unrelated bundled design
skill, not part of this set.

> Promotion path: once there are 2+ apps, these can be lifted into a shared
> Claude Code **plugin** (published to an internal marketplace) so updates ship
> without re-copying. Until then they live here and travel via the template.
