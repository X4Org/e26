# eat-26-skin

Status: ready-for-agent

## Problem Statement

The Official Site currently shows Respondents a modern Widget by embedding the Hosted App, so Screening answers are stored off-site. The original WordPress Plugin still knows how to capture Item Answers and Summaries in the site database (and how to list and export them), but its public form looks dated and is no longer the live path. The site owner wants the Widget look on a WordPress page, with data captured the same way the old Plugin does, so they can stop depending on the embed without changing what a stored Screening is.

## Solution

Ship a second WordPress package, **eat-26-skin**, that the site owner installs beside the old Plugin. A cloned page loads the new Plugin. Respondents see the Widget Skin (forked from the Hosted App embed, including the hidden auto-fill). Submit goes to WordPress. PHP writes Item Answers and a Summary into the existing tables, scores with the official rules (including fixes for known accidents), and shows the official interpretation in Widget chrome. The Admin Console stays the old PHP results and CSV tool, hardened. Permission Requests stay. Live traffic stays on the embed page until Cutover: then that page is deactivated and the old Plugin is deactivated. Old pages and files do not have to be deleted. The Hosted App remains for everyone else.

## User Stories

1. As the site owner, I want a second Plugin named eat-26-skin that I can upload next to the old Plugin, so that I can trial the new UX without replacing the live embed page.
2. As the site owner, I want eat-26-skin to be obviously named in the WordPress plugins list, so that I can tell it apart from the old Plugin.
3. As the site owner, I want activation to create the four existing tables if they are missing and never drop or rename them, so that historical rows (if any) and the old Admin Console keep working.
4. As the site owner, I want eat-26-skin to use the same unprefixed table names as the old Plugin, so that a trial Screening appears in the same Admin Console as production rows would.
5. As a site editor, I want `[eat_26]` to render an EAT-26 Screening Skin, so that existing page conventions keep working after Cutover.
6. As a site editor, I want `[eat_40]` to render an EAT-40 Screening Skin, so that both instruments stay available.
7. As a site editor, I want the four Permission Request shortcodes to keep working (`permission_eat_26_reproduce`, `permission_eat_40_reproduce`, `permission_eat_26_link`, `permission_eat_40_link`), so that copyright pages do not need new shortcode names.
8. As the site owner, I want to put `[eat_26]` on a cloned test page while the live page still embeds the Hosted App, so that Respondents on the public Screening are unaffected during trial.
9. As the site owner, I want to deactivate the old Plugin while trialing eat-26-skin if both would register the same shortcodes, so that the test page has a single owner for `[eat_26]` / `[eat_40]`.
10. As the site owner, I want deactivating the old Plugin during trial not to break the live embed page, so that Hosted App traffic continues until Cutover.
11. As a Respondent, I want the EAT-26 Screening to look and move like the Hosted App Widget (one long form, progress, fluid/mobile layout, success chrome), so that the Official Site no longer feels like the 928px table form.
12. As a Respondent, I want the EAT-40 Screening to use that same Skin with the EAT-40 Part B items, so that the two instruments do not look like different products.
13. As a Respondent, I want the Skin to break out of the old fixed table width and be usable on a phone, so that I can complete a Screening on a small screen.
14. As a Respondent, I want Part A to collect birth date, sex (male/female), height in feet and inches (including 0 inches), current / highest / lowest adult / ideal weight, and optional sample code, so that the Summary matches what the old Plugin stored.
15. As a Respondent, I do not want to pick a Hosted App role or enter an email, so that the form only asks for fields the Summary can store.
16. As a Respondent, I want Part B Likert items (Always through Never) for all 26 or 40 questions, so that Item Answers are complete.
17. As a Respondent on EAT-40, I want the menstrual item disabled and auto-filled when sex is male, so that I can finish the Screening the way the old Plugin allowed.
18. As a Respondent, I want Part C items A–F with the same prompts and scales as the old Plugin, so that behavioral Item Answers stay comparable.
19. As a Respondent, I want validation to block submit until every required field is answered and to highlight what is missing, so that I do not send an incomplete Screening.
20. As a Respondent, I want a single Submit on one page, so that I am not walked through a wizard or one-question-per-screen funnel.
21. As a Respondent, I want Submit to save on the Official Site, not on the Hosted App, so that my answers are not sent to Recovered Space.
22. As a Respondent, I want to see the official interpretation after a successful save (Score bands, age- and sex-banded BMI, Part C flags and prose), so that the recommendation matches the instrument site, not a Recovered Space referral.
23. As a Respondent, I do not want Recovered Space calls to action, crisis-product branding, or Hosted App risk-band marketing copy on the success screen, so that the Official Site stays the copyright holder’s voice.
24. As a Respondent, I want a refresh after submit not to insert a second Screening from leftover Skin state, so that duplicates are not created by accident.
25. As a tester, I want a hidden auto-fill control that fills Part A/B/C with random valid answers, so that I can submit a trial Screening quickly.
26. As a tester, I want that auto-fill to save like any other Screening (Item Answers + Summary in the PHP tables), so that I can confirm the write path with the Admin Console.
27. As the site owner, I want PHP — not the Skin — to compute Score, BMI, and Result, so that stored numbers follow the old Plugin’s rules even if the browser is wrong.
28. As the site owner, I want EAT-26 Score to be the sum of all 26 Part B weighted points (item 26 reverse-scored as in the old Plugin), so that yearly exports stay comparable to historical EAT-26 rows.
29. As the site owner, I want EAT-40 Score to be the sum of all 40 Part B weighted points, so that EAT-40 is not silently truncated to 26 items.
30. As the site owner, I want BMI computed with the imperial formula and rounded as the old Plugin did, using age- and sex-banded underweight cutoffs on the interpretation screen, so that on-screen BMI guidance stays official.
31. As the site owner, I want stored Result to be pass/fail from Part C rules, with Part C E treating the posted yes value as a fail (not the old string `"yes"` mismatch), so that Result matches what the interpretation already paints as a concern.
32. As the site owner, I want Part C D’s stored rule left as in the old Plugin (greater than 6), so that we do not quietly invent a new fail condition.
33. As the site owner, I want Part C F stored and shown but not part of Result, so that behavior stays aligned with the old Plugin.
34. As the site owner, I want Likert Item Answers stored as Always = 1 through Never = 6, with Score taken from the instrument weights rather than those raw codes, so that rows stay schema-compatible with historical Item Answers.
35. As the site owner, I want each successful Screening to insert one Item Answers row and one Summary row linked by results id, including IP address, sample code, test date, demographics, BMI, Score, Result, and test type, so that the Admin Console JOIN still works.
36. As an administrator, I want the Admin Console to list EAT-26 Summaries with Item Answers, so that I can inspect trial and live rows.
37. As an administrator, I want tabs (or equivalent) for EAT-40 and Permission Requests, so that I do not lose those three buckets.
38. As an administrator, I want click-to-sort columns, 20 rows per page, and next/previous paging, so that the console behaves like the old one.
39. As an administrator, I want year-filtered CSV export of the current instrument, so that yearly research dumps still work.
40. As an administrator, I do not want a Hosted App analytics dashboard, tenant switcher, or React admin, so that eat-26-skin stays the Official Site’s research/ops console.
41. As an administrator, I want listing and export queries parameterized (no concatenated sort/filter into SQL), so that the console cannot be used as an injection hole.
42. As an administrator, I do not want leftover direct-database credentials or mysql_* helper scripts shipped in eat-26-skin, so that the new package does not carry the old Plugin’s orphaned connection secrets.
43. As a requester, I want the Permission Request form restyled in the Skin’s visual language, so that copyright pages do not look like the old table form.
44. As a requester, I want a successful Permission Request stored in the existing permission table with the same type values (reproduce vs link, EAT-26 vs EAT-40), so that the Admin Console still lists them.
45. As the copyright holder, I want the same notification and auto-grant emails as the old Plugin, so that the waived-fee workflow does not change.
46. As a requester, I want obvious header-injection content rejected, so that the mail path stays at least as careful as the old form.
47. As the site owner, I want Cutover to be: keep the new page, deactivate the embed page, deactivate the old Plugin, so that Respondents hit eat-26-skin and data stays on the Official Site.
48. As the site owner, I do not want the project to require deleting old pages or plugin files, so that Cutover stays reversible in the WordPress admin.
49. As the site owner, I want the Hosted App left running for other sites, so that Recovered Space tenants are not part of this change.
50. As a Respondent, I want a screening disclaimer that this is not a diagnosis, so that the Skin does not overclaim.
51. As a site editor, I want only users who can manage options to open the Admin Console, so that results are not public.
52. As the site owner, I want EAT-40 activation to look for the table that is actually created (singular result, not a plural name mismatch), so that activation does not retry CREATE forever.
53. As a Respondent, I want height of 5 feet 0 inches to be enterable, so that Part A is not missing a real stature.
54. As the site owner, I want eat-26-skin not to call the Hosted App submit API, so that a trial or live Screening cannot leak to Postgres.
55. As the site owner, I want no new columns, tables, or WordPress options required for a Screening to save, so that “same storage” is literal.

