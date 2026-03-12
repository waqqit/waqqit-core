# Waqqit — User Flows & Wireflows (Web + Mobile)
**Version:** 1.0  
**Date:** 2026-03-08  
**Scope:** All modules — MVP and post-MVP
---
## 1. Onboarding Flows
### 1.1 Quick Onboarding (≤ 90 seconds)
| Step | Screen | Content | Primary CTA | Notes |
|---|---|---|---|---|
| 1 | Welcome | "Your prayers. Your plan. Your day." + illustration | Get Started | Skip link → defaults applied |
| 2 | Location | Auto-detect location via browser API + manual override | Confirm Location | Fallback: city search input |
| 3 | Prayer Method | Calculation method picker (MWL, ISNA, Umm Al-Qura, etc.) | Continue | Default: nearest match to location |
| 4 | Sleep Window | Two time pickers: bedtime + wake-up | Generate My Day | Default: 23:00–05:00 |
| — | Redirect | — | — | → `/app/today/` with first schedule |
**States:**
- **Loading:** Skeleton pulse on location detection
- **Error:** "Can't detect location — please enter your city" with search input
- **Empty:** N/A (always has defaults)
### 1.2 Standard Onboarding (≤ 3 minutes)
Extends Quick with two additional steps inserted between steps 3 and 4:
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 3b | Priorities | Select top 3 life areas: Work, Study, Quran, Health, Family, Self-improvement | Continue |
| 3c | Day Shape | "What does your typical day look like?" — pick template: Student / Employee / Caregiver / Flexible | Continue |
### 1.3 Advanced Onboarding (power users)
Adds after Standard step 3c:
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 3d | Modules | Toggle on/off: Goals, Habits, Quran, Workout, Athkar, Relationships | Continue |
| 3e | Import | Import tasks from JSON / connect Google Calendar (post-MVP) | Skip or Import |
---
## 2. Today / My Day Flow
### 2.1 View Today's Schedule
```
Open app → /app/today/
  ├── Loading: skeleton timeline (5 prayer blocks + placeholder tasks)
  ├── Empty (no schedule): "Let's build your first day" → CTA: Generate Schedule
  └── Populated:
       ├── Morning header (date, greeting, weather)
       ├── Adaptability bar [Late] [Emergency] [Low Energy]
       ├── Fajr anchor block (time, status)
       │   └── Morning tasks (between Fajr–Dhuhr)
       ├── Dhuhr anchor block
       │   └── Afternoon tasks (Dhuhr–Asr)
       ├── Asr anchor block
       │   └── Late afternoon tasks (Asr–Maghrib)
       ├── Maghrib anchor block
       │   └── Evening tasks (Maghrib–Isha)
       ├── Isha anchor block
       │   └── Night wind-down tasks (Isha–Sleep)
       └── Sleep marker ("Rest well. Tomorrow is a new day.")
```
### 2.2 Task Interaction on Timeline
| Action | Gesture | Result | Screen Change |
|---|---|---|---|
| Complete task | Tap checkbox | Checkbox fills, text muted, subtle ✓ animation | Inline update |
| Undo complete | Tap filled checkbox | Reverts to unchecked | Inline update |
| View detail | Tap task label | Bottom sheet (mobile) / side panel (desktop) with full task info | Sheet/Panel opens |
| Edit task | Tap edit icon in detail | Inline edit fields appear | Same sheet/panel |
| Reorder task | Long-press + drag | Task moves within its prayer block | Drag ghost + drop zone |
| Quick-add task | Tap "+" in any block | Inline input field appears in that prayer block | Inline expansion |
### 2.3 Adaptability Actions
#### 🕐 Late
```
Tap [Late] → Confirmation: "Adjust schedule from now?"
  ├── Confirm → Loading spinner (1–2s)
  │   └── Timeline regenerates:
  │       - Past prayer blocks greyed out
  │       - Remaining tasks redistributed
  │       - Lowest-priority tasks dropped (shown in "Moved to tomorrow" toast)
  └── Cancel → No change
```
**States:**
- **Loading:** "Recalculating your day…" overlay with spinner
- **Error:** "Couldn't adjust — try again" toast with retry
- **Success:** Timeline refreshes + toast "Schedule adjusted. You've got this."
#### 🚨 Emergency
```
Tap [Emergency] → Confirmation: "Clear optional tasks? Only prayers + essentials remain."
  ├── Confirm → Timeline simplifies:
  │   - Only prayer anchors + tasks tagged "essential"
  │   - Message: "Take care. Plan again when you're ready."
  │   - [Restore Full Schedule] button appears at bottom
  └── Cancel → No change
```
#### 🔋 Low Energy
```
Tap [Low Energy] → No confirmation needed (instant)
  └── Timeline adjusts:
      - Task durations halved
      - 10-min rest blocks inserted between tasks
      - Intense tasks replaced with lighter alternatives (if tagged)
      - Visual: softer colours, reduced density
      - [Restore Normal] button at top
```
---
## 3. Tasks CRUD Flow
### 3.1 Task List View (`/app/tasks/`)
```
/app/tasks/
  ├── Loading: skeleton list (8 rows)
  ├── Empty: illustration + "No tasks yet" + [Add Your First Task]
  └── Populated:
       ├── Filter bar: [All] [Today] [Upcoming] [Completed] + search
       ├── Sort: Due date / Priority / Prayer block / Manual
       ├── Task rows:
       │   ├── Checkbox | Title | Tags | Priority dot | Due indicator
       │   └── Swipe left → Delete | Swipe right → Complete (mobile)
       └── FAB / bottom bar: [+ New Task]
```
### 3.2 Create Task
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 1 | New Task sheet | Title input (required) | Save |
| 2 | Optional fields expand | Duration, priority (Low/Med/High), tags, notes, prayer block preference | Save |
| 3 | Schedule placement | "When should this happen?" — Auto (system decides) / Manual (pick prayer block) | Save |
| — | Confirmation | Toast: "Task added" with [Undo] | — |
**States:**
- **Loading:** Save button shows spinner
- **Error:** Inline validation — "Title is required" under empty field
- **Success:** Toast + task appears in list with highlight animation
### 3.3 Edit Task
```
Tap task → Detail sheet/panel
  ├── All fields editable inline
  ├── [Delete] at bottom (red text, no icon)
  │   └── Confirm dialog: "Remove this task?" [Remove] [Keep]
  └── Changes auto-save on field blur (no explicit save button)
```
### 3.4 Place Task into Schedule
```
From task detail → "Schedule" section:
  ├── Auto-place: System assigns to optimal prayer block based on priority + energy
  ├── Pick block: Dropdown → Fajr–Dhuhr / Dhuhr–Asr / Asr–Maghrib / Maghrib–Isha / Isha–Sleep
  ├── Pick time: Optional specific start time within block
  └── Recurring: None / Daily / Weekdays / Weekly / Custom
```
---
## 4. Templates Flow
### 4.1 Browse Templates (`/app/templates/`)
```
/app/templates/
  ├── Loading: skeleton grid (6 cards)
  ├── Empty: "No templates yet" + [Browse Library]
  └── Populated:
       ├── Tab bar: [My Templates] [Library]
       ├── Library tab:
       │   ├── Filter: Category (Work, Ramadan, Student, Weekend, Travel)
       │   ├── Template cards: Title, description, task count, prayer coverage indicator
       │   └── Tap card → Template detail
       └── My Templates tab:
           ├── Applied templates with [Active] badge
           └── Saved/customized templates
```
### 4.2 Apply Template
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 1 | Template detail | Preview: task list organized by prayer block, total duration, description | Use This Template |
| 2 | Customization | Toggle tasks on/off, adjust durations, change prayer block assignments | Apply |
| 3 | Conflict check | "This will replace your current schedule for today. Continue?" | Replace / Merge / Cancel |
| — | Success | Toast: "Template applied" → redirect to `/app/today/` | — |
### 4.3 Create Custom Template
```
[+ Create Template] → Template editor:
  ├── Name + description
  ├── Add tasks to prayer blocks (drag or select)
  ├── Set default durations and priorities
  ├── [Save as Template]
  └── Success: appears in My Templates tab
```
---
## 5. Goals Flow (`/app/goals/`)
### 5.1 Goals Overview
```
/app/goals/
  ├── Loading: skeleton cards
  ├── Empty: "What would you like to achieve?" + [Set Your First Goal]
  └── Populated:
       ├── Time horizon tabs: [Year] [Month] [Week]
       ├── Year tab:
       │   └── Goal cards with progress bar (percentage, never streak)
       ├── Month tab:
       │   └── Monthly goals linked to yearly parent
       └── Week tab:
           └── Weekly goals → linked tasks visible
```
### 5.2 Create Goal
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 1 | New Goal sheet | Title, description, time horizon (Year/Month/Week) | Next |
| 2 | Break down | "How will you achieve this?" → add sub-goals or link existing tasks | Save |
| 3 | Optional: milestones | Add checkpoints with target dates (no punishment for missing) | Save |
**States:**
- **Empty milestones:** "You can add milestones later — no pressure."
- **Overdue milestone:** Neutral grey indicator, never red. Label: "This one slipped — adjust or carry forward?"
### 5.3 Goal Detail
```
Tap goal → Detail view:
  ├── Progress: visual bar (green fill, grey remainder — never red)
  ├── Linked tasks: list with completion status
  ├── Sub-goals: nested list
  ├── Notes: free-text journal for reflections
  ├── [Edit] [Archive] (no delete — archive preserves history)
  └── Mercy note: "Progress isn't linear. Every step counts."
```
---
## 6. Habits & Trackers Flow (`/app/trackers/`)
### 6.1 Tracker Overview
```
/app/trackers/
  ├── Loading: skeleton grid
  ├── Empty: "Track what matters to you" + [Add First Habit]
  └── Populated:
       ├── Weekly grid: Mon–Sun columns, habit rows
       ├── Cell states: ○ (not done) → ● (done) — tap to toggle
       ├── No streaks displayed. No streak counters. No fire icons.
       ├── Weekly summary: "You showed up X days this week" (neutral tone)
       └── [+ Add Habit]
```
### 6.2 Create Habit
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 1 | New Habit sheet | Name, frequency (Daily / Weekdays / Custom days), prayer block preference | Save |
| 2 | Optional | Reminder preference (none / gentle / persistent), category tag | Save |
### 6.3 Privacy & Mercy Rules
| Rule | Implementation |
|---|---|
| No streaks | Grid shows current week only. No cumulative counters. |
| No shame colours | Missed days: light grey circle. Completed: filled circle. No red. |
| No public data | Habit data never leaves device / user's database |
| Gentle language | "Missed" → "Not yet". Weekly: "You did great showing up X days." |
| History is private | Past weeks accessible only via explicit "View history" — never auto-shown |
---
## 7. Quran Module Flow (`/app/quran/`)
### 7.1 Module Overview
```
/app/quran/
  ├── Loading: skeleton with Bismillah placeholder
  ├── Empty: "Begin your Quran journey" + [Set Up]
  └── Populated:
       ├── Tabs: [Daily Reading] [Hifz Plan] [Revision]
       ├── Daily Reading:
       │   ├── Current position: Surah name, ayah range, juz
       │   ├── Today's portion highlighted
       │   ├── [Mark as Read] → advances position
       │   └── "Read at your own pace. No deadlines."
       ├── Hifz Plan:
       │   ├── Current memorization target (surah/page)
       │   ├── New memorization + revision schedule
       │   ├── Progress: pages memorized (visual, no percentage pressure)
       │   └── [Today's Hifz Task] links to My Day timeline
       └── Revision:
           ├── Spaced repetition queue (which surahs to revise today)
           ├── [Mark Revised] per surah
           └── "Revision is a lifelong journey. Take it easy."
```
### 7.2 Set Up Quran Plan
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 1 | Goal picker | "What's your Quran goal?" — Read daily / Memorize / Both | Next |
| 2 | Daily reading | Pages per day (default: 2) or "Finish in X months" calculator | Next |
| 3 | Hifz (if selected) | Current progress: "I've memorized up to ___" (surah picker) | Next |
| 4 | Schedule preference | Which prayer block for Quran? (Default: Fajr–Dhuhr) | Save |
---
## 8. Prayer Module Flow (`/app/prayers/`)
### 8.1 Prayer Dashboard
```
/app/prayers/
  ├── Loading: skeleton prayer cards
  ├── Populated:
  │   ├── Today's prayers: 5 cards (Fajr, Dhuhr, Asr, Maghrib, Isha)
  │   │   ├── Status: ○ Not yet / ● Prayed / ◐ Prayed late
  │   │   ├── Time window displayed
  │   │   └── Tap → toggle status (3-state cycle)
  │   ├── Sunnah prayers: optional toggle per prayer (shown if user enables)
  │   ├── Weekly view: 7-column grid, 5 rows (prayers × days)
  │   └── No judgement language anywhere
  └── [Settings] → prayer calculation preferences
```
### 8.2 Missed Prayers (Qadha) — Flexible Handling
```
Missed prayer detected (past prayer time, not marked):
  ├── No automatic popup or notification
  ├── Status remains "Not yet" (neutral)
  ├── End of day: gentle prompt (optional, user enables in settings):
  │   "You have unmarked prayers today. Would you like to update them?"
  │   ├── [Update Now] → prayer status sheet
  │   ├── [Skip] → stays as "Not yet" — no consequence
  │   └── [Don't Ask Again] → disables prompt
  └── Qadha tracker (optional module):
      ├── User logs estimated missed prayers from past
      ├── System suggests 1–2 qadha prayers per day (adjustable)
      └── "Every prayer made up is a gift to yourself."
```
### 8.3 Prayer States
| State | Visual | Label | Colour |
|---|---|---|---|
| Upcoming | Outlined circle | "Upcoming" | Muted foreground |
| Not yet (past time) | Outlined circle | "Not yet" | Muted (never red) |
| Prayed on time | Filled circle | "Prayed" | Primary (green/teal) |
| Prayed late | Half-filled circle | "Prayed (late)" | Accent (warm, not red) |
| In mosque | Filled circle + mosque icon | "In congregation" | Primary + badge |
---
## 9. Athkar & Routines Flow (`/app/athkar/`)
### 9.1 Overview
```
/app/athkar/
  ├── Loading: skeleton list
  ├── Empty: "Add your daily athkar" + [Browse Defaults]
  └── Populated:
       ├── Sections: [Morning] [Evening] [After Prayer] [Custom]
       ├── Each section:
       │   ├── Athkar items with counter (tap to increment)
       │   ├── Target count per item (e.g., SubhanAllah ×33)
       │   ├── Progress ring per item
       │   └── Section completion: "All done ✓" (no fanfare, just gentle check)
       └── [+ Add Custom Dhikr]
```
### 9.2 Routines
```
/app/routines/ (or tab within Athkar)
  ├── Morning routine checklist
  ├── Evening routine checklist
  ├── Custom routines (user-created)
  ├── Each item: tap to check off
  └── Linked to My Day timeline at appropriate prayer blocks
```
---
## 10. Workout & Health Flow (`/app/health/`)
### 10.1 Overview
```
/app/health/
  ├── Loading: skeleton cards
  ├── Empty: "Your body is an amanah" + [Set Up Health Goals]
  └── Populated:
       ├── Today's workout (if scheduled): type, duration, prayer block
       ├── Water intake tracker: tap circles (8 glasses default)
       ├── Sleep quality: simple 3-state (Good / Okay / Poor) — logged at wake-up
       ├── Weekly summary: days active (no streak)
       └── [+ Log Workout]
```
### 10.2 Log Workout
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 1 | Type picker | Walk, Run, Gym, Swim, Sport, Yoga, Other | Next |
| 2 | Details | Duration, intensity (Light/Moderate/Intense), notes | Save |
| — | Success | Toast: "Workout logged" + appears on timeline | — |
---
## 11. Language & Skills Flow (`/app/skills/`)
### 11.1 Overview
```
/app/skills/
  ├── Loading: skeleton
  ├── Empty: "What are you learning?" + [Add Skill]
  └── Populated:
       ├── Skill cards: Arabic, Tajweed, Programming, etc.
       ├── Per skill:
       │   ├── Current level / resource
       │   ├── Daily study target (minutes)
       │   ├── This week: X sessions completed
       │   └── [Log Study Session]
       └── [+ Add New Skill]
```
### 11.2 Study Session
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 1 | Log session | Skill (pre-selected), duration, what you covered (free text) | Save |
| — | Success | Toast + session appears in history | — |
---
## 12. Relationships / Personal CRM Flow (`/app/relationships/`)
### 12.1 Overview
```
/app/relationships/
  ├── Loading: skeleton list
  ├── Empty: "Nurture your relationships" + [Add Person]
  └── Populated:
       ├── Contact cards: Name, relationship type, last interaction
       ├── Filter: Family / Friends / Community / Professional
       ├── Sort: Last contacted / Name / Upcoming events
       ├── Gentle reminders: "It's been a while since you connected with [Name]"
       │   └── No guilt: "When you're ready" appended
       └── [+ Add Person]
```
### 12.2 Add / Edit Person
| Step | Screen | Content | Primary CTA |
|---|---|---|---|
| 1 | New Contact sheet | Name, relationship type, preferred contact method | Save |
| 2 | Optional | Birthday (Hijri/Gregorian), notes, interaction frequency goal | Save |
### 12.3 Log Interaction
```
Tap contact → Detail:
  ├── Interaction history (date, type, notes)
  ├── [Log Interaction]:
  │   ├── Type: Call / Visit / Message / Gift / Dua
  │   ├── Notes (optional)
  │   └── Save → updates "last contacted"
  └── Privacy: all data local, no contact sync, no phone access
```
---
## 13. Insights & Reports Flow (`/app/insights/`)
### 13.1 Overview
```
/app/insights/
  ├── Loading: skeleton charts
  ├── Empty (< 7 days data): "Keep using Waqqit — insights appear after your first week"
  ├── Populated:
  │   ├── Time period: [This Week] [This Month] [Custom Range]
  │   ├── Cards:
  │   │   ├── Prayer consistency: visual dots grid (not percentage)
  │   │   ├── Task completion pattern: which prayer blocks are most productive
  │   │   ├── Energy distribution: when you use Low Energy / Late most
  │   │   ├── Quran progress: pages read this period
  │   │   ├── Top categories: where your time went
  │   │   └── Adaptability usage: how often you adjusted
  │   ├── Tone: observational, never judgemental
  │   │   ├── ✅ "You tend to be most productive between Dhuhr and Asr"
  │   │   └── ❌ "You only completed 40% of your tasks"
  │   └── [Export Report] → JSON / PDF (post-MVP)
  └── Privacy: insights computed locally, never sent externally
```
### 13.2 Mercy Rules for Insights
| Rule | Implementation |
|---|---|
| No completion percentages | Use qualitative language: "Most days", "Some days", "Occasionally" |
| No comparison | Never compare weeks against each other with better/worse framing |
| No ranking | No "your best week" / "your worst week" |
| Opt-in only | Insights page is Level 3 progressive disclosure — user explicitly enables |
| Positive framing | Lead with what was done, not what was missed |
---
## 14. Settings Flow (`/app/settings/`)
### 14.1 Settings Sections
```
/app/settings/
  ├── Prayer Settings
  │   ├── Location (auto-detect + manual override)
  │   ├── Calculation method (MWL, ISNA, Umm Al-Qura, Egyptian, Karachi, etc.)
  │   ├── Asr calculation (Shafi / Hanafi)
  │   ├── Manual time adjustments per prayer (+/- minutes)
  │   ├── Mosque name (optional label for prayer blocks)
  │   └── Hijri date adjustment (+/- 1 day)
  │
  ├── Schedule Settings
  │   ├── Sleep window (bedtime + wake time)
  │   ├── Buffer after prayer (0 / 5 / 10 / 15 min)
  │   ├── Default task duration (15 / 30 / 45 / 60 min)
  │   ├── Low Energy defaults (duration multiplier, rest block length)
  │   └── Modules enabled/disabled toggle list
  │
  ├── Privacy & Data
  │   ├── Data storage info ("Your data is stored locally")
  │   ├── [Export All Data] → JSON download
  │   ├── [Delete All Data] → confirmation dialog → irreversible
  │   ├── Analytics opt-in (default: off)
  │   └── End-of-day prayer prompt toggle
  │
  ├── Profile
  │   ├── Display name
  │   ├── Email (for account recovery)
  │   ├── Language (English, Arabic, Urdu, Turkish, Malay, French)
  │   ├── Direction override (Auto / LTR / RTL)
  │   └── Theme (Light / Dark / System)
  │
  ├── Sync (post-MVP)
  │   ├── Google Calendar sync toggle
  │   ├── Cross-device sync status
  │   └── Conflict resolution preference (Local wins / Remote wins / Ask)
  │
  └── About
      ├── App version
      ├── [Privacy Policy] link
      ├── [Terms of Service] link
      └── [Contact Support]
```
### 14.2 Settings Interaction Pattern
| Action | Behaviour |
|---|---|
| Toggle change | Instant save, no submit button. Toast: "Setting updated" |
| Text field change | Save on blur. Spinner while saving. |
| Destructive action (Delete Data) | Two-step confirm: dialog → type "DELETE" → confirm button |
| Location change | Triggers prayer time recalculation → schedule regeneration |
| Calculation method change | Same as location change |
---
## 15. Global States Reference
### 15.1 Loading States
| Context | Pattern |
|---|---|
| Page load | Full skeleton matching page layout (prayer blocks, task rows, cards) |
| Action (save/delete) | Button spinner + disabled state |
| Schedule regeneration | Overlay: "Recalculating your day…" with gentle animation |
| Data fetch | Skeleton rows/cards matching expected content shape |
### 15.2 Empty States
| Context | Message | CTA |
|---|---|---|
| No schedule | "Let's build your first day" | Generate Schedule |
| No tasks | "No tasks yet — and that's okay" | Add Your First Task |
| No goals | "What would you like to achieve?" | Set Your First Goal |
| No habits | "Track what matters to you" | Add First Habit |
| No templates | "Templates help you plan faster" | Browse Library |
| No contacts | "Nurture your relationships" | Add Person |
| No insights (< 7 days) | "Keep going — insights appear after your first week" | — |
### 15.3 Error States
| Context | Message | Action |
|---|---|---|
| Network failure | "Something went wrong. Your data is safe." | [Try Again] |
| Prayer API failure | "Using cached prayer times. Check connection." | Auto-retry in background |
| Save failure | "Couldn't save — please try again" | [Retry] on the action |
| Schedule generation failure | "Couldn't generate schedule. Using yesterday's plan." | [Retry] + fallback |
| Location detection failure | "Please enter your city manually" | City search input |
### 15.4 Responsive Breakpoints
| Breakpoint | Layout | Navigation |
|---|---|---|
| Mobile (< 768px) | Single column, bottom sheet modals | Bottom tab bar (Today, Tasks, More) |
| Tablet (768–1024px) | Two-column where appropriate, side sheets | Sidebar collapsed + hamburger |
| Desktop (> 1024px) | Sidebar + main content + optional right panel | Full sidebar always visible |
---
## 16. Navigation Flow Summary
```
Bottom bar (mobile) / Sidebar (desktop):
  ├── Today (/app/today/) — always visible
  ├── Tasks (/app/tasks/) — L1+
  ├── More → expands to:
  │   ├── Templates (/app/templates/) — L2+
  │   ├── Goals (/app/goals/) — L2+
  │   ├── Trackers (/app/trackers/) — L2+
  │   ├── Quran (/app/quran/) — L2+
  │   ├── Prayers (/app/prayers/) — L0 (always available)
  │   ├── Athkar (/app/athkar/) — L2+
  │   ├── Health (/app/health/) — L2+
  │   ├── Skills (/app/skills/) — L2+
  │   ├── Relationships (/app/relationships/) — L2+
  │   ├── Insights (/app/insights/) — L3+
  │   └── Settings (/app/settings/) — L0 (always available)
  └── Profile avatar → Settings shortcut
```
---
*End of Waqqit User Flows & Wireflows*
