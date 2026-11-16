<div align="center">

# Cognitia

**Web-Based Expert System for Autism Spectrum Disorder (Early Detection)**

A rule-based expert system that supports preliminary ASD screening for toddlers using the M-CHAT-R/F, and brings together independent observations from parents, caregivers and educators in one secure, parent-controlled place.

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)
![Tests](https://img.shields.io/badge/tests-175_passing-brightgreen)
![PHPStan](https://img.shields.io/badge/PHPStan-level_7-blue)

Final Year Project · Bachelor of Information Technology · Universiti Tun Hussein Onn Malaysia

</div>

> [!IMPORTANT]
> Cognitia provides **preliminary screening support only**. It does not diagnose autism spectrum disorder or any other condition, and it does not replace assessment by a qualified healthcare professional.

---

## Contents

- [Overview](#overview)
- [Features](#features)
- [User roles](#user-roles)
- [How the expert system works](#how-the-expert-system-works)
- [Architecture](#architecture)
- [Getting started](#getting-started)
- [Demo accounts](#demo-accounts)
- [Testing](#testing)
- [Documentation](#documentation)
- [Screening instrument and licensing](#screening-instrument-and-licensing)
- [Project status](#project-status)

## Overview

Early signs of ASD are often noticed informally and recorded inconsistently by different people in a child's life. Cognitia gives families a structured way to:

1. complete the validated, parent-report M-CHAT-R screening checklist (ages 16–30 months);
2. receive an immediate, explainable preliminary result produced by IF–THEN rules;
3. record the outcome of the professional Follow-Up interview when one is needed; and
4. collect separate, structured observations from caregivers and educators who see the child in other environments.

Cognitia is a **rule-based expert system**. It uses no machine learning, deep learning or generative AI in its reasoning.

## Features

| Area | What it does |
|---|---|
| **Child profile** | The parent creates and controls a single child profile, with recorded consent. Age is calculated from the date of birth. |
| **Parent-controlled access** | The parent invites caregivers, educators and other observers by email using secure, expiring, single-use links, and can revoke access at any time. |
| **Independent observations** | Observers answer structured, non-scored prompts (social interaction, communication, play, routines, sensory responses) plus free notes. Submitted observations are immutable; corrections are linked amendments. Search, filter and sort. |
| **Smart eligibility** | Age is calculated from the date of birth and checked against the active instrument's validated range (16–30 months), with the exact dates the child becomes eligible and stops being eligible, and the child's previous screenings. |
| **M-CHAT-R screening** | One question at a time, with a progress bar, question navigator and review step. Every answer is saved, so the parent can **save, exit and resume**. Screening outside the validated age range is blocked. |
| **Follow-Up stage** | For a medium-risk result, the parent records the professional's PASS/FAIL result per item. The documented rule decides screen positive or negative. |
| **Explainable results** | Every result shows the official result, a plain-language explanation, referral guidance (where to go in Malaysia), the rules that fired and their source, a comparison with the previous screening and related observations. |
| **Follow-up management** | Record appointments (Follow-Up interview, diagnostic evaluation, early intervention, developmental checks) with status and outcome notes, preparation guidance, a follow-up status for each screening, dashboard reminders and a daily email reminder. |
| **Developmental history** | One chronological timeline of screenings, Follow-Up results, observations and appointments, filterable by type and observer, each record labelled with its source. |
| **Multi-observer comparison** | Observations laid side by side by area and environment, showing which areas were noted in several settings or only one. Never combined with M-CHAT-R scoring. |
| **PDF report for professionals** | A downloadable A4 report with screening results, answers, Follow-Up results, appointments and every observation, each clearly labelled with its source, to print and give to any professional. |
| **Reproducible history** | Each result stores the exact instrument version, rule-set version and scoring-algorithm version used, plus a snapshot of what was shown. |
| **Dashboards** | Role-specific dashboards with data-driven next steps (unfinished screening, pending Follow-Up, rescreen date, new observations) and a score-history chart. |
| **Administration** | Versioned instruments and rule sets (draft → validate → activate → retire), observation prompts, user management with suspension, audit log and anonymous statistics. |
| **Privacy by design** | Observers see only the child's name and age and their own reports. Administrators see aggregate statistics only. Sensitive actions are audit-logged. |

## User roles

| Capability | Parent | Caregiver / Educator / Other observer | Administrator |
|---|:---:|:---:|:---:|
| Create and edit the child profile | ✅ | ❌ | ❌ |
| Invite and revoke observers | ✅ | ❌ | ❌ |
| Submit observations | ✅ | ✅ | ❌ |
| View observations | All | Own only | ❌ |
| Complete the M-CHAT-R and record Follow-Up results | ✅ | ❌ | ❌ |
| View screening results and history | ✅ | ❌ | ❌ |
| Manage instruments, rules, recommendations and prompts | ❌ | ❌ | ✅ |
| Manage accounts and view the audit log | ❌ | ❌ | ✅ |
| View statistics | ❌ | ❌ | Anonymous only |

**One child per account.** Every non-administrator account can be linked to only one child at a time, while a child can have many observers. This is enforced by the database (unique indexes on generated columns), not only by application code. Administrators are created only with `php artisan cognitia:make-admin`, never through registration.

## How the expert system works

```mermaid
flowchart LR
    A[Parent answers<br/>20 Ya/Tidak items] --> B[Official scorer<br/>1 point per at-risk answer]
    B --> C[(Working memory<br/>total score, age in months)]
    D[(Knowledge base<br/>versioned IF–THEN rules)] --> E
    C --> E[Inference engine<br/>stage 1: screening]
    E --> F[Risk level + recommendation]
    F -->|medium risk| G[Professional Follow-Up interview<br/>PASS/FAIL recorded]
    G --> H[Inference engine<br/>stage 2: Follow-Up]
    E --> I[(Assessment record<br/>rules fired + version snapshot)]
    H --> I
```

The active rule set encodes the published M-CHAT-R/F algorithm (Robins, Fein & Barton, 2009):

| Rule | Stage | IF | THEN |
|---|---|---|---|
| R1 | Screening | score 0–2 AND age ≤ 23 months | Low risk: screen again after 24 months |
| R2 | Screening | score 0–2 AND age ≥ 24 months | Low risk: no further action |
| R3 | Screening | score 3–7 | Medium risk: Follow-Up interview required |
| R4 | Screening | score 8–20 | High risk: refer for diagnostic evaluation |
| R5 | Follow-Up | 0–1 items failed | Screen negative |
| R6 | Follow-Up | 2 or more items failed | Screen positive: refer for evaluation |

Rules are stored as **data** (a whitelisted fact, operator and values), never as executable code. Before a rule set can be activated, the validator checks every possible case in each stage (score 0–20 × age 16–30 months; 0–7 failed Follow-Up items) and requires that exactly one rule applies. See [docs/architecture.md](docs/architecture.md#rule-based-inference-engine).

## Architecture

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.5 |
| Frontend | Livewire 4, Flux UI, Tailwind CSS 4, Alpine.js |
| Authentication | Laravel Fortify (email verification, account suspension) |
| Database | MySQL 8.4 |
| Testing and quality | Pest, Larastan (PHPStan level 7), Laravel Pint |

```
app/
├── Actions/          Use cases (create child, invite, accept, submit observation, screening, Follow-Up…)
├── Console/Commands/ cognitia:make-admin
├── Enums/            Roles, statuses, risk levels, outcomes, rule stages, facts and operators
├── Http/Middleware/  admin, member and account-status checks
├── Livewire/         Pages for parents, observers and administrators
├── Models/           Eloquent models with immutability guards
├── Policies/         Server-side authorisation for every child-related record
├── Services/
│   ├── Inference/    Rule engine and rule-set validator
│   └── Screening/    Official M-CHAT-R scorer
└── Support/Mchat.php Knowledge-base definitions taken from the instrument
```

Details: [architecture](docs/architecture.md) · [database and ERD](docs/database.md).

## Getting started

### Requirements

- PHP 8.5 with Composer
- Node.js 22+ and npm
- MySQL 8.4
- [Laravel Herd](https://herd.laravel.com) (optional, recommended on Windows and macOS)

### Installation

```bash
git clone https://github.com/syahmizr/cognitia.git
cd cognitia

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database (for example `cognitia`), then set `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`.

```bash
php artisan migrate --seed
npm run build
```

### Running

```bash
composer run dev
```

Open http://localhost:8000. With Laravel Herd, open http://cognitia.test instead and set `APP_URL=http://cognitia.test` in `.env`.

> [!NOTE]
> Mail uses the `log` driver by default. Verification and invitation emails are written to `storage/logs/laravel.log`, or you can watch them with `php artisan pail`. Invitations can also be accepted from the invited user's dashboard.

### Useful commands

| Command | Purpose |
|---|---|
| `php artisan cognitia:make-admin email@example.com` | Create or promote an administrator (controlled process) |
| `php artisan cognitia:send-appointment-reminders` | Email parents about appointments in the next two days (scheduled daily at 08:00; run `php artisan schedule:work` locally) |
| `php artisan db:seed --class=KnowledgeBaseSeeder` | Add any missing knowledge-base content (safe to re-run, never edits published versions) |
| `composer ci:check` | Run Pint, PHPStan and the test suite |

## Demo accounts

`php artisan migrate --seed` in the `local` environment creates these accounts. The password for all of them is `password`.

| Email | Role |
|---|---|
| `parent@cognitia.test` | Parent of the demo child "Adam" (22 months), with observers, observations and a screening |
| `educator@cognitia.test` | Educator observing Adam |
| `caregiver@cognitia.test` | Caregiver observing Adam |
| `observer@cognitia.test` | Has a pending invitation to accept |
| `newparent@cognitia.test` | New account with no child yet |
| `admin@cognitia.test` | System administrator |

> [!WARNING]
> Demo accounts and data are fictional and for local development only. Never seed them in production.

## Testing

```bash
composer ci:check            # Pint + PHPStan + all tests
php artisan test --compact   # 175 tests
```

The suite covers the security boundaries (cross-child access, URL tampering, revoked access, admin isolation, suspended accounts), the one-child-per-account constraint, invitations, observation immutability, the full screening workflow (draft, resume, duplicate prevention, age limits), official scoring, every rule boundary in both stages, rule-set validation, and the preservation of historical results. The full list, grouped by requirement, is in [docs/testing.md](docs/testing.md).

## Documentation

| Document | Contents |
|---|---|
| [docs/architecture.md](docs/architecture.md) | Layers, modules, security model, screening workflow and rule engine |
| [docs/database.md](docs/database.md) | Entity-relationship diagram, tables and constraints, migration history |
| [docs/user-guide.md](docs/user-guide.md) | Step-by-step use for parents, observers and administrators |
| [docs/testing.md](docs/testing.md) | Test inventory mapped to requirements, and how to run it |
| [docs/decisions.md](docs/decisions.md) | Design decisions and the reasons behind them |
| [IMPLEMENTATION_PROGRESS.md](IMPLEMENTATION_PROGRESS.md) | Current completion status and open items |
| [CHANGELOG.md](CHANGELOG.md) | What changed, and when |

## Screening instrument and licensing

Cognitia uses the **Modified Checklist for Autism in Toddlers, Revised, with Follow-Up (M-CHAT-R/F)™**, © 2009 Diana L. Robins, Deborah Fein & Marianne Barton.

The M-CHAT-R/F is copyrighted, and reproducing it electronically requires permission from the authors ([mchatscreen.com](https://mchatscreen.com)). **Permission for electronic use in Cognitia was granted by Diana Robins by email on 3 July 2026.** The permission record is stored with the instrument version (Admin → Instruments).

The official Bahasa Melayu M-CHAT-R (Malay v2, rev. 10 Aug 2018) is used exactly as published: the 20 items, their examples, the respondent instructions and the item order are reproduced verbatim, and the copyright notice is shown on every screening page. The wording must not be modified; any future change is made as a new instrument version.

> [!NOTE]
> This permission covers this project. Anyone reusing this code must obtain their own permission from the M-CHAT-R/F authors before using the questionnaire.

The second stage of the M-CHAT-R/F (the structured Follow-Up interview) is administered by a trained interviewer and is not performed by Cognitia. After the interview, the parent records the professional's PASS/FAIL result for each item, and Cognitia applies the documented rule.

## Project status

🚧 **In development.** Core modules are implemented and tested. See [IMPLEMENTATION_PROGRESS.md](IMPLEMENTATION_PROGRESS.md).

- [x] Official M-CHAT-R (Bahasa Melayu) wording with recorded permission
- [x] Screening with save and resume, Follow-Up recording, explainable results
- [x] Parent-controlled observers, structured observations, administration
- [x] Follow-up management, developmental history, observer comparison and PDF report (benchmarked against MySejahtera's digital M-CHAT workflow)
- [ ] Confirm scope decisions with the project panel (age range, multi-child parents, co-parent role)
- [ ] Expert review of the observation prompts
- [ ] Configure a real mail service for invitations and verification
- [ ] Usability evaluation with domain experts, after ethics approval

---

<div align="center">
<sub>Developed by Muhammad Syahmi Zarif bin Zol · Supervised by Prof. Madya Ts. Dr. Mohd Amin bin Mohd Yunus · Faculty of Computer Science and Information Technology, UTHM</sub>
</div>