## Implementation Decisions

- **Second package, not an upgrade of the old folder.** eat-26-skin is its own WordPress plugin directory and display name. It may be active at the same time as the old Plugin’s files exist on disk.
- **Canonical shortcodes.** eat-26-skin registers `[eat_26]`, `[eat_40]`, and the four Permission Request shortcodes. For trial, deactivate the old Plugin so those tags have one handler. The live embed page does not use those tags, so it keeps working until Cutover.
- **Distinct Admin Console menu.** eat-26-skin registers its own menu slug/label so it is recognizable next to (or instead of) the old “Eat 26 Results” menu. Capabilities stay manage-options. Behavior is the old console (three buckets, sort, paging, year CSV), not a SaaS dashboard.
- **Skin is a fork of the Hosted App embed script.** One script serves EAT-26 and EAT-40 by configuration (question set, length, name, citation, Score bands). It is enqueued only on pages that render a Screening shortcode. Permission Requests are server-rendered forms wearing the same visual language, not that script.
- **Strip Hosted App product from the fork.** No role picker, no email field, no customer id, no widget-user localStorage identities, no Recovered Space API URL, no Recovered Space CTA on success. Keep layout, type, progress, success chrome, and the hidden auto-fill.
- **Add what the old Screening stored that the Widget omitted.** Optional sample code is on Part A. Sex remains male/female. Height inches include 0.
- **Submit contract.** The Skin POSTs one complete Screening (instrument type, Part A, Part B labels or codes, Part C) to a public WordPress AJAX or REST route owned by eat-26-skin. The handler validates, scores, inserts Item Answers then Summary, and returns the official interpretation payload. The Skin renders success from that response. PHP is the source of truth for Score, BMI, and Result.
- **No schema changes.** Tables remain `eat_eat26_result`, `eat_eat40_result`, `eat_test_results`, `eat_permission` with the old columns. Activation uses create-if-missing only. EAT-40’s existence check must use the real table name (`eat_eat40_result`).
- **Scoring accidents to fix; clinical cutoffs not to invent.** Sum all Part B items for the instrument length (26 or 40). Part C E fail when the posted yes code is yes (`1` in the old form), not when the string equals `"yes"`. Leave Part C D’s `> 6` stored rule. Keep EAT-26 / EAT-40 on-screen Score bands and age/sex BMI bands from the old interpretation. Likert storage encoding stays 1–6. Item 26 (EAT-26) stays reverse-weighted as in the old question map.
- **Interpretation vs Result.** Stored Result is behavioral pass/fail only. On-screen recommendation still explains Score band, BMI band, and Part C flags separately, as the old results page did.
- **Persistence hygiene.** Inserts use the WordPress database API with prepared statements, not string-built SQL. Capture IP on Summary as the old Plugin did. Destroy any server-side Screening scratch state after a successful insert so a refresh cannot replay it.
- **Admin Console hygiene.** Sort/limit/year/export go through a whitelist of columns and prepared queries. Do not ship the old orphaned mysql_* tools, hardcoded credentials, or standalone clear/export scripts.
- **Permission Requests.** Same fields, type values, dual email (copyright holder + requester with the correct citation), and table. Visual restyle only, plus the existing header-injection rejection.
- **Cutover is page- and plugin-level, not a data migration.** No copy from Hosted App Postgres. No delete of old rows, pages, or files as a required step.
- **Coexistence rule for styles.** eat-26-skin enqueues Skin assets only for its shortcodes so it does not restyle the whole Official Site theme.

