# Testing

## Running the checks

```bash
composer ci:check            # Pint (style) + PHPStan level 7 + all tests
php artisan test --compact   # tests only
php artisan test --compact --filter=Screening   # a subset
npm run build                # production frontend build
```

Tests run on an in-memory SQLite database (`phpunit.xml`), so they never touch the MySQL data. Shared helpers (`parentWithChild`, `observerOf`, `activeKnowledgeBase`, `draftScreening`, `completedScreening`) are in `tests/Pest.php`.

**Current result:** 175 tests, 531 assertions, all passing; PHPStan 0 errors; Pint passing.

## Test inventory by requirement

### MySejahtera benchmark enhancements (16 Nov 2026)

| Test | Requirement |
|---|---|
| The eligibility window runs from 16 months to the day before 31 months, and agrees with the age check at all four boundaries (`Screening/EligibilityTest`) | Smart eligibility |
| A too-young child sees the date they become eligible; a too-old child cannot start | Eligibility enforcement |
| Previous screenings are listed and a recent screening is pointed out | Previous records |
| The result page shows the plain-language explanation, referral guidance and follow-up status (`Appointments/AppointmentTest`) | Results and next steps |
| The parent records, validates, edits and updates appointments; cannot link another child's screening or change another child's appointment; observers are refused | Follow-up management, IDOR |
| Follow-up status: not booked → scheduled → attended; high risk tracks the diagnostic evaluation; low risk needs no follow-up | Follow-up status |
| Preparation guidance is shown | Appointment preparation |
| The reminder command emails the parent once, only for scheduled appointments in the next two days; it is scheduled daily | Reminders |
| Dashboard reminders for upcoming and overdue appointments and a closing M-CHAT-R window | Developmental monitoring |
| The timeline lists every record kind in date order with its source; filters by kind and observer; parent only (`History/DevelopmentalHistoryTest`) | Developmental history |
| Areas noted in several environments vs one are marked; period filter; comparison never changes a screening; parent only (`Observations/CompareObservationsTest`) | Multi-observer comparison |
| The PDF downloads with the correct type and file name and is audited; every record is labelled by source; options limit content; observers, other parents and administrators are refused; invalid options are rejected (`Reports/ChildReportTest`) | Consolidated report |

Use this list for the testing chapter of the report: each line is an automated test case with a verifiable expected outcome.

### Authentication and accounts (`tests/Feature/Auth`)

| Test | Requirement |
|---|---|
| Registration screen renders; new users can register | Registration |
| Duplicate email and mismatched confirmation are rejected | Registration validation |
| Login, invalid password, logout | Login |
| Password reset link, reset screen, reset with valid token | Password reset |
| Registration never creates an administrator | Controlled admin creation |
| A new account has no role until it creates a child or accepts an invitation | Role assignment |
| `cognitia:make-admin` creates an admin; refuses an account linked to a child | Controlled admin creation |
| A suspended account cannot log in; an open session is signed out; reactivation restores access | Account status management |
| An administrator cannot suspend their own account | Account status management |

### Child profile (`tests/Feature/Child`)

| Test | Requirement |
|---|---|
| A user without a child creates a profile and becomes its parent | Parent ownership |
| Consent is required | Consent |
| A parent cannot create a second child (application and database) | One child per account |
| The database rejects a second active link and a second parent | One child per account; one parent per child |
| A revoked link does not block joining another child | One child at a time |
| The parent can edit; an observer cannot open the editor | Parent-only editing |
| Deleting the profile removes every related record; requires typing the name | Data deletion |
| Administrators are redirected away from the child area | Admin isolation |

### Invitations and observer access (`tests/Feature/Invitations`)

