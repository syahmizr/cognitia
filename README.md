<div align="center">

# Cognitia

**Web-Based Expert System for Autism Spectrum Disorder (Early Detection)**

A rule-based expert system that supports preliminary ASD screening for toddlers using the M-CHAT-R, and brings together independent observations from parents, caregivers and educators in one secure, parent-controlled place.

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)
![Tests](https://img.shields.io/badge/tests-92_passing-brightgreen)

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
- [Screening instrument and licensing](#screening-instrument-and-licensing)
- [Project status](#project-status)

## Overview

Early signs of ASD are often noticed informally and recorded inconsistently by different people in a child's life. Cognitia gives families a structured way to:

1. complete a validated, parent-report screening checklist (M-CHAT-R, ages 16–30 months);
2. receive an immediate, explainable preliminary result produced by IF–THEN rules; and
3. collect separate observations from caregivers and educators who see the child in other environments.

Cognitia is a **rule-based expert system**. It uses no machine learning, deep learning or generative AI in its reasoning.

## Features

| Area | What it does |
|---|---|
| **Child profile** | The parent creates and controls a single child profile, with recorded consent. |
| **Parent-controlled access** | The parent invites caregivers, educators and other observers by email using secure, expiring, single-use links, and can revoke access at any time. |
| **Independent observations** | Each observer records dated observations with the setting (home, childcare, community). Submitted observations are immutable; corrections are linked amendments. |
| **M-CHAT-R screening** | The parent answers the 20 Yes/No items. The system checks age eligibility, scores the answers and runs the rule engine. |
| **Explainable results** | Every result shows the facts, the rules that fired, the recommendation and the source of each rule. |
| **Reproducible history** | Each result stores the exact instrument and rule-set versions used, so later knowledge-base changes never alter past results. |
| **Knowledge-base management** | Administrators maintain versioned instruments and rule sets. Drafts are validated before activation; published versions are frozen. |
| **Privacy by design** | Observers see only the child's name and age and their own reports. Administrators see anonymous statistics only. All sensitive actions are audit-logged. |

## User roles

| Capability | Parent | Caregiver / Educator / Other observer | Administrator |
|---|:---:|:---:|:---:|
| Create and edit the child profile | ✅ | ❌ | ❌ |
| Invite and revoke observers | ✅ | ❌ | ❌ |
| Submit observations | ✅ | ✅ | ❌ |
| View observations | All | Own only | ❌ |
| Complete the M-CHAT-R | ✅ | ❌ | ❌ |
| View screening results and history | ✅ | ❌ | ❌ |
| Manage instruments, rules and recommendations | ❌ | ❌ | ✅ |
| View statistics | ❌ | ❌ | Anonymous only |

**One child per account.** Every non-administrator account can be linked to only one child at a time, while a child can have many observers. This is enforced by the database (unique indexes on generated columns), not only by application code.

## How the expert system works

```mermaid
flowchart LR
    A[Parent answers<br/>20 Yes/No items] --> B[Scorer<br/>1 point per at-risk answer]
    B --> C[(Working memory<br/>total score, age in months)]
    D[(Knowledge base<br/>versioned IF–THEN rules)] --> E
    C --> E[Inference engine<br/>forward chaining]
    E --> F[Conclusion<br/>risk level + recommendation]
    E --> G[Explanation<br/>rules fired + facts]
    F --> H[(Assessment record<br/>with version snapshot)]
    G --> H
```

The active rule set encodes the published M-CHAT-R/F scoring algorithm (Robins, Fein & Barton, 2009):

| Rule | IF | THEN |
|---|---|---|
| R1 | score 0–2 AND age ≤ 23 months | Low risk: screen again after 24 months |
| R2 | score 0–2 AND age ≥ 24 months | Low risk: no further action |
| R3 | score 3–7 | Medium risk: Follow-Up interview required |
| R4 | score 8–20 | High risk: refer for diagnostic evaluation |

Rules are stored as **data** (whitelisted fact, operator and values), never as executable code. Before a rule set can be activated, the validator checks every combination of score (0–20) and age (16–30 months) and requires that exactly one rule applies. Gaps and overlaps are rejected.

## Architecture

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.5 |
| Frontend | Livewire 4, Flux UI, Tailwind CSS 4 |
| Authentication | Laravel Fortify (with email verification) |
| Database | MySQL 8.4 |
| Testing and quality | Pest, Larastan (PHPStan level 7), Laravel Pint |

```
app/
├── Actions/          Use cases (create child, invite, accept, submit observation, complete screening…)
├── Enums/            Roles, statuses, risk levels, rule facts and operators
├── Livewire/         Pages for parents, observers and administrators
├── Models/           Eloquent models with immutability guards
├── Policies/         Server-side authorisation for every child-related record
├── Services/
│   ├── Inference/    Rule engine and rule-set validator
│   └── Screening/    Official M-CHAT-R scorer
└── Support/Mchat.php Knowledge-base definitions taken from the instrument
```

Main tables: `users`, `child_profiles`, `child_members`, `child_invitations`, `observation_reports`, `instrument_versions`, `checklist_items`, `rule_sets`, `rules`, `rule_conditions`, `recommendations`, `assessments`, `assessment_responses`, `assessment_rule_matches`, `consent_records` and `audit_logs`.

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
> Mail uses the `log` driver by default. Verification and invitation emails are written to `storage/logs/laravel.log`, or you can watch them with `php artisan pail`.

## Demo accounts

`php artisan migrate --seed` in the `local` environment creates these accounts. The password for all of them is `password`.

| Email | Role |
|---|---|
| `parent@cognitia.test` | Parent of the demo child "Adam" (22 months) with a completed screening |
| `educator@cognitia.test` | Educator observing Adam |
| `caregiver@cognitia.test` | Caregiver observing Adam |
| `observer@cognitia.test` | Has a pending invitation to accept |
| `newparent@cognitia.test` | New account with no child yet |
| `admin@cognitia.test` | System administrator |

> [!WARNING]
> Demo accounts are for local development only. Never seed them in production.

## Testing

```bash
php artisan test            # 92 feature tests
vendor/bin/phpstan analyse  # static analysis, level 7
vendor/bin/pint --test      # code style
```

The tests cover the security boundaries (cross-child access, URL tampering, revoked access, admin isolation), the one-child-per-account constraint, invitation acceptance and rejection, observation immutability, scoring, every rule boundary, rule-set validation, and the preservation of historical results.

## Screening instrument and licensing

Cognitia uses the **Modified Checklist for Autism in Toddlers, Revised, with Follow-Up (M-CHAT-R/F)™**, © 2009 Diana L. Robins, Deborah Fein & Marianne Barton.

The M-CHAT-R/F is copyrighted, and reproducing it electronically requires permission from the authors ([mchatscreen.com](https://mchatscreen.com)). **Permission for electronic use in Cognitia was granted by Diana Robins by email on 3 July 2026.** The permission record is stored with the instrument version (Admin → Instruments).

The official Bahasa Melayu M-CHAT-R (Malay v2, rev. 10 Aug 2018) is used exactly as published: the 20 items, their examples, the respondent instructions and the item order are reproduced verbatim, and the copyright notice is shown on every screening page. The wording must not be modified; any future change is made as a new instrument version.

> [!NOTE]
> This permission covers this project. Anyone reusing this code must obtain their own permission from the M-CHAT-R/F authors before using the questionnaire.

The scoring algorithm (which answer indicates risk for each item, and the score bands) is implemented as described in the instrument documentation.

The second stage of the M-CHAT-R/F (the structured Follow-Up interview) is administered by a trained interviewer and is not performed by Cognitia. After the interview, the parent records the professional's PASS/FAIL result for each item, and Cognitia applies the documented rule (two or more items failed = screen positive).

## Project status

🚧 **Draft.** Core modules are implemented and tested. Outstanding items:

- [x] Obtain the rights holder's permission and enter the official M-CHAT-R (Bahasa Melayu) wording
- [ ] Confirm scope decisions with the project panel (age range, Follow-Up handling, multi-child parents)
- [ ] Configure a real mail service for invitations and verification
- [ ] Usability evaluation with domain experts, after ethics approval

---

<div align="center">
<sub>Developed by Muhammad Syahmi Zarif bin Zol · Supervised by Prof. Madya Ts. Dr. Mohd Amin bin Mohd Yunus · Faculty of Computer Science and Information Technology, UTHM</sub>
</div>