## Testing Decisions

A good test asserts externally visible behavior: HTTP (or handler) in, stored rows and interpretation out. It does not assert DOM structure of the Skin, CSS class names, or WordPress internals.

**Primary seam (the one that matters): Screening submit.** Call the Plugin’s submit handler with a complete EAT-26 payload and a complete EAT-40 payload. Assert:

- one Item Answers row with the expected 1–6 codes and Part C values
- one Summary row with demographics, sample code, IP, test type, linked results id, Score, BMI, Result
- EAT-40 Score uses 40 items
- Part C E yes sets Result to fail
- 5′0″ height stores 60 inches
- response contains official interpretation fields (Score bands, BMI band, Part C flags) and does not contain Hosted App tenant/referral product fields
- a second identical replay after completion does not depend on leftover session (or is rejected)

The Admin Console is not a second product seam: it is a read of those same tables. After submit tests, assert listing/CSV can see the inserted Summary (query the same read model the console uses, or hit the admin-ajax action as an authenticated manage-options user).

**Secondary seam, only because it is a different write path: Permission Request submit.** POST a reproduce and a link request; assert a permission row and that mail is attempted with the right type/citation. Do not add further seams (no Skin unit tests of progress math, no Hosted App API tests).

There is no prior art: the old Plugin has no automated tests. New tests live with eat-26-skin.

