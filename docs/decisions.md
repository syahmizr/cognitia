# Design decisions

A record of significant decisions, why they were made, and their status. Add a new entry whenever a decision changes the scope, data model or clinical behaviour.

| # | Decision | Reason | Status |
|---|---|---|---|
| 1 | Cognitia is a **rule-based expert system**; no machine learning or generative AI in classification | Project objective; results must be explainable and reproducible | Final |
| 2 | Each non-administrator account is linked to **one child at a time**, enforced by database unique indexes on generated columns | Panel requirement 1; enforcing it in the database also prevents concurrent-request bypasses | Final (panel) |
| 3 | A parent with several children uses **one account per child** | Direct consequence of decision 2 | Open: confirm with panel |
| 4 | The **parent** is the only owner: creates the profile, invites and revokes observers, sees all records | Panel requirements 2 and 5 | Final (panel) |
| 5 | Observers see the child's name and age and **their own** observations only; never results or other observers' reports | Data minimisation | Final; panel may relax |
| 6 | No co-parent role; a second parent joins as an observer | Keeps a single owner per child | Open: confirm with panel |
| 7 | Administrators see **aggregate statistics only**; no break-glass access to child data | Privacy | Final |
| 8 | Instrument: **M-CHAT-R/F, Bahasa Melayu v2 (rev. 10 Aug 2018)**, ages 16–30 months | Supplied document | Final |
| 9 | Official wording reproduced **verbatim**, including the source's own spelling | The instrument's terms prohibit modifying items | Final |
| 10 | Electronic-use permission granted by **Diana Robins, email, 3 July 2026**; recorded on the instrument version | Instrument terms (pages 2 and 6) | Resolved |
| 11 | Only the **parent** completes the M-CHAT-R; observer input is a separate, never-scored module | The M-CHAT-R is a parent-report instrument | Final |
| 12 | The **Follow-Up interview is conducted by a professional** outside Cognitia; the parent records PASS/FAIL per item and the documented rule decides | The Follow-Up is interviewer-administered; Cognitia does not reproduce the flowcharts | Accepted by owner |
| 13 | Results use the instrument's own terms (Low/Medium/High risk; screen positive/negative), not a separate Cognitia classification | Avoids presenting an unvalidated mapping as official | Final |
| 14 | Observation prompts are **Cognitia's own**, organised by DSM-5-TR domains, and never scored | Structured observations requested; no validated scale supplied | Accepted by owner; expert review recommended |
| 15 | Knowledge base is **versioned**; published versions are frozen; changes go through draft → validate → activate | Historical results must stay reproducible | Final |
| 16 | Each result stores instrument version, rule-set version, scoring-algorithm version, fired rules and a text snapshot | Reproducibility and explanation | Final |
| 17 | Rules are stored as data (whitelisted facts and operators), never as code; no `eval` | Security | Final |
| 18 | Screening drafts are saved per answer; one draft per child; submission is locked against duplicates | Save-and-resume requirement | Final |
| 19 | Administrators are created only by `php artisan cognitia:make-admin` | Controlled process; registration must never grant admin | Final |
| 20 | Hard delete of the child profile (with typed confirmation); observer reports survive observer account deletion | Right to erasure for the parent; parent's record stays complete | Final |
| 21 | ~~PDF export not added~~ PDF report added with `barryvdh/laravel-dompdf` (pure PHP, no system binaries) | Owner requested a physical report for experts (16 Nov 2026) | Final |
| 22 | Mail uses the `log` driver in development; invitations can also be accepted from the dashboard | No mail service configured yet | Configure SMTP before deployment |
| 23 | MySejahtera's digital M-CHAT workflow used as a **local benchmark** for features (eligibility, guided flow, next steps, follow-up), not copied | Align with Malaysian practice while keeping Cognitia's own scope | Final |
| 24 | Plain-language explanations only restate the instrument's interpretation (pages 2, 3, 6); referral guidance is general (clinic → specialist → early intervention) | Must not invent clinical criteria | Final |
| 25 | Appointments are recorded by the parent; follow-up status is derived from them and never changes a screening result | Follow-up tracking without altering official results | Final |
| 26 | Observation comparison only shows coverage (which environments described an area); no scoring, sentiment or interpretation | Observations are unvalidated supplementary data | Final |
| 27 | Font subsetting is off in PDF generation (reports are about 0.9 MB) | Subsetting fails on the Windows/PHP 8.5 setup (font library temp path) | Revisit on Linux deployment |