| Test | Requirement |
|---|---|
| Inviting stores only the token hash | Secure tokens |
| A second pending invitation to the same email is rejected | Duplicate prevention |
| Acceptance with the emailed link | Invitation acceptance |
| Rejected: different email, expired, revoked, account already linked, administrator | Invalid invitations |
| An invitation cannot be accepted twice | Single use |
| Unverified users are sent to email verification first | Email ownership |
| Acceptance from the dashboard; never for someone else's invitation | Invitation acceptance |
| The parent revokes an observer, who loses access immediately | Revocation |
| The parent cannot revoke a member of another child | IDOR |
| An observer can leave the child | Observer control |

### Observations (`tests/Feature/Observations`)

| Test | Requirement |
|---|---|
| An observer submits an observation linked to the child with their role | Independent observations |
| Structured responses keep a copy of the prompt | Structured responses |
| At least one area or general notes is required; no future dates | Validation |
| The parent can search and filter | Search and filtering |
| Observers see only their own reports; the parent sees all | Privacy |
| Another observer's report, another child's report, or a report after revocation cannot be opened | IDOR and revocation |
| Submitted reports cannot be modified; amendments are linked new records | Immutability and history |

### M-CHAT screening (`tests/Feature/Screening`)

| Test | Requirement |
|---|---|
| The official items are published in order with the official risk answers (items 2, 5, 12 = Ya) | Instrument fidelity |
| Seeding retires an earlier version instead of editing it, and is idempotent | Versioning |
| The questionnaire shows the official wording, example and copyright notice | Question rendering |
| Starting requires confirmation and creates a draft | Workflow |
| Starting again resumes the existing draft (no duplicate) | Save and resume |
| One question at a time, answers saved immediately; resuming opens the first unanswered question | Save and resume |
| Invalid answer values are rejected | Response validation |
| Submitting scores, infers and stores an explained result | Official scoring and inference |
| An incomplete screening cannot be submitted; a screening cannot be submitted twice | Validation; duplicate prevention |
| Ages 15 and 31 months rejected; 16 and 30 accepted | Age eligibility |
| A draft can be discarded | Workflow |
| Observers and other parents cannot open a draft or a result | IDOR |
| Results are unchanged after a new rule set is activated; completed records cannot be modified | Historical preservation |
| Follow-Up: 0 or 1 failed = screen negative; 2 or more = screen positive | Follow-Up rule |
| Every followed-up item needs a result; recorded once only; not for low or high risk; not by observers | Follow-Up workflow |

### Rule-based expert system (`tests/Feature/Inference`)

| Test | Requirement |
|---|---|
| Scorer counts Ya as risk only for items 2, 5, 12 | Reverse scoring |
| Every score and age band boundary (0/2/3/7/8/20; 23/24 months) | Rule execution |
| Follow-Up rules for 0, 1, 2 and 7 failed items | Rule execution |
| Unknown facts and facts from the wrong stage are rejected | Invalid rule input |
| Rules never fire outside their stage | Stage separation |
| With several rules firing, priority decides and all are reported | Multiple rule handling; explanation |
| The official rule set validates; gaps, overlaps and a missing stage are reported | Rule validation |

### Administration (`tests/Feature/Admin`)

| Test | Requirement |
|---|---|
| Non-administrators cannot open any administration page | Role-based access |
| The dashboard and user list never show children's names | Data minimisation |
| Users can be searched and filtered by role and status | Account management |
| The audit log records actions and can be filtered | Auditability |
| Draft, edit and activate an instrument version; published items cannot be edited | Versioning |
| Permission can be recorded on the active version while content stays frozen | Licensing record |
| Retiring the active instrument makes screening unavailable | Instrument availability |
| Rule sets with overlapping rules cannot be activated; valid ones retire the previous version | Rule versioning |
| Observation prompts can be created, edited and hidden; validation | Knowledge-base management |

### Rendering (`tests/Feature/PageRenderTest.php`)

Every parent, observer, administrator, public and authentication page renders successfully with real data.

## Not covered by automated tests

- Visual layout and responsiveness on real devices (check manually on desktop, tablet and phone).
- Real email delivery (mail uses the `log` driver locally).
- Usability with real users (planned evaluation with domain experts).