## Out of Scope

- Hosted App / Recovered Space: tenants, React admin, analytics, widget versioning, CORS for arbitrary sites, Postgres, decommissioning the Hosted App
- New columns or tables; WordPress options/post storage; migrating historical Hosted App rows onto the Official Site
- Role picker, email capture, widget-user identities, Recovered Space CTAs, subscale fields as stored data
- Multi-step wizard or one-question-per-screen onboarding
- Distributing eat-26-skin on wordpress.org or to many clinics
- Pixel-identical clone of the old Admin Console’s styling; rebuilding it in React
- Deleting old pages, embed markup, or the old Plugin’s files
- Changing copyright policy, fee waiver, or the copyright holder’s mailbox
- Inventing new clinical cutoffs (WHO-only BMI, new Part C D rule, Hosted App referral index as stored Result)

## Further Notes

- Glossary: `CONTEXT.md`. Skin ≠ data model. Widget look is a Skin over PHP Item Answers and Summaries.
- Trial story: clone a page, enable eat-26-skin, confirm rows in the Admin Console, then Cutover by deactivating the embed page and the old Plugin.
- The hidden auto-fill will write real rows into shared tables; that is intended for trial. It must not call the Hosted App.
- Likert weights and Part B wording stay those of the old Plugin’s question arrays (Garner instruments), not a rewrite.
- If this spec and the Skin fork disagree, storage and scoring follow the old Plugin; look follows the Widget.
