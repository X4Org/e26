# 05 — Permission Requests restyled, stored, and mailed

Status: ready-for-agent
Implemented: 2026-09-13
Type: AFK

## Parent

`.scratch/eat-26-skin/spec.md`

## What to build

The four Permission Request shortcodes render forms in the Skin’s visual language, store a row in the existing permission table with the old type values (EAT-26/EAT-40 × reproduce/link), email the copyright holder and the requester with the EAT-26 or EAT-40 citation as appropriate, reject header-injection content, and show those rows on an Admin Console permission tab.

## Acceptance criteria

- [x] All four shortcodes render and submit without new tag names
- [x] A successful request inserts `eat_permission` with the matching type
- [x] Mail is attempted to the copyright holder and the requester with the EAT-26 or EAT-40 citation as appropriate
- [x] Values containing `Content-Type:` are rejected
- [x] Forms use the Skin visual language, not the old table/CF7 look
- [x] Admin Console permission tab lists the new row
- [x] Tests cover reproduce vs link (at least one each) for store + mail attempt

## Blocked by

- `.scratch/eat-26-skin/issues/01-eat-26-screening-save.md`
- `.scratch/eat-26-skin/issues/02-admin-console-eat-26.md`

## Comments

Implemented 2026-09-13. Handler: `Eat26Skin\PermissionHandler`. Tests: `tests/PermissionRequestTest.php`.
