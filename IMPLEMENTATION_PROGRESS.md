# Cognitia – Implementation progress

Last updated: 24 November 2026 · Branch: `website-draft`

This file tracks what has been implemented and verified, so development can continue across sessions.

## Verification status

| Check | Result |
|---|---|
| Pest (`php artisan test`) | 189 tests, 566 assertions, all passing |
| PHPStan level 7 / Pint / `npm run build` | 0 errors / passing / passing |
| Rendered pages (headless Chrome and Edge) | Parent, caregiver, educator, new-account and administrator pages in light, dark and 390 px phone width; no console errors, no horizontal overflow |

## Parent-friendly redesign (24 Nov 2026)

| Change | Status | Where |
|---|---|---|
| Top bar with four sections, section tabs, phone bottom bar | ✅ | `layouts/app/header.blade.php` (parents and observers); administrators keep `layouts/app/sidebar.blade.php` |
| Ink theme and tokens, dark mode | ✅ | `resources/css/tokens.css`, `resources/css/app.css` |
| Home: journey, next step, story filters, help panels, shortcuts | ✅ | `livewire/dashboard.blade.php`, `x-journey`, `x-progress-ring`, `x-score-gauge`, `x-help`, `x-icon-circle` |
| Child profile graphics | ✅ | `livewire/child/show-child.blade.php` |
| with icons (withicons.com) icon set | ✅ | `resources/views/flux/icon/` (101 icons from `@withicons/static`, MIT notice in `WITHICONS-LICENSE.txt`) |
| Public and administrator pages recomposed | Not done | They use the new tokens and icons but keep their earlier layouts |

## UI/UX redesign (23 Nov 2026)

| Phase | Status | Where |
|---|---|---|
| 1. Design system and theme | ✅ | `resources/css/app.css` tokens, `x-theme-switcher`, Appearance settings |
| 2. Layout and navigation | ✅ | `layouts/app/sidebar.blade.php`, `x-app-breadcrumbs`, `NotificationCentre`, `x-user-menu` |
| 3. Landing and authentication | ✅ | `layouts/public.blade.php`, `welcome`, `about-screening`, `layouts/auth/split.blade.php` |
| 4. Parent dashboard and child profile | ✅ | `Dashboard`, `ShowChild` (`child.show`) |
| 5. Observers and invitations | ✅ | `ManageMembers` |
| 6. Screening interfaces | ✅ (M-CHAT-R) | `ScreeningOverview`, `ScreeningQuestionnaire` |
| 7. Results and history | ✅ | `ShowAssessment`, `AssessmentIndex` filters, `DevelopmentalHistory` filters |
| 8. Administration | ✅ | `AdminDashboard`, `UserIndex`, knowledge-base pages |
| 9–10. Responsive, motion, testing | ✅ | Reduced-motion support, focus rings, rendered-page checks |

**Not implemented: AQ-Child.** The redesign brief mentions an AQ-Child interface. Adding a second instrument is a scope, licensing and clinical-scoring decision (different age range, Likert responses and scoring), so it awaits the owner's decision. The questionnaire interface is driven by the instrument data, but AQ-Child's response format would need a separate scorer and rule set.

## MySejahtera benchmark enhancements (16 Nov 2026)

| Requirement | Status | Where |
|---|---|---|
| 1. Smart screening eligibility | ✅ | `InstrumentVersion::eligibilityWindowFor`, screening overview, dashboard window warning |
| 2. Guided screening experience | ✅ (already built) | `ScreeningOverview`, `ScreeningQuestionnaire` |
| 3. Results and next steps | ✅ | `ScreeningOutcome::plainExplanation`, `x-referral-guidance`, result page |
| 4. Follow-up management | ✅ | `appointments` table, `AppointmentIndex`, `FollowupTracker`, `cognitia:send-appointment-reminders` |
| 5. Developmental history | ✅ | `DevelopmentalTimeline`, `child/history` |
| 6. Multi-observer comparison | ✅ | `ObservationComparison`, `observations/compare` |
| 7. Consolidated PDF report | ✅ | `ChildReportBuilder`, `ChildReportController`, `reports/child-summary.blade.php` |

To do for deployment: configure SMTP so reminder and invitation emails are delivered, and run the Laravel scheduler (`* * * * * php artisan schedule:run`).
| PHPStan level 7 | 0 errors |
| Laravel Pint | passing |
| `composer ci:check` | passing |
| `npm run build` | passing |

