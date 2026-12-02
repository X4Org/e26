# EAT-26 Official Site Plugin

The WordPress plugin that hosts the official Eating Attitudes Test on eat-26.com: public screenings, stored submissions, and copyright permission requests.

## Language

### Surfaces

**Plugin**:
The successor WordPress package `eat-26-skin` for the Official Site. It sits beside the old plugin. Live traffic stays on the Hosted App embed page until Cutover.
_Avoid_: OGS, React plugin, calling the Hosted App a plugin

**Cutover**:
The Official Site stops using the embed page and starts using a WordPress page that renders the Plugin.
_Avoid_: in-place upgrade of the old plugin folder; deleting old pages or files as a requirement

**Widget**:
The public screening UI whose look comes from the Hosted App embed. In the new Plugin it is a Skin over PHP storage, not a remote script and not a second database.
_Avoid_: iframe; using Widget for the Admin Console

**Skin**:
The Widget look and interaction (layout, type, progress, success chrome, hidden auto-fill). It does not change what is stored.
_Avoid_: treating Skin as a new data model, Hosted App, or embed

**Hosted App**:
The Replit Node/React product used only as the visual reference for the Widget.
_Avoid_: OGS, OGS React plugin

**Official Site**:
eat-26.com, the copyright holder's WordPress. One site, one database.
_Avoid_: tenant, customer, account (in the SaaS sense)

### Instrument

**Screening**:
A self-administered Eating Attitudes Test. Not a diagnosis.
_Avoid_: assessment, quiz (as the product name)

**EAT-26**:
The 26-item Eating Attitudes Test (Garner et al. 1982).

**EAT-40**:
The 40-item Eating Attitudes Test (Garner & Garfinkel, 1979).

**Part A**:
Demographics collected during a Screening (birth date, sex, height, weights, optional sample code).

**Part B**:
The Likert items of the instrument (26 or 40).

**Part C**:
The behavioral checklist (items A–F) for the past six months.

### People

**Respondent**:
The person completing a Screening.
_Avoid_: patient, widget user, user (for this role); do not collect a Hosted App "role" (individual/clinician/researcher)

### Admin

**Admin Console**:
The WordPress results listing and CSV export for Summaries, Item Answers, and Permission Requests. It is the old PHP console, not the Hosted App dashboard.
_Avoid_: analytics dashboard, customer admin, super admin

### Stored records

**Item Answers**:
The stored raw Part B and Part C responses for one Screening.

**Summary**:
The stored demographics plus computed Score, BMI, and Result for one Screening.

**Score**:
The summed Part B points on the Summary.

**Result**:
The stored pass/fail from Part C behavioral rules. It is independent of on-screen recommendation copy.
_Avoid_: using Result to mean the interpretation page

**Permission Request**:
A request to reproduce or link the instrument.
