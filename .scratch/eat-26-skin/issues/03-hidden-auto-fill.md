# 03 — Hidden auto-fill writes a real Screening

Status: ready-for-agent
Implemented: 2026-09-13
Type: AFK

## Parent

`.scratch/eat-26-skin/spec.md`

## What to build

The Skin’s hidden auto-fill control fills Part A/B/C with random valid answers. Using it submits through the same WordPress path as a Respondent: Item Answers + Summary in the PHP tables, visible in the Admin Console. It must not call the Hosted App.

## Acceptance criteria

- [x] A hidden control on the EAT-26 Skin fills a complete valid Screening
- [x] Submitting that filled form inserts Item Answers + Summary like any other Screening
- [x] The new row is visible in eat-26-skin’s Admin Console
- [x] Auto-fill never posts to the Hosted App
- [x] A test (or submit-seam fixture driven by the same fill rules) proves a filled payload persists

## Blocked by

- `.scratch/eat-26-skin/issues/01-eat-26-screening-save.md`
- `.scratch/eat-26-skin/issues/02-admin-console-eat-26.md`

## Comments

Implemented 2026-09-13. Hidden control in `assets/skin.js` (revealed with `?eat26_fill=1`). PHP fill rules: `Eat26Skin\AutoFill`. Tests: `tests/AutoFillTest.php`.