## Completion criteria (second development instruction, section 21)

| Criterion | Status | Evidence |
|---|---|---|
| Existing website improved, not replaced | ✅ | Same Laravel project, starter-kit auth and settings reused |
| Public landing page | ✅ | `welcome.blade.php`, `about-screening.blade.php`; `PageRenderTest` |
| Authentication, parent registration and login | ✅ | Fortify, email verification, branded auth layout; `Auth/*` tests |
| Role-based access | ✅ | Policies, `admin`/`member` middleware, `manage-knowledge-base` gate |
| Account status management | ✅ | Suspension (admin), blocked at login and on every request; `AccountStatusTest` |
| Controlled admin creation | ✅ | `php artisan cognitia:make-admin`; registration can never create an admin |
| Parent creates and manages one child profile | ✅ | `ChildProfileTest` |
| Parent-controlled invitations | ✅ | Hashed tokens, 7-day expiry, single use, email match; `InvitationTest` |
| Observer acceptance | ✅ | Emailed link or dashboard; privacy acknowledgement recorded |
| One-child-per-account restriction | ✅ | DB unique index on a generated column plus application checks |
| Parent revokes observer access | ✅ | Immediate; observations kept |
| Multiple independent observer reports | ✅ | Structured prompts plus notes, immutable, amendments linked |
| Parent reviews all observations; observers see only their own | ✅ | Policy plus query scoping; search, filter, sort, pagination |
| M-CHAT integration | ✅ | Official Malay v2 items, examples and instructions, verbatim (pages 4–5); `InstrumentContentTest`. Electronic-use permission obtained and recorded |
| Age eligibility | ✅ | 16–30 months enforced at start and at submit |
| Official scoring | ✅ | `MchatScorer` (items 2, 5, 12 reverse-mapped); tests |
| Follow-Up workflow | ✅ (see decision 2) | PASS/FAIL results recorded; documented rule ≥ 2 fails = positive |
| Save and resume, duplicate prevention | ✅ | Draft assessments, one draft per child (row lock), double-submit blocked |
| Rule-based inference engine | ✅ | Data-driven rules, two stages, priority resolution, no `eval` |
| Recommendations and explanations | ✅ | Rules fired, facts, sources, snapshot |
| Historical assessments | ✅ | Versioned instrument and rule set, result snapshot, history chart |
| Administrator knowledge-base management | ✅ | Instruments (draft → activate → retire), rule sets, prompts |
| Admin users, statistics and audit log | ✅ | Aggregates only; never child names |
| Dashboards use real data | ✅ | Parent, caregiver, educator and admin dashboards |
| Responsive, consistent, interactive UI | ✅ | Ink design system, light/dark, top bar and phone bottom bar, interactive home page |
| Printable summaries | ✅ | Result and observation pages (`Print`). PDF export not added (would need a new package) |

## Blocked or awaiting decision

1. **M-CHAT-R wording: resolved.** Version *Malay v2 (rev. 10 Aug 2018)* is active, with the items copied verbatim, including the source's own spelling. The placeholder version is retired. Electronic-use permission was granted by email from Diana Robins on 3 July 2026, and this is recorded on the version (Admin → Instruments → *Permission for electronic use*).
2. **Follow-Up approach:** kept as implemented (owner chose to skip this decision).
3. **Observation prompts:** kept as implemented (owner chose to skip this decision).
4. **Panel decisions still open:** multi-child parents (separate accounts), co-parent role, observers seeing results (currently no).

## Database changes in this phase (all additive, applied to local MySQL)

- `users.suspended_at`
- `assessments`: `status`, `scoring_algorithm_version`, `started_at`; result columns made nullable (drafts)
- `rules.stage`; outcome and fact columns widened to strings
- New tables: `followup_results`, `followup_item_results`, `observation_prompts`, `observation_responses`
- Knowledge base: rule set **v1.1** (both stages) active; v1.0 retired, not edited

## Useful commands

```bash
composer run dev                                    # run locally
php artisan db:seed --class=KnowledgeBaseSeeder     # add missing knowledge-base content (non-destructive)
php artisan cognitia:make-admin someone@example.com # create or promote an administrator
composer ci:check                                   # Pint + PHPStan + tests
```
