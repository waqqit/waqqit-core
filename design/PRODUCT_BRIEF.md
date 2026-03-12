# Waqqit — Prayer-Aware Time & Life Planning
**Version:** 1.0  
**Date:** 2026-03-08  
**Status:** Product Brief
---
## 1. Product Description
Waqqit is a prayer-aware daily planning system that treats the five Islamic prayers as immovable anchors around which the rest of life is structured. Instead of forcing Muslims to squeeze prayers into a secular calendar, Waqqit generates a personalized daily schedule — tasks, rest, routines, and focus blocks — that flows naturally between prayer windows. The system respects that energy, capacity, and circumstances change daily, offering one-tap adaptability (Late / Emergency / Low Energy) so users never feel punished for being human. All schedule generation happens externally; the WordPress plugin only displays and manages pre-computed plans.
---
## 2. Core Value Proposition
| For | Who | Waqqit Is | Unlike |
|---|---|---|---|
| Practicing Muslims | Who struggle to reconcile prayer times with productivity tools | A planning system that **starts from salah** and builds the day around it | Generic calendars that treat prayers as "events" to be squeezed in |
**One sentence:** Waqqit turns your prayer times into the backbone of your day, not an interruption to it.
---
## 3. The Day Backbone — Prayers as Anchors
### 3.1 Prayer Window Calculation
Each prayer creates a **15-minute protected window** calculated as follows:
| Step | Rule | Example (Dhuhr adhan at 12:07) |
|---|---|---|
| 1. Raw adhan time | From prayer-times API or user override | `12:07` |
| 2. Round to nearest 5 | `round(adhan / 5) * 5` | `12:05` |
| 3. Window start | Rounded time − 5 minutes | `12:00` |
| 4. Window end | Rounded time + 10 minutes | `12:15` |
| 5. Total window | Fixed 15 minutes | `12:00 – 12:15` |
### 3.2 Five Anchors Structure
| Anchor | Typical Range | Window | Role in Day |
|---|---|---|---|
| Fajr | 04:30 – 06:00 | 15 min | Day start. Morning routine follows. |
| Dhuhr | 12:00 – 13:30 | 15 min | Midday reset. Splits AM/PM focus. |
| Asr | 15:00 – 17:00 | 15 min | Afternoon checkpoint. Energy shift. |
| Maghrib | 17:30 – 20:30 | 15 min | Evening transition. Family/wind-down. |
| Isha | 19:00 – 22:00 | 15 min | Night anchor. Sleep prep follows. |
### 3.3 Backbone Rules
| Rule | Detail |
|---|---|
| Immovable | Prayer windows cannot be moved, shortened, or overlapped by tasks |
| Between-prayer blocks | All tasks, routines, and breaks are scheduled in gaps between prayer windows |
| Sleep window | User-defined (e.g., 23:00–05:00). No tasks scheduled inside sleep. |
| Buffer zones | Optional 5-min transition buffer after each prayer window before tasks begin |
| Seasonal adaptation | Prayer times shift with seasons; schedule regenerates daily using fresh times |
---
## 4. UX Principles
### 4.1 Mercy — No Punishment
| Principle | Implementation |
|---|---|
| No streaks | Never display streak counters. A missed day has zero consequence in the UI. |
| No red shame | Incomplete tasks show as neutral (grey), never red or negative. |
| Gentle language | "Not yet" instead of "Missed". "Try again tomorrow" instead of "Failed". |
| Automatic rollover | Uncompleted tasks quietly roll to the next day — no guilt prompt. |
| Completion is optional | The schedule is a suggestion. The user is never "behind". |
### 4.2 Progressive Disclosure
| Level | What the user sees | When |
|---|---|---|
| Level 0 | "Today's plan" — a single timeline | First use, onboarding complete |
| Level 1 | Task editing, manual add | After 3 days of usage |
| Level 2 | Templates, recurring tasks | User explicitly enables |
| Level 3 | Analytics, weekly view, export | User explicitly enables |
No feature is shown before the user is ready. Complexity is earned, never imposed.
### 4.3 Privacy-First
| Rule | Detail |
|---|---|
| Local data | All user schedule data stored in WordPress database under user's control |
| No external tracking | Zero analytics pixels, no third-party scripts, no CDN calls from plugin |
| No AI on device | AI generation happens externally; plugin stores only the result |
| User owns data | Full export (JSON) available. Delete account removes everything. |
| No social features | No sharing, no leaderboards, no public profiles |
### 4.4 Adaptability-First
Three one-tap buttons available on every daily schedule:
| Button | Trigger | What Happens |
|---|---|---|
| **🕐 Late** | User woke up late or started day late | Regenerates remaining schedule from current time. Drops lowest-priority tasks. Preserves all remaining prayer windows. |
| **🚨 Emergency** | Unexpected disruption (sick child, urgent work) | Clears all optional tasks. Keeps only prayers + flagged essentials. Shows "Take care, plan again when ready." |
| **🔋 Low Energy** | User feels exhausted or overwhelmed | Halves task durations. Adds 10-min rest blocks between tasks. Replaces intense tasks with lighter alternatives if tagged. |
**Core belief:** A plan that cannot adapt to real life is not a plan — it is a source of guilt.
---
## 5. Feature Scope
### 5.1 MVP (Stage 1–5)
| Feature | Description | Stage |
|---|---|---|
| Prayer-time backbone | 5 anchors with 15-min windows, sourced from API or user override | 2 |
| Daily schedule generation | AI-generated plan between prayer windows, cached per user per day | 2–3 |
| My Day timeline | Vertical timeline shortcode on Bricks page showing today's schedule | 4–5 |
| Task completion toggle | Mark tasks done/not-done with one tap | 4 |
| Adaptability buttons | Late / Emergency / Low Energy — one-tap schedule adjustment | 4 |
| Onboarding wizard | 4-step: location → sleep window → priorities → first schedule | 5 |
| Settings page | wp-admin page: location, calculation method, sleep window, preferences | 4 |
| Skeleton loading | Perceived performance while schedule loads | 5 |
| RTL + LTR support | Full bidirectional layout with CSS Logical Properties | 5 |
| REST API | `/health`, `/generate`, `/instances` endpoints with nonce auth | 4 |
### 5.2 Post-MVP
| Feature | Description | Priority |
|---|---|---|
| Templates | Reusable day templates (Work Day, Weekend, Ramadan, Travel) | P1 |
| Recurring tasks | Tasks that repeat on schedule (daily adhkar, weekly review) | P1 |
| Weekly view | 7-day overview showing adherence patterns (no streaks) | P2 |
| Focus mode | Timer-based focus blocks between prayers with ambient state | P2 |
| Habit tracker | Weekly grid (M–Su) for tracking habits — no streak pressure | P2 |
| Export / backup | JSON export of all user data | P2 |
| Multi-language | Arabic, Urdu, Malay, Turkish, French UI translations | P2 |
| Family mode | Shared household schedule (parent sees children's plans) | P3 |
| Offline support | Service worker for PWA-like offline access to today's schedule | P3 |
| Mobile app | Flutter app consuming the same REST API | P3 |
---
## 6. Success Metrics
### 6.1 Activation
| Metric | Target | Measurement |
|---|---|---|
| Onboarding completion rate | ≥ 80% | Users who finish all 4 onboarding steps ÷ users who start step 1 |
| First schedule generated | ≥ 75% | Users who see a generated schedule within 24h of install |
| Time to first schedule | ≤ 3 minutes | From plugin activation to first My Day view |
### 6.2 Weekly Planning
| Metric | Target | Measurement |
|---|---|---|
| Weekly active planners | ≥ 60% of activated users | Users who view My Day ≥ 3 days in a rolling 7-day window |
| Schedule regeneration rate | ≤ 2× per day average | Number of regenerate/adapt calls ÷ active days (low = good initial fit) |
| Adaptability button usage | Tracked, no target | Distribution across Late / Emergency / Low Energy — informs defaults |
### 6.3 Adherence Without Shame
| Metric | Target | Measurement |
|---|---|---|
| Task completion rate | Tracked, **never shown to user** | Backend-only metric for schedule quality tuning |
| Return after gap | ≥ 50% | Users who return within 7 days after a 3+ day absence |
| Uninstall rate (30-day) | ≤ 20% | Users who deactivate plugin within 30 days of activation |
| Sentiment (qualitative) | Positive | Periodic survey: "Does Waqqit make your day feel easier?" |
**Critical rule:** No metric that measures adherence is ever surfaced to the user. Metrics exist to improve the product, not to judge the person.
---
## 7. Non-Goals (Explicit Exclusions)
| Exclusion | Reason |
|---|---|
| Social features | Privacy-first. No sharing, comparing, or competing. |
| Gamification | No points, badges, levels, or streaks. Contradicts mercy principle. |
| AI in plugin runtime | P0 constraint. Plugin is a consumer of pre-computed results only. |
| Generic calendar sync | MVP focuses on standalone experience. Calendar sync is post-MVP P3. |
| Notification spam | No push notifications in MVP. If added later: max 1/day, user-controlled. |
---
*End of Waqqit Product Brief*
