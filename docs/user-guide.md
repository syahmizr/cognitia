# User guide

How each type of user works with Cognitia. With the demo data, every account below uses the password `password` (local development only).

## Getting an account

1. Open Cognitia and choose **Get started** (or **Register**).
2. Enter your name, email address and a password.
3. Verify your email address using the link sent to you. *(Locally, the email is written to `storage/logs/laravel.log`.)*
4. On the dashboard, choose whether you are the **parent** or an **observer**.

Each account is linked to **one child only**. A parent with two children uses a separate account for each child.

---

## Parent

*Demo: `parent@cognitia.test`*

### Create your child's profile

1. Dashboard → **Create child profile**.
2. Enter the child's name or nickname and date of birth (sex, care setting and notes are optional).
3. Tick the consent box and choose **Create profile**.

You are now the child's parent. Only you can see the full profile, notes and screening results.

### Invite a caregiver or educator

1. **My child** → **Observers & access** → **Invite observer**.
2. Enter their email address, choose a role and (optionally) a relationship such as "Grandmother".
3. They receive a link valid for 7 days. You can **Cancel** a pending invitation or **Revoke** an observer at any time; access ends immediately and their observations are kept.

### Complete the M-CHAT-R screening

1. **Screening** → **M-CHAT-R screening**. The page shows whether your child is within the 16–30 month age range.
2. Read the instructions, confirm, and choose **Start screening**.
3. Answer each question with **Ya** or **Tidak** about how your child *usually* behaves. Use **Previous**, **Next** or the numbered navigator to move around.
4. Your answers are saved as you go. **Save & exit** lets you continue later from the dashboard.
5. Review your answers and choose **Submit screening**.

### Understand the result

The result page shows the score (0–20), the risk level, the recommended next step, how the result was reached (the rules that fired and their source), a comparison with the previous screening, and observations recorded in the 90 days before. Use **Print summary** to bring it to a professional.

| Score | Risk | What happens next |
|---|---|---|
| 0–2 | Low | No further action; if under 24 months, screen again after 24 months |
| 3–7 | Medium | A professional conducts the M-CHAT-R/F Follow-Up interview |
| 8–20 | High | Seek a diagnostic evaluation as soon as possible |

### Record the Follow-Up results (medium risk)

1. After the professional's Follow-Up interview, open the result → **Record Follow-Up results**.
2. Enter PASS (LULUS) or FAIL (GAGAL) for each listed item, the interview date and, optionally, the professional's name.
3. Two or more items failed means the child screens positive and should be referred for evaluation; 0–1 means screen negative.

### Find your way around

The top bar has four sections: **Home**, **Screening**, **Observations** and **My child** (on a phone they sit in a bar at the bottom of the screen). Each section has its own tabs, for example **My child** → **Overview**, **Timeline**, **Appointments**, **Observers & access** and **Report**. **Home** shows your child's screening journey, the one next step, anything waiting for you, your child's recent story (with filters) and answers to common questions.

### Review observations and history

- **Observations**: every observation from you and your observers, with search and filters.
- **Results**: every completed screening, a score chart over time, and links to each result.

### Manage appointments and follow-up

1. **My child** → **Appointments**. The top cards show where each recent screening stands (for example "Follow-Up interview not yet booked").
2. **Add appointment**: choose the type, date and time, and optionally who it is with, where, and the related screening. Preparation tips appear for the chosen type.
3. After the appointment, mark it **Attended**, **Missed** or **Cancelled** and add what happened. Past appointments still marked as scheduled are highlighted.
4. Reminders appear on your dashboard in the week before an appointment, and an email reminder is sent the day before (when a mail service is configured).

### Review the developmental history

**My child** → **Timeline** shows every screening, Follow-Up result, observation and appointment in date order, grouped by year. Each entry shows its source. Use the checkboxes and the observer filter to focus on one kind of record.

### Compare observations

**Observations** → **Compare observers** places what each person noticed side by side, by area (for example communication) and environment (home, childcare, community). Areas noted in several environments and areas noted in only one are marked. This view does not score anything and is never combined with the M-CHAT-R.

### Download the report for a professional

1. **My child** → **Report**.
2. Choose the observation period and whether to include observations and the M-CHAT-R answers.
3. Choose **Download PDF**, then print it or send it to the doctor, therapist or other professional. Every record in the report is labelled with its source.

---

## Caregiver, educator or other observer

*Demo: `educator@cognitia.test`, `caregiver@cognitia.test`, or `observer@cognitia.test` (pending invitation)*

1. Register or log in **with the email address the invitation was sent to**.
2. Open the emailed link, or find the invitation on your dashboard.
3. Read and accept the privacy acknowledgement, then **Accept invitation**.
4. Choose **New observation**: the date, the environment and what you observed under each area (social interaction, communication, play, routines, sensory responses), plus general notes.
5. Submitted observations cannot be edited. Open one and choose **Submit amendment** to add a correction.

You can see the child's name and age and your own observations only. You can leave the child at any time from your dashboard.

---

## Administrator

*Demo: `admin@cognitia.test`. Real administrators are created with `php artisan cognitia:make-admin email@example.com`.*

| Page | What you can do |
|---|---|
| **Overview** | Anonymous statistics, screenings per month, recent activity |
| **Users** | Search and filter accounts; suspend or reactivate them |
| **Audit log** | Review security-relevant activity |
| **Instruments** | View versions; copy to a draft, edit items and instructions, activate or retire; record the permission for electronic use |
| **Rule sets** | View rules by stage; copy to a draft, edit thresholds and recommendations; validate and activate |
| **Observation prompts** | Add, edit, reorder or hide the structured observation areas |

Administrators never see children's names, observations or individual results. Published instrument versions and rule sets are frozen; past results always keep the versions they were produced with.
