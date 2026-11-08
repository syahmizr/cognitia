# Cognitia – Implementation progress

Last updated: 9 November 2026 · Branch: `website-draft`

This file tracks what has been implemented and verified, so development can continue across sessions.

## Verification status

| Check | Result |
|---|---|
| Pest (`php artisan test`) | 142 tests, 420 assertions, all passing |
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
| M-CHAT integration | ✅ | Official Malay v2 items, examples and instructions, verbatim (pages 4–5); `InstrumentContentTest`. Electronic-use permission still to be obtained (see below) |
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
| Responsive, consistent, interactive UI | ✅ | Teal design system, light/dark, mobile questionnaire |
| Printable summaries | ✅ | Result and observation pages (`Print`). PDF export not added (would need a new package) |

## Blocked or awaiting decision

1. **M-CHAT-R wording (in use, at the owner's direction).** Version *Malay v2 (rev. 10 Aug 2018)* is active, with the items copied verbatim, including the source's own spelling. The placeholder version is retired. The document still requires the rights holder's permission before the instrument is reproduced electronically for use by others (pages 2 and 6). Record it under Admin → Instruments → *Permission for electronic use* in a new draft version once received.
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
