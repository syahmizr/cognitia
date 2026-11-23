# Changelog

All notable changes to Cognitia. Dates are in day month year.

## 23 November 2026: UI/UX redesign

### Added
- **Design system:** centralised tokens in `resources/css/app.css` (warm ivory, deep teal #285F55, sage, lavender and peach; surfaces, lines, ink, status colours, radius, shadows, motion). Dark mode has its own charcoal-teal surfaces and soft-green accent. DM Sans for headings and Inter for body text, self-hosted by Vite.
- **Theme switcher** (light, dark, system) in the header and on the Appearance settings page with live previews; the choice is remembered and applied before the page paints.
- **Application shell:** collapsible sidebar, sticky top bar with breadcrumbs, notification centre (`NotificationCentre`, built on the new `NextStepNotices` service shared with the dashboard), theme switcher and account menu.
- **Child profile overview** (`child.show`, `ShowChild`): profile summary, screening history, observers with last activity, who has observed, timeline preview and recent activity from the audit trail.
- **Filters:** results history by risk level, instrument version and date range; timeline by environment and date range. Invalid filter values are ignored.
- Branded 403, 404, 419 and 500 pages.
- Tests for the notification centre, the child profile overview and the new filters (187 tests in total).

### Changed
- Every page redesigned: landing page (hero, how it works, screening process, collaboration, features, privacy, FAQ, call to action, footer), authentication pages, parent, caregiver, educator and onboarding dashboards, observers and invitations (status filter, confirmation dialogs), screening overview and questionnaire (progress feedback, keyboard shortcuts, calm focus layout), results (official M-CHAT-R result shown separately from Cognitia guidance, score gauge), timeline, comparison, observations, appointments, report, administration and settings.
- Observer roles use consistent source badges (colour, icon and label); risk levels and statuses always carry an icon and text.
- Browser `confirm()` prompts replaced with accessible confirmation dialogs.
- `composer types:check` runs PHPStan with a 1 GB memory limit (the default 128 MB is no longer enough).

### Fixed
- Date filters rejected impossible dates such as `2026-13-45` instead of letting Carbon roll them over.

## 16 November 2026: MySejahtera benchmark enhancements

### Added
- **Smart eligibility:** exact eligible-from and eligible-until dates from the instrument's age range, previous screenings on the screening page, a notice after a recent screening, and a dashboard warning when the M-CHAT-R window is closing.
- **Results:** plain-language explanation of each outcome (restating the instrument's own interpretation) and referral guidance for Malaysia.
- **Follow-up management:** `appointments` table; record, edit and update the status of Follow-Up interviews, diagnostic evaluations, early intervention and developmental checks; preparation guidance per type; follow-up status per screening (`FollowupTracker`); dashboard reminders; daily email reminder (`cognitia:send-appointment-reminders`, 08:00).
- **Developmental history:** chronological timeline of screenings, Follow-Up results, observations and appointments, with filters and source labels.
- **Multi-observer comparison:** observations side by side by area and environment, marked as noted in several environments or only one; never combined with M-CHAT-R scoring.
- **PDF report:** downloadable A4 report for professionals (`barryvdh/laravel-dompdf`), with every record labelled by source; downloads are audited.
- Tests for all of the above (175 tests in total).

### Changed
- **Formal PDF report layout:** letterhead with a CONFIDENTIAL mark and reference number (`COG-<child>-<date-time>`) on every page; lettered sections A–G (particulars, report details, summary of findings, screening details, appointments, observations, declaration); black-and-white serif styling with no colour or shading, so it prints and photocopies cleanly; a source line on every record; parent declaration and signature; a professional-use area with signature lines and an official-stamp box; "Page X of Y" footer; end-of-report marker.

### Fixed
- "All time" in the observation comparison showed only 90 days (a `null` period was treated as missing).

## 9 November 2026

### Added
- Official M-CHAT-R (Bahasa Melayu v2, rev. 10 Aug 2018) items, examples and instructions, verbatim, with the recorded electronic-use permission (Diana Robins, email, 3 July 2026).
- Screening save and resume: draft assessments, one question at a time, progress bar, question navigator, review and confirmation; one draft per child; duplicate-submission protection.
- Follow-Up stage: recording the professional's PASS/FAIL results and rules R5–R6 (rule set v1.1).
- Structured, non-scored observation prompts managed by the administrator; observation search, filters and sorting.
- Account suspension and the `cognitia:make-admin` command.
- Administration: users, audit log, observation prompts, instrument retirement, permission record, screenings-per-month chart.
- Role-aware dashboards with data-driven next steps and a score-history chart.
- Redesigned interface: calm teal theme, light and dark modes, branded authentication pages, new landing page.
- Documentation: `docs/` (architecture, database, user guide, testing, decisions), changelog, GitHub templates.

### Changed
- Rule engine and validator are stage-aware (screening and Follow-Up).
- Assessment results record the scoring-algorithm version.

## 8 November 2026

### Added
- Parent-owned child profile with consent; one child per account enforced in the database.
- Parent-controlled observer invitations, acceptance, cancellation and revocation.
- Independent, immutable observations with amendments.
- M-CHAT-R screening with official scoring, the rule-based inference engine (R1–R4), explanations and assessment history.
- Administrator management of versioned instruments and rule sets.
- Policies, middleware, consent records and audit log.
- Project README.

### Fixed
- A blank line before `<?php` in `CreateNewUser` that could break registration responses.
- Two-factor authentication leftovers from the starter kit.
