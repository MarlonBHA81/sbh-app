# SBH Community App: project notes

## Environments (decided by the owner, 2 January 2027)

| Site | Role | Vercel project |
|---|---|---|
| `demo.storyadvantage.co.za` | **Staging.** Try designs and features here first. | `sbh-app-2ng1` |
| `sbhapp.getstoryadvantage.com` | **Live app** (the real product; not launched yet). | `sbh-app` |

**Release flow:** make the change, put it on the demo, let the owner review it
there, and move it to the live app only after the owner approves.

**Not yet enforced:** as of 2 January 2027 both Vercel projects deploy from
`main`, so a merge to `main` updates the demo *and* the live app at once. Until
they are split, do not merge unreviewed changes to `main`.

**To confirm:** where each site's API and database run, and whether the two sites
share them. If shared, a change made on the demo affects live data.

Older docs describe a VPS at `/opt/sbh-app`. The web app now runs on Vercel, and
the repo has a 20i shared-hosting template for the API
(`apps/api/.env.20i.example`), so check before giving VPS deploy steps.
