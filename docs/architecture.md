# Architecture

This document describes how Cognitia is structured and why. For the data model see [database.md](database.md); for design rationale see [decisions.md](decisions.md).

## Layers

```mermaid
flowchart TB
    U[Browser<br/>parent · observer · administrator] -->|HTTPS| R[Routes<br/>web.php · admin.php · settings.php]
    R --> M[Middleware<br/>auth · verified · member/admin · account active]
    M --> L[Livewire page components<br/>app/Livewire]
    L -->|authorize| P[Policies & Gates<br/>app/Policies]
    L --> A[Actions<br/>app/Actions]
    A --> S[Services<br/>Scorer · Rule engine · Validator]
    A --> E[Eloquent models<br/>app/Models]
    S --> E
    E --> DB[(MySQL 8.4)]
    A --> N[Notifications<br/>invitation email]
    A --> AL[Audit log]
```

| Layer | Responsibility | Location |
|---|---|---|
| Presentation | Livewire pages, Blade views, Flux UI components | `app/Livewire`, `resources/views` |
| Authorisation | Who may do what, enforced on every request and every Livewire action | `app/Policies`, `app/Http/Middleware`, gate `manage-knowledge-base` |
| Application | One class per use case; validation of business rules; database transactions; audit entries | `app/Actions` |
| Domain services | Official scoring and rule-based inference, independent of the UI | `app/Services` |
| Knowledge base | Instrument items, rules, recommendations and prompts, stored as versioned data | `instrument_versions`, `checklist_items`, `rule_sets`, `rules`, `rule_conditions`, `recommendations`, `observation_prompts` |
| Persistence | Eloquent models with immutability guards on historical records | `app/Models` |

## Modules

| Module (report Table 4.1) | Main components |
|---|---|
| Registration and login | Fortify, `CreateNewUser`, email verification, `EnsureAccountIsActive`, `cognitia:make-admin` |
| Child profile management | `ShowChild`, `CreateChild`, `EditChild`, `CreateChildProfile`, `DeleteChildProfile`, `ChildProfilePolicy` |
| Notifications *(added)* | `NextStepNotices` (shared by the dashboard and the header `NotificationCentre`); derived from current records, nothing stored |
| Observer access *(added)* | `ManageMembers`, `ReviewInvitation`, `InviteObserver`, `AcceptInvitation`, `CancelInvitation`, `RevokeMembership` |
| Observations *(added)* | `ObservationIndex`, `CreateObservation`, `ShowObservation`, `SubmitObservation`, `ObservationReportPolicy` |
| Checklist assessment | `ScreeningOverview`, `ScreeningQuestionnaire`, `StartScreening`, `SaveScreeningAnswer`, `DiscardScreening` |
| Rule-based analysis | `CompleteScreening`, `RecordFollowupResults`, `MchatScorer`, `RuleEngine`, `RuleSetValidator` |
| Result and recommendation | `ShowAssessment`, `RecordFollowup`, `ScreeningOutcome::plainExplanation`, `x-referral-guidance` |
| Assessment record storage | `AssessmentIndex`, result snapshots, rule matches |
| Follow-up management *(added)* | `AppointmentIndex`, `SaveAppointment`, `FollowupTracker`, `SendAppointmentReminders` (scheduled daily), `AppointmentReminderNotification` |
| Developmental history *(added)* | `DevelopmentalHistory`, `DevelopmentalTimeline` |
| Multi-observer comparison *(added)* | `CompareObservations`, `ObservationComparison` (coverage only; never scored or combined with the M-CHAT-R) |
| Consolidated report *(added)* | `ChildReport`, `ChildReportController`, `ChildReportBuilder`, `reports/child-summary.blade.php` (dompdf) |
| Administration | `AdminDashboard`, `UserIndex`, `AuditLogIndex`, `InstrumentIndex`, `ShowInstrument`, `RuleSetIndex`, `ShowRuleSet`, `ObservationPromptIndex` |

## Security model

1. **No child identifier in child routes.** Every non-administrator account has at most one active child link, so pages such as `/child/edit` or `/observations` resolve the child from the signed-in user. There is no child ID in the URL to tamper with.
2. **Policies on every record that does have an ID.** Observation reports and assessments are route-bound and checked with policies in `mount()` and again in every action and render.
3. **Locked Livewire properties.** IDs held by components use `#[Locked]` so they cannot be changed from the browser.
4. **Middleware separation.** `member` keeps administrators out of the child area; `admin` keeps everyone else out of administration; `EnsureAccountIsActive` signs out suspended accounts on their next request.
5. **Invitation tokens.** 64-character random tokens; only the SHA-256 hash is stored; 7-day expiry; single use; must be accepted by a verified account with the invited email address that is not already linked to a child.
6. **Database constraints as the last line.** Unique indexes on generated columns enforce one active child per account and one parent per child, even under concurrent requests.
7. **Immutability.** Completed assessments, their responses, Follow-Up results, observation reports and published knowledge-base versions refuse updates at the model level.
8. **Audit log.** Security-relevant actions are recorded without observation or screening content.

## Screening workflow

```mermaid
stateDiagram-v2
    [*] --> Eligibility: Parent opens screening
    Eligibility --> NotEligible: age outside 16–30 months
    Eligibility --> InProgress: confirm instructions → StartScreening
    InProgress --> InProgress: answer / previous / next / jump (each answer saved)
    InProgress --> [*]: Save & exit (resume later)
    InProgress --> Discarded: DiscardScreening
    InProgress --> Completed: review → submit → CompleteScreening
    Completed --> AwaitingFollowUp: medium risk (3–7)
    AwaitingFollowUp --> FollowUpRecorded: RecordFollowupResults
    Completed --> [*]: low or high risk
    FollowUpRecorded --> [*]
```

- Only one in-progress screening may exist per child; `StartScreening` locks the child row and returns the existing draft if there is one.
- `CompleteScreening` locks the assessment row and re-checks its status, so a double submission cannot create two results.
- Eligibility is checked when the screening starts and again when it is submitted.

## Rule-based inference engine

**Representation.** A rule belongs to a versioned rule set and to a stage (`screening` or `followup`). Its IF part is one or more `rule_conditions`, each a whitelisted fact (`FactKey`), a whitelisted operator (`RuleOperator`: between, =, ≥, ≤) and values. Its THEN part is a risk level, an outcome and a recommendation. Nothing is executed as code.

**Inference.** `RuleEngine::infer($ruleSet, $facts, $stage)`:

1. rejects any fact not allowed in the stage;
2. evaluates every rule of the stage in priority order; a rule fires when all its conditions hold;
3. takes the first fired rule as the conclusion (priority-based conflict resolution);
4. returns the conclusion, every fired rule and the facts, which are stored as the explanation.

**Validation before activation.** `RuleSetValidator` checks that every rule has conditions, values suited to its operator, facts valid for its stage and a recommendation from the same rule set. It then enumerates every possible case of each stage (21 scores × 15 ages; 8 Follow-Up fail counts) and requires that exactly one rule fires for each, reporting gaps and overlaps.

**Separation from official scoring.** `MchatScorer` applies only the instrument's item scoring (an answer equal to the item's risk answer scores 1). Interpretation of the total is done by the rules, each citing its source page in the instrument.

## Reproducibility

Each completed assessment stores `instrument_version_id`, `rule_set_id`, `scoring_algorithm_version`, the rules fired with the facts (`assessment_rule_matches`) and a `result_snapshot` of the text shown. Published versions are never edited; changes are made by copying to a draft and activating it, which retires the previous version.
