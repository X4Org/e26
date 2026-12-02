# 06 — Cutover on the Official Site

Status: ready-for-human
Type: HITL

## Parent

`.scratch/eat-26-skin/spec.md`

## What to build

Human cutover, not a code slice. Trial eat-26-skin on a cloned page with `[eat_26]` (deactivate the old Plugin if shortcodes would collide; the live embed page must keep working). Confirm a Screening appears in eat-26-skin’s Admin Console. Then keep the new page, deactivate the embed page, and deactivate the old Plugin. Do not delete old pages or files. Do not shut down the Hosted App.

## Acceptance criteria

- [ ] A cloned page with eat-26-skin shortcodes can complete EAT-26 and EAT-40 while the live embed page still serves Hosted App traffic
- [ ] Trial rows are visible in eat-26-skin’s Admin Console (shared tables)
- [ ] After Cutover, Respondents use the eat-26-skin page; the embed page is deactivated
- [ ] The old Plugin is deactivated; its files and old pages may remain
- [ ] The Hosted App is still running for other sites
- [ ] No data migration from Hosted App Postgres is required

## Blocked by

- `.scratch/eat-26-skin/issues/04-eat-40-skin-and-admin.md`
- `.scratch/eat-26-skin/issues/05-permission-requests.md`
