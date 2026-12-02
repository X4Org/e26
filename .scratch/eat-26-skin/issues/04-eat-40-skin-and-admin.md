# 04 — EAT-40 Skin, save, and Admin tab

Status: ready-for-agent
Implemented: 2026-09-13
Type: AFK

## Parent

`.scratch/eat-26-skin/spec.md`

## What to build

The same Skin script, configured for EAT-40: `[eat_40]` renders 40 Part B items plus Part A/C, male respondents skip/auto-fill the menstrual item, submit writes EAT-40 Item Answers and a Summary with test type eat40, Score is the sum of all 40 weighted items, activation looks for the real EAT-40 table name, and the Admin Console gains an EAT-40 tab with the same list/CSV behavior.

## Acceptance criteria

- [x] `[eat_40]` renders the EAT-40 Skin in the same visual language as EAT-26
- [x] Male sex disables and auto-fills the menstrual item so the Screening can complete
- [x] Valid submit writes `eat_eat40_result` Item Answers and a linked Summary (`test_type` eat40)
- [x] PHP Score sums all 40 Part B weights; interpretation uses EAT-40 Score bands
- [x] Activation checks/creates `eat_eat40_result` (not a plural mismatch) and never drops it
- [x] Admin Console EAT-40 tab lists those rows and can year-export CSV
- [x] Submit-seam tests cover a complete EAT-40 payload including 40-item Score and the menstrual case

## Blocked by

- `.scratch/eat-26-skin/issues/01-eat-26-screening-save.md`
- `.scratch/eat-26-skin/issues/02-admin-console-eat-26.md`

## Comments

Implemented 2026-09-13. Tests: `tests/Eat40SubmitTest.php`.
