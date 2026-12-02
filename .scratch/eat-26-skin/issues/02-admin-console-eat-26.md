# 02 — Admin Console lists EAT-26 Summaries and CSV

Status: ready-for-agent
Implemented: 2026-09-13
Type: AFK

## Parent

`.scratch/eat-26-skin/spec.md`

## What to build

eat-26-skin’s Admin Console: a manage-options menu, distinct from the old Plugin’s menu, that lists EAT-26 Summaries joined to Item Answers the way the old console did (sort, 20 per page, next/previous) and exports a year-filtered CSV. Queries are parameterized. No Hosted App dashboard, no mysql_* helpers, no leftover database credentials.

## Acceptance criteria

- [x] A manage-options user can open eat-26-skin’s Admin Console; anonymous users cannot
- [x] After an EAT-26 Screening from issue 01, that Summary appears in the list with Item Answers
- [x] Click-to-sort, 20 rows per page, and next/previous work
- [x] Year-filtered CSV download contains the current EAT-26 listing’s fields
- [x] Sort/filter/export cannot concatenate arbitrary SQL; no mysql_* or hardcoded DB credentials ship in eat-26-skin
- [x] Tests assert the console read model (or authenticated admin-ajax) sees the row inserted by the submit seam

## Blocked by

- `.scratch/eat-26-skin/issues/01-eat-26-screening-save.md`

## Comments

Implemented 2026-09-13. Read model is `Eat26Skin\AdminQuery`. WP menu slug `eat-26-skin-results`. Tests: `tests/AdminConsoleTest.php`.
