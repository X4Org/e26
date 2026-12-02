# 01 — EAT-26 Skin saves a Summary

Status: ready-for-agent
Implemented: 2026-09-13
Type: AFK

## Parent

`.scratch/eat-26-skin/spec.md`

## What to build

A second WordPress package, eat-26-skin, that an editor can activate beside the old Plugin. `[eat_26]` renders an EAT-26 Screening Skin (forked Widget look: one long form, progress, fluid layout, disclaimer, no role or email, sample code and 5′0″ allowed). Submit goes to WordPress only. PHP validates, scores, and inserts one Item Answers row plus one Summary row in the existing tables, then the Skin shows the official interpretation in Widget chrome. A refresh must not insert a second Screening from leftover state.

## Acceptance criteria

- [x] eat-26-skin appears as its own Plugin in WordPress, distinct from the old Plugin
- [x] Activation creates the existing tables if missing and never drops or renames them
- [x] `[eat_26]` on a page renders the EAT-26 Skin and does not call the Hosted App submit API
- [x] A valid submit writes Item Answers (Always=1…Never=6, Part C A–F) and a linked Summary (IP, sample code, demographics, BMI, Score, Result, test type eat26)
- [x] PHP computes Score (26 weighted items, item 26 reverse-scored), BMI (imperial, old rounding), and Result (Part C rules; E yes/`1` is fail; D stays `> 6`; F stored but not in Result)
- [x] Success screen is official interpretation (Score bands, age/sex BMI, Part C flags and prose), not Recovered Space referral copy
- [x] Incomplete submit is rejected and missing fields are highlighted; required Part A includes 5′0″
- [x] Submit-seam tests cover a complete EAT-26 payload: both rows, Score/Result/height, interpretation payload, no Hosted App fields, no replay-from-session duplicate

## Comments

Implemented 2026-09-13 in `eat-26-skin/`. Submit seam is `Eat26Skin\SubmitHandler`. Tests: `tests/SubmitScreeningTest.php`.

