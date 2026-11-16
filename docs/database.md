# Database

MySQL 8.4 (InnoDB, utf8mb4). Tests run on in-memory SQLite. The seven tables from the original FYP design are marked **(original)**; all others were added for the panel-approved requirements.

## Entity-relationship diagram

```mermaid
erDiagram
    users ||--o| child_members : "at most one active"
    child_profiles ||--|{ child_members : has
    child_profiles ||--o{ child_invitations : has
    users ||--o{ child_invitations : sends
    child_profiles ||--o{ observation_reports : "about"
    child_members ||--o{ observation_reports : writes
    observation_reports ||--o{ observation_responses : contains
    observation_prompts ||--o{ observation_responses : "answered by"
    child_profiles ||--o{ assessments : "screened in"
    instrument_versions ||--|{ checklist_items : contains
    assessments }o--|| instrument_versions : uses
    assessments }o--o| rule_sets : "evaluated by"
    assessments ||--o{ assessment_responses : has
    checklist_items ||--o{ assessment_responses : "answered in"
    assessments ||--o{ assessment_rule_matches : fired
    rules ||--o{ assessment_rule_matches : matched
    assessments ||--o| followup_results : "Follow-Up"
    followup_results ||--|{ followup_item_results : has
    rule_sets ||--|{ rules : contains
    rules ||--|{ rule_conditions : "IF"
    rule_sets ||--o{ recommendations : contains
    rules }o--|| recommendations : "THEN"
    child_profiles ||--o{ appointments : "has"
    assessments ||--o{ appointments : "followed up by"
    users ||--o{ consent_records : gives
    users ||--o{ audit_logs : acts
```

## Tables

| Table | Purpose | Key constraints |
|---|---|---|
| `users` **(original)** | Accounts | unique `email`; `is_admin` not mass-assignable; `suspended_at` |
| `child_profiles` **(original)** | Child's name or nickname, date of birth, optional sex, care setting and notes | age is calculated, not stored |
| `child_members` | Links an account to a child with a role (parent, caregiver, educator, other observer) | generated `active_user_id` UNIQUE (one active child per account); generated `parent_child_profile_id` UNIQUE (one parent per child) |
| `child_invitations` | Parent-sent invitations | `token_hash` UNIQUE (SHA-256); generated `pending_child_profile_id` + `email` UNIQUE (one pending invite per email per child) |
| `observation_reports` | Independent, immutable observations | observer role and name snapshots; `supersedes_id` for amendments |
| `observation_prompts` | Structured, non-scored observation areas (admin-managed) | |
| `observation_responses` | Answers to prompts within a report | prompt and area snapshots |
| `instrument_versions` | Versions of the M-CHAT-R (wording, instructions, age range, permission record) | one active version per code and language (generated column) |
| `checklist_items` **(original)** | The 20 items of a version with their risk answer | UNIQUE (version, item number) |
| `rule_sets` | Versioned knowledge base | one active rule set per instrument (generated column) |
| `rules` **(original)** | IF–THEN rules with stage, priority, conclusion and source | UNIQUE (rule set, code) |
| `rule_conditions` | Whitelisted fact, operator and values for each rule | |
| `recommendations` **(original)** | Explanation and next-step text | UNIQUE (rule set, code) |
| `assessments` **(original)** | A screening: draft (`in_progress`) or `completed` with score, risk level, outcome, versions and snapshot | index (child, status) |
| `assessment_responses` **(original)** | Ya/Tidak answer per item; `is_risk` set when scored | UNIQUE (assessment, item) |
| `assessment_rule_matches` | Rules fired and the facts used | UNIQUE (assessment, rule) |
| `followup_results` | Recorded Follow-Up outcome | UNIQUE `assessment_id` (recorded once) |
| `followup_item_results` | PASS/FAIL per followed-up item | UNIQUE (follow-up, item) |
| `appointments` | Professional appointments recorded by the parent (type, date, provider, location, status, notes, outcome, `reminder_sent_at`) | index (child, date), (status, date); optional link to a screening |
| `consent_records` | Parent consent and observer privacy acknowledgements, with document version | |
| `audit_logs` | Append-only activity log | no foreign key to children, so it survives deletion |

## Deletion behaviour

- **Child profile deleted by the parent:** memberships and invitations are deleted by the application (MySQL forbids cascades on base columns of stored generated columns); observations, assessments, appointments and consent records cascade.
- **Parent deletes their account:** their child profile and all its records are deleted first.
- **Observer deletes their account:** their observations are kept (attributed by the stored name snapshot).
- **Knowledge base:** versions used by an assessment cannot be deleted (`RESTRICT`); only unused drafts can be deleted.

## Migration history

| Migration | Change |
|---|---|
| `0001_01_01_*` | Laravel defaults: users, sessions, password resets, cache, jobs |
| `2026_11_08_100000`–`100015` | Cognitia core: admin flag, child profiles, invitations, members, consent, audit log, observations, instruments, items, rule sets, recommendations, rules, conditions, assessments, responses, rule matches |
| `2026_11_09_100000` | `users.suspended_at` |
| `2026_11_09_100001` | Draft assessments: `status`, `scoring_algorithm_version`, `started_at`; result columns nullable |
| `2026_11_09_100002` | `rules.stage`; outcome and fact columns widened to strings |
| `2026_11_09_100003` | `followup_results`, `followup_item_results` |
| `2026_11_09_100004` | `observation_prompts`, `observation_responses`; observation notes optional |
| `2026_11_16_100000` | `appointments` (follow-up management) |

> [!CAUTION]
> Never run `migrate:fresh`, `db:wipe` or rollbacks against a database with real data. Add new, additive migrations instead and review them with `php artisan migrate --pretend` first.
