---
name: release
description: Cut a release — update the changelog and version marker in the project's format. Use when asked to bump the version, record a release, or prepare release notes before deploying. Keeps the changelog and any footer/version marker in step.
---

# Cut a release

Releases are recorded in `apps/api/CHANGELOG.md` (a workflow,
`.github/workflows/update-changelog.yml`, assists in keeping it current). If the
app also surfaces a version in a super-admin footer, bump that marker too so the
deployed version is visible in-product.

## Steps
1. **Decide the version** — semver. Patch for fixes, minor for features, major for
   breaking changes.
2. **Changelog** — add a dated entry at the top of `apps/api/CHANGELOG.md`:
   ```markdown
   ## <version> — <YYYY-MM-DD>
   - <user-facing summary of what changed>
   ```
   Write user-facing lines (what changed for members/admins), not raw commit subjects.
3. **Version marker** — if a version config / footer marker exists for the
   super-admin panel, bump it to the same number so the footer shows the live
   version after deploy.
4. **Commit** on the feature branch with the standard trailers, open/merge the PR,
   then run the `deploy` skill.

## Conventions
- The footer/changelog version is the **deploy-landed signal** — after
  `update-vps.sh`, confirm the new version shows.
- Keep one source of truth for the number; don't let the changelog and the footer
  marker drift.
