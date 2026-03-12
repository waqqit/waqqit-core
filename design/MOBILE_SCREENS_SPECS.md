# Waqqit Mobile Screen Design Specifications
**Version:** 1.0  
**Date:** 2026-03-09  
**Platform:** Flutter (iOS + Android)  
**Design System:** Waqqit Design System v1.0
---
## Table of Contents
1. [Global Mobile Patterns](#1-global-mobile-patterns)
2. [Onboarding Flow](#2-onboarding-flow)
3. [Today / My Day](#3-today--my-day)
4. [Tasks](#4-tasks)
5. [Templates](#5-templates)
6. [Trackers](#6-trackers)
7. [Goals](#7-goals)
8. [Insights](#8-insights)
9. [Settings](#9-settings)
10. [Module: Quran](#10-module-quran)
11. [Module: Prayer](#11-module-prayer)
12. [Module: Athkar](#12-module-athkar)
13. [Module: Workout](#13-module-workout)
14. [Module: Language](#14-module-language)
15. [Module: Relationships](#15-module-relationships)
---
## 1. Global Mobile Patterns
### 1.1 Device Targets
| Platform | Min OS | Screen Sizes |
|----------|--------|--------------|
| iOS | 15.0+ | 375×667 (SE) to 430×932 (Pro Max) |
| Android | API 26+ | 360×640 to 412×915 |
### 1.2 Safe Areas
```
┌─────────────────────────────────────┐
│ Status Bar (Dynamic Island/Notch)  │ 44-59px iOS / 24-48px Android
├─────────────────────────────────────┤
│                                     │
│         Content Area                │
│                                     │
├─────────────────────────────────────┤
│ Bottom Navigation                   │ 64px + home indicator (34px iOS)
└─────────────────────────────────────┘
```
### 1.3 Bottom Navigation Bar
**Height:** 64px (+ safe area)  
**Background:** `--color-bg-card` with `--shadow-md` top  
**Items:** 5 maximum
| Icon | Label | Route |
|------|-------|-------|
| 🏠 Home | Today | `/today` |
| ☑️ Tasks | Tasks | `/tasks` |
| 📋 Templates | Templates | `/templates` |
| 📊 Insights | Insights | `/insights` |
| ⚙️ More | Settings | `/settings` |
**Active State:**
- Icon: `--color-primary-500`
- Label: `--color-primary-500`, `--font-medium`
- Background pill: `--color-primary-50`, 24px height, `--radius-full`
**Inactive State:**
- Icon: `--color-neutral-400`
- Label: `--color-neutral-500`, `--font-regular`
### 1.4 Top App Bar
**Height:** 56px  
**Padding:** 16px horizontal  
**Background:** `--color-bg-page`
```
┌─────────────────────────────────────────────────┐
│ [←]  Page Title                    [Action] [⋮] │
└─────────────────────────────────────────────────┘
```
| Element | Spec |
|---------|------|
| Back button | 24px icon, 44×44 touch target |
| Title | `--text-lg`, `--font-semibold`, `--color-text-primary` |
| Actions | 24px icons, 44×44 touch targets, max 2 visible |
| Overflow | 3-dot menu for additional actions |
### 1.5 Offline/Sync Status UI
**Position:** Below top app bar, full width  
**Height:** 40px when visible
| State | Background | Icon | Text |
|-------|------------|------|------|
| Offline | `--color-warning-50` | ⚡ cloud-off | "You're offline. Changes will sync when connected." |
| Syncing | `--color-primary-50` | 🔄 (animated) | "Syncing..." |
| Sync Error | `--color-danger-50` | ⚠️ | "Sync failed. Tap to retry." |
| Synced | Hidden (auto-dismiss) | ✓ | — |
**Offline Behavior:**
- All reads work from local SQLite cache
- Writes queue in local storage
- Queue badge shows pending count
- Auto-sync on reconnection
### 1.6 Privacy Mode
**Trigger:** Triple-tap on prayer time or shake gesture  
**Duration:** Until manual exit or 5-minute timeout
| Element | Normal | Privacy Mode |
|---------|--------|--------------|
| Task names | Visible | "••••••••" |
| Prayer times | Visible | Visible (non-sensitive) |
| Tracker data | Visible | Hidden (--) |
| Goal progress | Visible | "Progress hidden" |
| Insights charts | Visible | Blurred overlay |
**Visual Indicator:**
- Status bar: 🔒 icon
- Screen overlay: Subtle frosted glass on sensitive areas
- Exit: Tap lock icon or biometric unlock
### 1.7 Touch Targets
| Element | Min Size | Spacing |
|---------|----------|---------|
| Buttons | 44×44px | 8px between |
| List items | 48px height | — |
| Checkboxes | 44×44px touch, 20px visual | 12px from text |
| Icons (tappable) | 44×44px touch, 24px visual | 8px between |
### 1.8 Loading States
**Skeleton Pattern:**
```
┌─────────────────────────────────────┐
│ ████████████ (12px height)          │ Title skeleton
│ ████████████████████ (10px)         │ Subtitle skeleton
├─────────────────────────────────────┤
│ [████] ██████████████               │ Row skeleton
│ [████] ██████████████               │
│ [████] ██████████████               │
└─────────────────────────────────────┘
```
- Pulse animation: 1.5s ease-in-out infinite
- Color: `--color-neutral-200` → `--color-neutral-100`
- Border radius: Match target component
### 1.9 Error States
**Full-Screen Error:**
```
┌─────────────────────────────────────┐
│                                     │
│            [Icon: ⚠️]               │
│                                     │
│     Something went wrong            │ --text-xl, --font-semibold
│                                     │
│   We couldn't load your data.       │ --text-base, --color-text-secondary
│   Check your connection and try     │
│   again.                            │
│                                     │
│        [ Try Again ]                │ Primary button
│                                     │
└─────────────────────────────────────┘
```
**Inline Error:**
- Red border on affected component
- Error text below: `--text-sm`, `--color-danger-700`
- Icon: ⚠️ 16px inline
### 1.10 Empty States
**Pattern:**
```
┌─────────────────────────────────────┐
│                                     │
│         [Illustration]              │ 120×120px, muted colors
│                                     │
│       No tasks yet                  │ --text-lg, --font-semibold
│                                     │
│   Add your first task to start      │ --text-sm, --color-text-secondary
│   organizing your day.              │
│                                     │
│      [ + Add Task ]                 │ Primary button
│                                     │
└─────────────────────────────────────┘
```
---
## 2. Onboarding Flow
### 2.1 Splash Screen
**Purpose:** Brand introduction while app initializes
**Wireframe:**
```
┌─────────────────────────────────────┐
│                                     │
│                                     │
│                                     │
│           [Waqqit Logo]             │ 80×80px
│                                     │
│            Waqqit                   │ --text-3xl, --font-bold
│     Your Time, Your Purpose         │ --text-base, --color-text-secondary
│                                     │
│                                     │
│           [Spinner]                 │ 24px, --color-primary-500
│                                     │
└─────────────────────────────────────┘
```
**Specs:**
- Background: `--color-bg-page`
- Logo: Centered, animated scale-in (0.8→1.0, 300ms)
- Duration: 2 seconds max, or until data ready
---
### 2.2 Welcome / Feature Tour
**Purpose:** Introduce core value proposition
**Screen Count:** 3 screens (swipeable)
**Wireframe (Screen 1):**
```
┌─────────────────────────────────────┐
│                          [ Skip ]   │ --text-sm, --color-primary-500
│                                     │
│        [Illustration]               │ 240×200px
│     (Person with prayer beads)      │
│                                     │
│    Plan Around What Matters         │ --text-2xl, --font-bold
│                                     │
│   Your salah times anchor your      │ --text-base, center aligned
│   day. We build everything else     │
│   around them.                      │
│                                     │
│           ● ○ ○                     │ Page indicators
│                                     │
│        [ Get Started ]              │ Primary button, full width - 32px
└─────────────────────────────────────┘
```
**Screen 2:** "Track Your Ibadah" - Quran, Athkar, Prayer tracking
**Screen 3:** "Build Lasting Habits" - Goals, streaks, insights
**Specs:**
| Element | Spec |
|---------|------|
| Illustration | 240×200px, centered |
| Headline | `--text-2xl`, `--font-bold`, `--color-text-primary` |
| Body | `--text-base`, `--color-text-secondary`, center, max 280px |
| Page dots | 8px, 12px gap, active: `--color-primary-500` |
| Skip | Top-right, 16px from edges |
| CTA | 16px from bottom safe area |
---
### 2.3 Authentication
**Purpose:** Account creation or login
**Wireframe (Login):**
```
┌─────────────────────────────────────┐
│ [←]                                 │
│                                     │
│           [Logo: 48px]              │
│                                     │
│         Welcome Back                │ --text-2xl
│                                     │
│  ┌─────────────────────────────┐   │
│  │ Email                        │   │ Input field
│  └─────────────────────────────┘   │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ Password                 [👁] │   │ Input + toggle
│  └─────────────────────────────┘   │
│                                     │
│  Forgot password?                   │ Link, right-aligned
│                                     │
│        [ Sign In ]                  │ Primary button
│                                     │
│  ─────────── or ───────────        │ Divider
│                                     │
│  [G] Continue with Google           │ Social button
│  [] Continue with Apple            │ Social button
│                                     │
│  Don't have an account? Sign up     │ --text-sm
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Input height | 48px |
| Input spacing | 16px between |
| Social buttons | 48px height, `--color-neutral-100` bg |
| Error state | Red border, error text below |
---
### 2.4 Onboarding Wizard (4 Steps)
#### Step 1: Location & Prayer Method
**Purpose:** Configure prayer time calculation
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←]                    Step 1 of 4  │
│                                     │
│ ████████░░░░░░░░░░░░░░░░░░░░░░░░░  │ Progress bar (25%)
│                                     │
│     Where are you located?          │ --text-xl, --font-semibold
│                                     │
│   We use your location to           │ --text-sm, --color-text-secondary
│   calculate accurate prayer times.  │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ 📍 London, United Kingdom   ▼ │   │ Location picker
│  └─────────────────────────────┘   │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ 🕌 Muslim World League     ▼ │   │ Calculation method
│  └─────────────────────────────┘   │
│                                     │
│  [ ] Use GPS for auto-detection     │ Checkbox
│                                     │
│                                     │
│                     [ Continue → ]  │ Right-aligned
└─────────────────────────────────────┘
```
#### Step 2: Sleep Window
**Purpose:** Define sleep schedule for planning
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←]                    Step 2 of 4  │
│                                     │
│ ████████████████░░░░░░░░░░░░░░░░░  │ Progress bar (50%)
│                                     │
│     When do you sleep?              │ --text-xl
│                                     │
│   This helps us plan tasks around   │
│   your rest time.                   │
│                                     │
│        Bedtime                      │
│  ┌─────────────────────────────┐   │
│  │      🌙  10:30 PM            │   │ Time picker
│  └─────────────────────────────┘   │
│                                     │
│        Wake up                      │
│  ┌─────────────────────────────┐   │
│  │      ☀️  05:00 AM            │   │ Time picker
│  └─────────────────────────────┘   │
│                                     │
│  💡 Tip: We'll suggest Tahajjud     │ Info callout
│     time if you wake before Fajr.   │
│                                     │
│   [ ← Back ]           [ Continue →]│
└─────────────────────────────────────┘
```
#### Step 3: Primary Goals
**Purpose:** Understand user priorities
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←]                    Step 3 of 4  │
│                                     │
│ ████████████████████████░░░░░░░░░  │ Progress bar (75%)
│                                     │
│     What matters most to you?       │ --text-xl
│                                     │
│   Select up to 3 focus areas.       │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ 🕌  Never miss a prayer    ✓ │   │ Selected chip
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ 📖  Read Quran daily       ✓ │   │ Selected chip
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ 🤲  Morning & evening Athkar │   │ Unselected chip
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ 💪  Stay physically active   │   │
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ 📚  Learn something new      │   │
│  └─────────────────────────────┘   │
│                                     │
│   [ ← Back ]           [ Continue →]│
└─────────────────────────────────────┘
```
**Chip Specs:**
| State | Background | Border | Text |
|-------|------------|--------|------|
| Unselected | `--color-neutral-50` | `--color-neutral-200` | `--color-text-primary` |
| Selected | `--color-primary-50` | `--color-primary-500` | `--color-primary-700` |
| Checkmark | — | — | `--color-primary-500`, 18px |
#### Step 4: Import or Start Fresh
**Purpose:** Data migration option
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←]                    Step 4 of 4  │
│                                     │
│ ████████████████████████████████   │ Progress bar (100%)
│                                     │
│     Ready to begin!                 │ --text-xl
│                                     │
│  ┌─────────────────────────────┐   │
│  │                              │   │
│  │  📋  Start with a Template   │   │ Option card
│  │                              │   │
│  │  Choose from our curated     │   │
│  │  routines.                   │   │
│  │                              │   │
│  └─────────────────────────────┘   │
│                                     │
│  ┌─────────────────────────────┐   │
│  │                              │   │
│  │  ✨  Start Fresh             │   │ Option card
│  │                              │   │
│  │  Build your own routine from │   │
│  │  scratch.                    │   │
│  │                              │   │
│  └─────────────────────────────┘   │
│                                     │
│   [ ← Back ]          [ Finish → ]  │
└─────────────────────────────────────┘
```
---
## 3. Today / My Day
### 3.1 Main Timeline View
**Purpose:** Primary daily planning interface showing prayer-anchored schedule
**Wireframe:**
```
┌─────────────────────────────────────┐
│ Today                   📅  ⚡  [+] │ Top bar
├─────────────────────────────────────┤
│ ⏱️ Dhuhr in 1h 23m              ▼  │ Prayer countdown (collapsible)
├─────────────────────────────────────┤
│ ┌─────────────────────────────────┐ │
│ │ 🌅 FAJR              05:12 AM  │ │ Prayer anchor block
│ │ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │ │
│ │ [○] Morning Athkar      10 min │ │ Task row
│ │ [●] Read Quran - Surah  15 min │ │ Done task
│ └─────────────────────────────────┘ │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ ☀️ DHUHR              12:30 PM  │ │
│ │ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │ │
│ │ [○] Arabic Lesson       30 min │ │
│ │ [○] Reply to messages   15 min │ │
│ └─────────────────────────────────┘ │
│                                     │
│ ┌ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ┐ │
│   💤 SLEEP           10:30 PM     │ │ Sleep block (dashed)
│ └ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ─ ┘ │
│                                     │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │ Bottom nav
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Prayer countdown bar | 48px height, `--color-primary-50` bg |
| Countdown text | `--text-base`, `--font-semibold` |
| Prayer anchor | 56px min-height, 4px left border (prayer color) |
| Prayer name | `--text-sm`, `--font-bold`, uppercase |
| Prayer time | `--text-sm`, `--color-text-secondary` |
| Task row | 52px height, 16px padding |
| Checkbox | 22px, `--color-primary-500` when checked |
| Task name | `--text-base`, strikethrough when done |
| Duration badge | `--text-xs`, `--color-neutral-500` |
**Prayer Color Mapping:**
| Prayer | Border Color |
|--------|--------------|
| Fajr | `hsl(220 60% 56%)` |
| Sunrise | `hsl(35 90% 55%)` |
| Dhuhr | `hsl(45 95% 50%)` |
| Asr | `hsl(30 80% 50%)` |
| Maghrib | `hsl(15 75% 50%)` |
| Isha | `hsl(260 50% 45%)` |
---
### 3.2 Adaptability Actions
**Trigger:** Swipe down on timeline or tap ⚡ icon
**Wireframe:**
```
┌─────────────────────────────────────┐
│         Adapt Your Day              │ Sheet header
├─────────────────────────────────────┤
│                                     │
│  ┌─────────────────────────────┐   │
│  │  😴  I'm Running Late        │   │ Reschedule tasks
│  │  Push non-essential tasks    │   │
│  └─────────────────────────────┘   │
│                                     │
│  ┌─────────────────────────────┐   │
│  │  🔋  Low Energy Today        │   │ Reduce task load
│  │  Show only priority tasks    │   │
│  └─────────────────────────────┘   │
│                                     │
│  ┌─────────────────────────────┐   │
│  │  🚨  Emergency Mode          │   │ Clear schedule
│  │  Clear optional tasks        │   │
│  └─────────────────────────────┘   │
│                                     │
│         [ Cancel ]                  │ Ghost button
└─────────────────────────────────────┘
```
**Sheet Specs:**
- Corner radius: 16px top
- Handle: 32×4px, `--color-neutral-300`, centered
- Options: 64px height each, `--color-neutral-50` bg
---
### 3.3 Task Quick Actions
**Trigger:** Long press on task row
**Wireframe:**
```
┌─────────────────────────────────────┐
│ ┌─────────────────────────────────┐ │
│ │ [○] Read Quran - Surah  15 min │ │ Elevated task
│ └─────────────────────────────────┘ │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ 📝 Edit    🔄 Move    🗑️ Del  │   │ Quick action bar
│  └─────────────────────────────┘   │
└─────────────────────────────────────┘
```
**Quick Actions:**
| Action | Icon | Behavior |
|--------|------|----------|
| Edit | 📝 | Open task editor sheet |
| Move | 🔄 | Show time slot picker |
| Delete | 🗑️ | Confirm dialog |
---
### 3.4 Add Task Sheet
**Trigger:** Tap [+] FAB or "Add task" in empty slot
**Wireframe:**
```
┌─────────────────────────────────────┐
│ ───────                             │ Handle
│                                     │
│  Add Task                    [ × ]  │ Sheet header
│                                     │
│  ┌─────────────────────────────┐   │
│  │ What do you need to do?      │   │ Task name input
│  └─────────────────────────────┘   │
│                                     │
│  📅 Today, after Dhuhr        [ ▼ ]│ Time slot picker
│                                     │
│  ⏱️ Duration                        │
│  [ 15m ][ 30m ][ 45m ][ 1h ][ ⋯ ]  │ Duration chips
│                                     │
│  🏷️ Category                        │
│  [ Ibadah ][ Work ][ Personal ]    │ Category chips
│                                     │
│  🔄 Repeat                    None ▼│ Recurrence picker
│                                     │
│  🔔 Reminder                  Off ▼ │ Reminder picker
│                                     │
│        [ Add Task ]                 │ Primary button
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Sheet height | 85% screen max |
| Input | 48px height, auto-focus |
| Duration chips | 36px height, 8px gap |
| Add button | Full width - 32px margin |
---
### 3.5 Empty State
**Condition:** No tasks scheduled for today
**Wireframe:**
```
┌─────────────────────────────────────┐
│ Today                   📅  ⚡  [+] │
├─────────────────────────────────────┤
│ ⏱️ Dhuhr in 1h 23m                  │
├─────────────────────────────────────┤
│                                     │
│                                     │
│        [Illustration]               │ 160×120px
│       (Peaceful mosque scene)       │
│                                     │
│     Your day is clear               │ --text-lg, --font-semibold
│                                     │
│   Start by adding tasks or          │ --text-sm, --color-text-secondary
│   applying a template.              │
│                                     │
│  [ + Add Task ]  [ Browse Templates]│ Two buttons
│                                     │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │
└─────────────────────────────────────┘
```
---
### 3.6 Loading State
**Wireframe:**
```
┌─────────────────────────────────────┐
│ Today                               │
├─────────────────────────────────────┤
│ ████████████████░░░░░░░░░░░░░░░░   │ Countdown skeleton
├─────────────────────────────────────┤
│ ┌─────────────────────────────────┐ │
│ │ ████████          ████████████ │ │ Prayer block skeleton
│ │ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │ │
│ │ [░] ██████████████    ████████ │ │
│ │ [░] ██████████████    ████████ │ │
│ └─────────────────────────────────┘ │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ ████████          ████████████ │ │
│ │ ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ │ │
│ │ [░] ██████████████    ████████ │ │
│ └─────────────────────────────────┘ │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │
└─────────────────────────────────────┘
```
---
## 4. Tasks
### 4.1 Task List View
**Purpose:** Manage all tasks with filtering and organization
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Tasks                  🔍  [+]  │
├─────────────────────────────────────┤
│ [ All ][ Today ][ Upcoming ][ Done ]│ Filter tabs
├─────────────────────────────────────┤
│                                     │
│ TODAY                               │ Section header
│ ┌─────────────────────────────────┐ │
│ │ [○] Morning Athkar              │ │
│ │     📅 After Fajr  ⏱️ 10m       │ │
│ ├─────────────────────────────────┤ │
│ │ [●] Read Quran                  │ │
│ │     ✓ Completed at 6:30 AM      │ │ Done state
│ └─────────────────────────────────┘ │
│                                     │
│ TOMORROW                            │
│ ┌─────────────────────────────────┐ │
│ │ [○] Doctor appointment          │ │
│ │     📅 10:00 AM  ⏱️ 1h          │ │
│ └─────────────────────────────────┘ │
│                                     │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Filter tabs | Scrollable horizontal, 32px height |
| Active tab | `--color-primary-500` text + underline |
| Section header | `--text-xs`, `--font-bold`, uppercase, `--color-text-secondary` |
| Task card | `--color-bg-card` bg, 8px radius, 16px padding |
| Task name | `--text-base`, `--font-medium` |
| Meta text | `--text-xs`, `--color-text-secondary` |
---
### 4.2 Task Detail / Edit
**Purpose:** View and modify task details
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Edit Task             [ Save ]  │
├─────────────────────────────────────┤
│                                     │
│  Task Name                          │
│  ┌─────────────────────────────┐   │
│  │ Morning Athkar               │   │
│  └─────────────────────────────┘   │
│                                     │
│  Notes                              │
│  ┌─────────────────────────────┐   │
│  │ Include all morning duas     │   │
│  │ from Fortress of Muslim      │   │
│  │                              │   │
│  └─────────────────────────────┘   │
│                                     │
│  ─────────────────────────────────  │
│                                     │
│  📅 Scheduled    After Fajr      ▼  │
│  ⏱️ Duration     10 minutes      ▼  │
│  🏷️ Category     Ibadah          ▼  │
│  🔄 Repeat       Daily           ▼  │
│  🔔 Reminder     5 min before    ▼  │
│  ⭐ Priority     High            ▼  │
│                                     │
│  ─────────────────────────────────  │
│                                     │
│  [ 🗑️ Delete Task ]                 │ Danger ghost button
│                                     │
└─────────────────────────────────────┘
```
---
### 4.3 Task Search
**Trigger:** Tap 🔍 icon
**Wireframe:**
```
┌─────────────────────────────────────┐
│ ┌─────────────────────────────┐ [×] │
│ │ 🔍 Search tasks...           │    │ Search input
│ └─────────────────────────────┘    │
├─────────────────────────────────────┤
│ RECENT SEARCHES                     │
│  Quran                         [×]  │
│  Morning                       [×]  │
├─────────────────────────────────────┤
│ RESULTS                             │
│ ┌─────────────────────────────────┐ │
│ │ Read [Quran] - Surah Kahf       │ │ Highlighted match
│ │ Every Friday after Fajr         │ │
│ └─────────────────────────────────┘ │
└─────────────────────────────────────┘
```
---
### 4.4 Empty State
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Tasks                      [+]  │
├─────────────────────────────────────┤
│                                     │
│                                     │
│         [Illustration]              │
│        (Checklist icon)             │
│                                     │
│       No tasks yet                  │
│                                     │
│   Create your first task or         │
│   import from a template.           │
│                                     │
│      [ + Create Task ]              │
│                                     │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │
└─────────────────────────────────────┘
```
---
## 5. Templates
### 5.1 Templates Library
**Purpose:** Browse and apply pre-built routines
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Templates                  🔍   │
├─────────────────────────────────────┤
│ [ Featured ][ My Templates ][ All ] │ Tabs
├─────────────────────────────────────┤
│                                     │
│ RECOMMENDED FOR YOU                 │
│ ┌─────────────────────────────────┐ │
│ │ [Image Banner]                  │ │
│ │                                 │ │
│ │ Productive Muslim               │ │ Template card
│ │ ★★★★★ (4.8)  •  1.2k uses       │ │
│ │                                 │ │
│ │ 12 tasks  •  5 prayers anchored │ │
│ └─────────────────────────────────┘ │
│                                     │
│ POPULAR                             │
│ ┌──────────┐ ┌──────────┐          │
│ │ Ramadan  │ │ Student  │          │ Grid cards
│ │ Routine  │ │ Schedule │          │
│ │ ★4.9     │ │ ★4.7     │          │
│ └──────────┘ └──────────┘          │
│                                     │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Featured card | Full width - 32px, 180px height |
| Grid card | (width - 48px) / 2, 140px height |
| Card image | 100% width, 80px height |
| Card title | `--text-base`, `--font-semibold` |
| Rating | ★ `--color-secondary-500`, `--text-xs` |
---
### 5.2 Template Detail
**Purpose:** Preview template before applying
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←]                        [ ⋮ ]    │
├─────────────────────────────────────┤
│ [Hero Image / Banner]               │ 200px height
├─────────────────────────────────────┤
│                                     │
│  Productive Muslim                  │ --text-2xl
│  By Waqqit Team  •  Official        │ --text-sm
│                                     │
│  ★★★★★ 4.8  (234 reviews)           │
│                                     │
│  A balanced daily routine that      │
│  combines ibadah, work, and         │
│  self-care around your prayers.     │
│                                     │
│  ─────────────────────────────────  │
│                                     │
│  WHAT'S INCLUDED                    │
│  • 12 scheduled tasks               │
│  • 5 prayer anchors configured      │
│  • Morning & evening athkar         │
│  • Daily Quran reading slot         │
│                                     │
│  ─────────────────────────────────  │
│                                     │
│  PREVIEW                            │
│  ┌─────────────────────────────┐   │
│  │ 🌅 After Fajr: Athkar (10m)  │   │ Preview list
│  │ 📖 Before Dhuhr: Quran (15m) │   │
│  │ 💼 Dhuhr-Asr: Work block    │   │
│  └─────────────────────────────┘   │
│                                     │
├─────────────────────────────────────┤
│     [ Apply Template ]              │ Fixed bottom CTA
└─────────────────────────────────────┘
```
---
### 5.3 My Templates
**Purpose:** User-created custom templates
**Wireframe (Empty):**
```
┌─────────────────────────────────────┐
│ My Templates                        │
├─────────────────────────────────────┤
│                                     │
│         [Illustration]              │
│                                     │
│   Save your favorite routines       │
│   as reusable templates.            │
│                                     │
│   [ + Create Template ]             │
│                                     │
└─────────────────────────────────────┘
```
---
## 6. Trackers
### 6.1 Trackers Dashboard
**Purpose:** Overview of all tracking progress
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Trackers                   [+]  │
├─────────────────────────────────────┤
│                                     │
│ TODAY'S PROGRESS                    │
│ ┌─────────────────────────────────┐ │
│ │  ████████████████░░░░  75%      │ │ Overall progress
│ │  6 of 8 habits completed        │ │
│ └─────────────────────────────────┘ │
│                                     │
│ ACTIVE TRACKERS                     │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ 📖 Quran Reading        ✓ Done  │ │
│ │     🔥 15 day streak            │ │
│ │     M T W T F S S               │ │
│ │     ● ● ● ● ● ○ ○               │ │ Week view
│ └─────────────────────────────────┘ │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ 🤲 Morning Athkar       ○ Due   │ │
│ │     🔥 7 day streak             │ │
│ │     ● ● ● ● ● ● ○               │ │
│ └─────────────────────────────────┘ │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ 💪 Exercise             ○ Due   │ │
│ │     Best: 21 days               │ │
│ │     ● ○ ● ● ○ ○ ○               │ │
│ └─────────────────────────────────┘ │
│                                     │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Progress bar | 8px height, `--color-primary-500` fill |
| Tracker card | 16px padding, `--color-bg-card` |
| Streak fire | 🔥 emoji, `--text-sm` |
| Week dots | 12px diameter, 6px gap |
| Done dot | `--color-success-500` fill |
| Due dot | `--color-neutral-300` stroke only |
| Missed dot | `--color-danger-500` fill |
---
### 6.2 Tracker Detail
**Purpose:** Deep dive into specific tracker history
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Quran Reading          [ ⚙️ ]   │
├─────────────────────────────────────┤
│                                     │
│        🔥 15                        │ Large streak
│     Day Streak                      │
│                                     │
│  ─────────────────────────────────  │
│                                     │
│  MARCH 2026                    ▼    │ Month selector
│  ┌─────────────────────────────┐   │
│  │ M  T  W  T  F  S  S         │   │
│  │    1  2  3  4  5  6         │   │
│  │ ●  ●  ●  ●  ●  ○  ○         │   │
│  │ 7  8  9 10 11 12 13         │   │
│  │ ●  ●  ●  ◐  —  —  —         │   │ ◐ = partial
│  └─────────────────────────────┘   │
│                                     │
│  STATISTICS                         │
│  ┌─────────┬─────────┬─────────┐   │
│  │  85%    │   15    │   21    │   │
│  │Complete │ Current │  Best   │   │
│  │  Rate   │ Streak  │ Streak  │   │
│  └─────────┴─────────┴─────────┘   │
│                                     │
│  HISTORY                            │
│  Today        ✓ Completed  6:15 AM  │
│  Yesterday    ✓ Completed  6:30 AM  │
│  Mar 7        ✓ Completed  7:00 AM  │
│                                     │
└─────────────────────────────────────┘
```
---
### 6.3 Add Tracker
**Wireframe:**
```
┌─────────────────────────────────────┐
│ ───────                             │
│                                     │
│  New Tracker                 [ × ]  │
├─────────────────────────────────────┤
│                                     │
│  CHOOSE A TYPE                      │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ 📖 Quran                     │   │ Category card
│  │   Track daily reading        │   │
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ 🕌 Prayer                    │   │
│  │   Track prayer quality       │   │
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ 🤲 Athkar                    │   │
│  │   Morning & evening         │   │
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ ✨ Custom                    │   │
│  │   Create your own           │   │
│  └─────────────────────────────┘   │
│                                     │
└─────────────────────────────────────┘
```
---
## 7. Goals
### 7.1 Goals Overview
**Purpose:** Track long-term objectives
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Goals                      [+]  │
├─────────────────────────────────────┤
│                                     │
│ ACTIVE GOALS                        │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ 📖 Complete Quran               │ │
│ │                                 │ │
│ │ ████████████████░░░░░  72%      │ │ Progress bar
│ │                                 │ │
│ │ 21 of 30 juz  •  Due Apr 15     │ │
│ └─────────────────────────────────┘ │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ 🏃 Run 100km this month         │ │
│ │                                 │ │
│ │ ████████░░░░░░░░░░░░░  45%      │ │
│ │                                 │ │
│ │ 45 of 100 km  •  9 days left    │ │
│ └─────────────────────────────────┘ │
│                                     │
│ COMPLETED                           │
│ ┌─────────────────────────────────┐ │
│ │ ✅ Memorize Surah Mulk          │ │
│ │    Completed Mar 1, 2026        │ │
│ └─────────────────────────────────┘ │
│                                     │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Goal card | 16px padding, `--shadow-sm` |
| Goal title | `--text-base`, `--font-semibold` |
| Progress bar | 6px height, rounded-full |
| Progress % | `--text-lg`, `--font-bold`, right-aligned |
| Meta text | `--text-sm`, `--color-text-secondary` |
---
### 7.2 Goal Detail
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Complete Quran         [ ⚙️ ]   │
├─────────────────────────────────────┤
│                                     │
│           72%                       │ --text-5xl, --font-bold
│      21 of 30 juz                   │
│                                     │
│  ┌─────────────────────────────────┐│
│  │ [Circular Progress Ring]        ││ 160px diameter
│  │         📖                      ││
│  └─────────────────────────────────┘│
│                                     │
│  Due: April 15, 2026       23 days  │
│                                     │
│  ─────────────────────────────────  │
│                                     │
│  MILESTONES                         │
│  ┌─────────────────────────────────┐│
│  │ ✓ Juz 1-10      Completed       ││
│  │ ✓ Juz 11-20     Completed       ││
│  │ ○ Juz 21-25     In progress     ││ Current
│  │ ○ Juz 26-30     Not started     ││
│  └─────────────────────────────────┘│
│                                     │
│  DAILY TARGET                       │
│  Read 1 juz per day to stay on track│
│                                     │
│        [ Log Progress ]             │
└─────────────────────────────────────┘
```
---
### 7.3 Add Goal
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] New Goal               [ Save ] │
├─────────────────────────────────────┤
│                                     │
│  Goal Name                          │
│  ┌─────────────────────────────┐   │
│  │ Complete Quran               │   │
│  └─────────────────────────────┘   │
│                                     │
│  Target                             │
│  ┌─────────────────────────────┐   │
│  │ 30                           │   │ Number input
│  └─────────────────────────────┘   │
│                                     │
│  Unit                               │
│  [ juz ][ pages ][ ayat ][ custom ] │
│                                     │
│  Due Date                           │
│  ┌─────────────────────────────┐   │
│  │ 📅  April 15, 2026           │   │
│  └─────────────────────────────┘   │
│                                     │
│  Category                           │
│  [ Quran ][ Prayer ][ Fitness ]    │
│                                     │
│  Reminder                           │
│  [ ] Daily reminder at 6:00 AM      │
│                                     │
└─────────────────────────────────────┘
```
---
## 8. Insights
### 8.1 Insights Dashboard
**Purpose:** Analytics and progress visualization
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Insights                  📅    │
├─────────────────────────────────────┤
│ [ Week ][ Month ][ Year ]           │ Period tabs
├─────────────────────────────────────┤
│                                     │
│ THIS WEEK                           │
│ ┌─────────────────────────────────┐ │
│ │         TASKS COMPLETED         │ │
│ │                                 │ │
│ │  42 tasks   ↑ 15% vs last week  │ │
│ │                                 │ │
│ │  [Bar Chart]                    │ │
│ │  M  T  W  T  F  S  S            │ │
│ │  █  █  █  █  █  ▄  ▂            │ │
│ └─────────────────────────────────┘ │
│                                     │
│ PRAYER PERFORMANCE                  │
│ ┌─────────────────────────────────┐ │
│ │  [Donut Chart]                  │ │
│ │       92%                       │ │
│ │    On Time                      │ │
│ │                                 │ │
│ │  ● On Time (32)  ● Late (3)     │ │ Legend
│ └─────────────────────────────────┘ │
│                                     │
│ TOP STREAKS                         │
│ ┌─────────────────────────────────┐ │
│ │ 🔥 15 days  Quran Reading       │ │
│ │ 🔥 12 days  Morning Athkar      │ │
│ │ 🔥 7 days   Exercise            │ │
│ └─────────────────────────────────┘ │
│                                     │
├─────────────────────────────────────┤
│  🏠    ☑️    📋    📊    ⚙️       │
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Chart card | 200px height, 16px padding |
| Chart colors | Use `--color-primary-*` scale |
| Stat number | `--text-3xl`, `--font-bold` |
| Trend indicator | ↑ green / ↓ red, `--text-sm` |
---
### 8.2 Privacy Mode (Insights)
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Insights           🔒 Private   │
├─────────────────────────────────────┤
│                                     │
│ THIS WEEK                           │
│ ┌─────────────────────────────────┐ │
│ │ ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ │ │ Blurred overlay
│ │ ░░░░ Data hidden ░░░░░░░░░░░░░ │ │
│ │ ░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░ │ │
│ │                                 │ │
│ │     [ Tap to reveal ]           │ │ Unlock button
│ │                                 │ │
│ └─────────────────────────────────┘ │
│                                     │
└─────────────────────────────────────┘
```
---
## 9. Settings
### 9.1 Settings Main
**Purpose:** App configuration hub
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Settings                        │
├─────────────────────────────────────┤
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ [Avatar]  Ahmed Hassan          │ │ Profile card
│ │           ahmed@email.com       │ │
│ │           [ Edit Profile ]      │ │
│ └─────────────────────────────────┘ │
│                                     │
│ PRAYER SETTINGS                     │
│ ┌─────────────────────────────────┐ │
│ │ 📍 Location       London, UK  > │ │
│ │ 🕌 Calculation    MWL         > │ │
│ │ 🔔 Adhan Alerts              [●]│ │ Toggle
│ │ ⏰ Pre-prayer     5 min       > │ │
│ └─────────────────────────────────┘ │
│                                     │
│ APP PREFERENCES                     │
│ ┌─────────────────────────────────┐ │
│ │ 🌙 Dark Mode                 [○]│ │
│ │ 🌐 Language       English     > │ │
│ │ 🔢 Number Format  Western     > │ │
│ │ 📅 Week Starts    Sunday      > │ │
│ └─────────────────────────────────┘ │
│                                     │
│ PRIVACY & DATA                      │
│ ┌─────────────────────────────────┐ │
│ │ 🔒 Privacy Mode              [○]│ │
│ │ 📤 Export Data                > │ │
│ │ 🗑️ Delete Account             > │ │ Danger
│ └─────────────────────────────────┘ │
│                                     │
│ ABOUT                               │
│ ┌─────────────────────────────────┐ │
│ │ ℹ️ About Waqqit               > │ │
│ │ 📜 Terms of Service           > │ │
│ │ 🔐 Privacy Policy             > │ │
│ │ 💬 Send Feedback              > │ │
│ └─────────────────────────────────┘ │
│                                     │
│ Version 1.0.0 (Build 42)            │
│                                     │
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Profile card | 80px height, avatar 48px |
| Setting row | 52px height, 16px padding |
| Section header | `--text-xs`, uppercase, `--color-text-secondary` |
| Toggle | 48×24px, `--color-primary-500` when on |
| Chevron | 20px, `--color-neutral-400` |
| Danger row | `--color-danger-500` text |
---
### 9.2 Location Picker
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Location                        │
├─────────────────────────────────────┤
│ ┌─────────────────────────────────┐ │
│ │ 🔍 Search city or address...    │ │
│ └─────────────────────────────────┘ │
│                                     │
│ [ 📍 Use Current Location ]         │ GPS button
│                                     │
│ RECENT                              │
│ ┌─────────────────────────────────┐ │
│ │ London, United Kingdom       ✓  │ │ Selected
│ │ Dubai, UAE                      │ │
│ │ Makkah, Saudi Arabia            │ │
│ └─────────────────────────────────┘ │
│                                     │
│ SEARCH RESULTS                      │
│ ┌─────────────────────────────────┐ │
│ │ London, Ontario, Canada         │ │
│ │ London, Kentucky, USA           │ │
│ └─────────────────────────────────┘ │
│                                     │
└─────────────────────────────────────┘
```
---
### 9.3 Notification Settings
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Notifications                   │
├─────────────────────────────────────┤
│                                     │
│ PRAYER TIMES                        │
│ ┌─────────────────────────────────┐ │
│ │ 🌅 Fajr                      [●]│ │
│ │ ☀️ Dhuhr                     [●]│ │
│ │ 🌤️ Asr                       [●]│ │
│ │ 🌅 Maghrib                   [●]│ │
│ │ 🌙 Isha                      [●]│ │
│ └─────────────────────────────────┘ │
│                                     │
│ PRE-PRAYER REMINDER                 │
│ ┌─────────────────────────────────┐ │
│ │ Time before       [ 5 min  ▼ ]  │ │
│ └─────────────────────────────────┘ │
│                                     │
│ TASKS                               │
│ ┌─────────────────────────────────┐ │
│ │ Task reminders               [●]│ │
│ │ Daily summary                [○]│ │
│ └─────────────────────────────────┘ │
│                                     │
│ SOUND                               │
│ ┌─────────────────────────────────┐ │
│ │ Adhan sound     [ Default  ▼ ]  │ │
│ │ Vibration                    [●]│ │
│ └─────────────────────────────────┘ │
│                                     │
└─────────────────────────────────────┘
```
---
## 10. Module: Quran
### 10.1 Quran Home
**Purpose:** Daily Quran reading tracking and access
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Quran                    [ ⚙️ ] │
├─────────────────────────────────────┤
│                                     │
│ TODAY'S READING                     │
│ ┌─────────────────────────────────┐ │
│ │ 📖 Surah Al-Kahf               │ │
│ │    Juz 15, Page 293             │ │
│ │                                 │ │
│ │  ████████████░░░░░░░░  60%      │ │
│ │  12 of 20 pages today           │ │
│ │                                 │ │
│ │      [ Continue Reading ]       │ │
│ └─────────────────────────────────┘ │
│                                     │
│ READING PLAN                        │
│ ┌─────────────────────────────────┐ │
│ │ Goal: 1 Juz per day             │ │
│ │ Progress: Juz 15 of 30          │ │
│ │ On track to finish: Apr 15      │ │
│ └─────────────────────────────────┘ │
│                                     │
│ THIS WEEK                           │
│ ┌─────────────────────────────────┐ │
│ │  M  T  W  T  F  S  S            │ │
│ │  ●  ●  ●  ●  ◐  ○  ○            │ │
│ │ 1j 1j 1j 1j ½j  -  -            │ │ j = juz
│ └─────────────────────────────────┘ │
│                                     │
│ QUICK ACTIONS                       │
│ ┌────────┐ ┌────────┐ ┌────────┐   │
│ │ 📑     │ │ 🔖     │ │ 📊     │   │
│ │ Browse │ │ Bookm. │ │ Stats  │   │
│ └────────┘ └────────┘ └────────┘   │
│                                     │
└─────────────────────────────────────┘
```
---
### 10.2 Quran Reader
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [×]  Surah Al-Kahf      [🔖][⚙️]   │
├─────────────────────────────────────┤
│ Page 293                 Juz 15     │ Page info
├─────────────────────────────────────┤
│                                     │
│  بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ    │ Arabic text
│                                     │ Amiri font, 24px
│  الْحَمْدُ لِلَّهِ الَّذِي أَنزَلَ          │
│  عَلَىٰ عَبْدِهِ الْكِتَابَ وَلَمْ          │
│  يَجْعَل لَّهُ عِوَجًا ۜ                │
│                                     │
│  قَيِّمًا لِّيُنذِرَ بَأْسًا شَدِيدًا       │
│                                     │
│                                     │
│                                     │
├─────────────────────────────────────┤
│ ← Page 292    [▶️ Play]   Page 294 →│ Navigation
└─────────────────────────────────────┘
```
**Specs:**
| Element | Spec |
|---------|------|
| Arabic text | `--font-arabic-display` (Amiri), 24-32px |
| Line height | 2.0 for Arabic |
| Background | `--color-neutral-50` (warm, paper-like) |
| Page turn | Swipe or tap edges |
---
### 10.3 Log Reading
**Wireframe:**
```
┌─────────────────────────────────────┐
│ ───────                             │
│                                     │
│  Log Quran Reading           [ × ]  │
├─────────────────────────────────────┤
│                                     │
│  How much did you read?             │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ Pages        [ 5 ]     [+][-]│   │ Stepper
│  └─────────────────────────────┘   │
│                                     │
│  OR                                 │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ From  Surah: [Al-Kahf ▼]     │   │
│  │       Ayah:  [1 ▼]           │   │
│  ├─────────────────────────────┤   │
│  │ To    Surah: [Al-Kahf ▼]     │   │
│  │       Ayah:  [50 ▼]          │   │
│  └─────────────────────────────┘   │
│                                     │
│  Notes (optional)                   │
│  ┌─────────────────────────────┐   │
│  │ Reflected on patience...     │   │
│  └─────────────────────────────┘   │
│                                     │
│         [ Save Reading ]            │
└─────────────────────────────────────┘
```
---
## 11. Module: Prayer
### 11.1 Prayer Times
**Purpose:** View daily prayer times and track quality
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Prayer Times              📅    │
├─────────────────────────────────────┤
│                                     │
│    ☀️ Sunday, March 9               │
│       London, UK                    │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │                                 │ │
│ │     ⏱️ DHUHR in 1h 23m          │ │ Countdown
│ │                                 │ │
│ └─────────────────────────────────┘ │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ 🌅 Fajr       05:12     ✓ Prayed│ │
│ ├─────────────────────────────────┤ │
│ │ 🌅 Sunrise    06:45             │ │ Info only
│ ├─────────────────────────────────┤ │
│ │ ☀️ Dhuhr      12:30     ○ Due   │ │ Current
│ ├─────────────────────────────────┤ │
│ │ 🌤️ Asr        15:45     ○       │ │
│ ├─────────────────────────────────┤ │
│ │ 🌅 Maghrib    18:12     ○       │ │
│ ├─────────────────────────────────┤ │
│ │ 🌙 Isha       19:30     ○       │ │
│ └─────────────────────────────────┘ │
│                                     │
│ THIS WEEK                           │
│ ┌─────────────────────────────────┐ │
│ │ 32 of 35 prayers on time (91%) │ │
│ │  M  T  W  T  F  S  S            │ │
│ │  ●  ●  ●  ●  ●  ◐  ○            │ │
│ └─────────────────────────────────┘ │
│                                     │
└─────────────────────────────────────┘
```
---
### 11.2 Log Prayer
**Wireframe:**
```
┌─────────────────────────────────────┐
│ ───────                             │
│                                     │
│  Log Dhuhr Prayer            [ × ]  │
├─────────────────────────────────────┤
│                                     │
│  When did you pray?                 │
│                                     │
│  [ On Time ][ Late ][ Missed ]      │ Segmented control
│                                     │
│  Where?                             │
│  [ Masjid ][ Home ][ Work ][ Other ]│
│                                     │
│  Quality (optional)                 │
│  ┌─────────────────────────────┐   │
│  │ Khushoo level                │   │
│  │ [😔]  [😐]  [🙂]  [😊]  [🤲]  │   │ Emoji scale
│  └─────────────────────────────┘   │
│                                     │
│  Sunnah prayers                     │
│  [ ] 2 before  [ ] 2 after          │
│                                     │
│         [ Save Prayer ]             │
└─────────────────────────────────────┘
```
---
## 12. Module: Athkar
### 12.1 Athkar Home
**Purpose:** Morning and evening remembrance tracking
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Athkar                   [ ⚙️ ] │
├─────────────────────────────────────┤
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ 🌅 Morning Athkar       ○ Due   │ │
│ │    Best time: After Fajr        │ │
│ │                                 │ │
│ │      [ Start Session ]          │ │
│ └─────────────────────────────────┘ │
│                                     │
│ ┌─────────────────────────────────┐ │
│ │ 🌙 Evening Athkar      ✓ Done   │ │
│ │    Completed at 6:30 PM         │ │
│ └─────────────────────────────────┘ │
│                                     │
│ OTHER ATHKAR                        │
│ ┌─────────────────────────────────┐ │
│ │ 🛏️ Before Sleep              >  │ │
│ │ 🍽️ Before/After Eating       >  │ │
│ │ 🚗 Travel                     >  │ │
│ │ 🕌 Entering Masjid            >  │ │
│ └─────────────────────────────────┘ │
│                                     │
│ 🔥 12 day streak                    │
│                                     │
└─────────────────────────────────────┘
```
---
### 12.2 Athkar Session
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [×]  Morning Athkar          3/15   │ Progress
├─────────────────────────────────────┤
│                                     │
│  ████████░░░░░░░░░░░░░░░░░░░░░░░   │ Progress bar
│                                     │
├─────────────────────────────────────┤
│                                     │
│  أَصْبَحْنَا وَأَصْبَحَ الْمُلْكُ لِلَّهِ     │ Arabic text
│                                     │
│  وَالْحَمْدُ لِلَّهِ، لَا إِلَٰهَ إِلَّا اللَّهُ  │
│  وَحْدَهُ لَا شَرِيكَ لَهُ              │
│                                     │
├─────────────────────────────────────┤
│  "We have entered the morning       │
│   and the dominion belongs to       │
│   Allah..."                         │ Translation
├─────────────────────────────────────┤
│                                     │
│         Repeat: 1 time              │
│                                     │
│          [ 🔊 Play ]                │ Audio button
│                                     │
├─────────────────────────────────────┤
│                                     │
│      [← Prev]     [ Next →]         │ Navigation
│                                     │
│         [ Mark Complete ]           │ Primary CTA
│                                     │
└─────────────────────────────────────┘
```
---
## 13. Module: Workout
### 13.1 Workout Home
**Purpose:** Physical activity tracking
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Workout                    [+]  │
├─────────────────────────────────────┤
│                                     │
│ TODAY                               │
│ ┌─────────────────────────────────┐ │
│ │ No workout logged yet           │ │
│ │                                 │ │
│ │   [ + Log Workout ]             │ │
│ └─────────────────────────────────┘ │
│                                     │
│ THIS WEEK                           │
│ ┌─────────────────────────────────┐ │
│ │  Goal: 4 workouts               │ │
│ │  ████████████░░░░  3/4          │ │
│ │                                 │ │
│ │  M  T  W  T  F  S  S            │ │
│ │  🏃 💪 🏃 ○  ○  ○  ○            │ │
│ └─────────────────────────────────┘ │
│                                     │
│ RECENT                              │
│ ┌─────────────────────────────────┐ │
│ │ Wed, Mar 8  •  Running          │ │
│ │ 30 min  •  5 km  •  320 cal     │ │
│ ├─────────────────────────────────┤ │
│ │ Tue, Mar 7  •  Strength         │ │
│ │ 45 min  •  Full body            │ │
│ └─────────────────────────────────┘ │
│                                     │
│ WORKOUT TYPES                       │
│ ┌────┐ ┌────┐ ┌────┐ ┌────┐       │
│ │ 🏃 │ │ 💪 │ │ 🚴 │ │ 🏊 │       │
│ │ Run│ │Lift│ │Bike│ │Swim│       │
│ └────┘ └────┘ └────┘ └────┘       │
│                                     │
└─────────────────────────────────────┘
```
---
### 13.2 Log Workout
**Wireframe:**
```
┌─────────────────────────────────────┐
│ ───────                             │
│                                     │
│  Log Workout                 [ × ]  │
├─────────────────────────────────────┤
│                                     │
│  Workout Type                       │
│  [ 🏃 ][ 💪 ][ 🚴 ][ 🏊 ][ ⋯ ]     │
│                                     │
│  Duration                           │
│  ┌─────────────────────────────┐   │
│  │        [ 30 ]  minutes       │   │ Number input
│  └─────────────────────────────┘   │
│                                     │
│  Distance (optional)                │
│  ┌─────────────────────────────┐   │
│  │        [ 5.0 ]  km           │   │
│  └─────────────────────────────┘   │
│                                     │
│  Intensity                          │
│  [ Light ][ Moderate ][ Intense ]   │
│                                     │
│  Notes                              │
│  ┌─────────────────────────────┐   │
│  │ Morning run, felt great!     │   │
│  └─────────────────────────────┘   │
│                                     │
│         [ Save Workout ]            │
└─────────────────────────────────────┘
```
---
## 14. Module: Language
### 14.1 Language Learning Home
**Purpose:** Arabic/Quran language study tracking
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Arabic Learning           [⚙️]  │
├─────────────────────────────────────┤
│                                     │
│ TODAY'S LESSON                      │
│ ┌─────────────────────────────────┐ │
│ │ 📚 Lesson 15: Past Tense        │ │
│ │                                 │ │
│ │ ████████████░░░░░░░  60%        │ │
│ │                                 │ │
│ │      [ Continue Lesson ]        │ │
│ └─────────────────────────────────┘ │
│                                     │
│ 🔥 7 day streak                     │
│                                     │
│ PROGRESS                            │
│ ┌─────────────────────────────────┐ │
│ │ Course: Quranic Arabic Basics   │ │
│ │                                 │ │
│ │ Module 1: Letters    ✓ Complete │ │
│ │ Module 2: Nouns      ✓ Complete │ │
│ │ Module 3: Verbs      ◐ 60%      │ │ In progress
│ │ Module 4: Sentences  ○ Locked   │ │
│ └─────────────────────────────────┘ │
│                                     │
│ VOCABULARY                          │
│ ┌─────────────────────────────────┐ │
│ │ 📖 42 words learned             │ │
│ │ 🔄 8 due for review             │ │
│ │                                 │ │
│ │     [ Review Now ]              │ │
│ └─────────────────────────────────┘ │
│                                     │
└─────────────────────────────────────┘
```
---
### 14.2 Vocabulary Review
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [×]  Vocabulary Review       3/8    │
├─────────────────────────────────────┤
│                                     │
│  ████████████░░░░░░░░░░░░░░░░░░░   │
│                                     │
├─────────────────────────────────────┤
│                                     │
│                                     │
│            كِتَاب                    │ Arabic word
│                                     │
│         (kitāb)                     │ Transliteration
│                                     │
│                                     │
│  ─────────────────────────────────  │
│                                     │
│  What does this mean?               │
│                                     │
│  ┌─────────────────────────────┐   │
│  │ A) Book                     >│   │ Correct
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ B) Pen                      >│   │
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ C) Door                     >│   │
│  └─────────────────────────────┘   │
│  ┌─────────────────────────────┐   │
│  │ D) Window                   >│   │
│  └─────────────────────────────┘   │
│                                     │
└─────────────────────────────────────┘
```
---
## 15. Module: Relationships
### 15.1 Relationships Home
**Purpose:** Track family and community connections
**Wireframe:**
```
┌─────────────────────────────────────┐
│ [←] Relationships              [+]  │
├─────────────────────────────────────┤
│                                     │
│ DUE FOR CONNECTION                  │
│ ┌─────────────────────────────────┐ │
│ │ 👤 Uncle Ahmed                  │ │
│ │    Last contact: 2 weeks ago    │ │
│ │    📞 Call  💬 Message          │ │
│ ├─────────────────────────────────┤ │
│ │ 👤 Cousin Fatima                │ │
│ │    Last contact: 10 days ago    │ │
│ │    📞 Call  💬 Message          │ │
│ └─────────────────────────────────┘ │
│                                     │
│ RECENTLY CONTACTED                  │
│ ┌─────────────────────────────────┐ │
│ │ 👤 Parents           Yesterday  │ │
│ │ 👤 Brother Omar      3 days ago │ │
│ │ 👤 Neighbor Ali      5 days ago │ │
│ └─────────────────────────────────┘ │
│                                     │
│ GROUPS                              │
│ ┌────────┐ ┌────────┐ ┌────────┐   │
│ │ 👨‍👩‍👧‍👦    │ │ 🕌     │ │ 💼     │   │
│ │ Family │ │ Masjid │ │ Work   │   │
│ └────────┘ └────────┘ └────────┘   │
│                                     │
└─────────────────────────────────────┘
```
**Privacy Notice:**
> "Your relationship data stays private on your device. We never share or analyze your contacts."
---
### 15.2 Log Connection
**Wireframe:**
```
┌─────────────────────────────────────┐
│ ───────                             │
│                                     │
│  Log Connection              [ × ]  │
├─────────────────────────────────────┤
│                                     │
│  Who did you connect with?          │
│  ┌─────────────────────────────┐   │
│  │ 🔍 Search contacts...        │   │
│  └─────────────────────────────┘   │
│                                     │
│  RECENT                             │
│  👤 Uncle Ahmed                     │
│  👤 Parents                         │
│                                     │
│  Type of connection                 │
│  [ 📞 Call ][ 💬 Text ][ 👋 Visit ] │
│                                     │
│  When?                              │
│  [ Today ][ Yesterday ][ Pick date ]│
│                                     │
│  Notes (optional)                   │
│  ┌─────────────────────────────┐   │
│  │ Caught up about family...    │   │
│  └─────────────────────────────┘   │
│                                     │
│        [ Save Connection ]          │
└─────────────────────────────────────┘
```
---
## Appendix A: Screen Inventory Checklist
| Screen | Section | Status |
|--------|---------|--------|
| Splash | Onboarding | ✓ Defined |
| Welcome Tour (3) | Onboarding | ✓ Defined |
| Login | Auth | ✓ Defined |
| Signup | Auth | ✓ Defined |
| Onboarding Wizard (4) | Onboarding | ✓ Defined |
| Today Timeline | Core | ✓ Defined |
| Adaptability Sheet | Core | ✓ Defined |
| Add Task Sheet | Core | ✓ Defined |
| Task List | Core | ✓ Defined |
| Task Detail | Core | ✓ Defined |
| Templates Library | Core | ✓ Defined |
| Template Detail | Core | ✓ Defined |
| Trackers Dashboard | Core | ✓ Defined |
| Tracker Detail | Core | ✓ Defined |
| Goals Overview | Core | ✓ Defined |
| Goal Detail | Core | ✓ Defined |
| Insights Dashboard | Core | ✓ Defined |
| Settings Main | Core | ✓ Defined |
| Notification Settings | Settings | ✓ Defined |
| Location Picker | Settings | ✓ Defined |
| Quran Home | Module | ✓ Defined |
| Quran Reader | Module | ✓ Defined |
| Prayer Times | Module | ✓ Defined |
| Log Prayer | Module | ✓ Defined |
| Athkar Home | Module | ✓ Defined |
| Athkar Session | Module | ✓ Defined |
| Workout Home | Module | ✓ Defined |
| Log Workout | Module | ✓ Defined |
| Language Home | Module | ✓ Defined |
| Vocabulary Review | Module | ✓ Defined |
| Relationships Home | Module | ✓ Defined |
| Log Connection | Module | ✓ Defined |
---
## Appendix B: Gesture Reference
| Gesture | Context | Action |
|---------|---------|--------|
| Tap | Checkbox | Toggle task done |
| Long press | Task row | Show quick actions |
| Swipe left | Task row | Delete (with confirm) |
| Swipe right | Task row | Mark done |
| Swipe down | Timeline | Show adaptability options |
| Pull to refresh | Any list | Reload data |
| Pinch | Quran reader | Zoom text |
| Double tap | Athkar card | Mark complete |
---
## Appendix C: Haptic Feedback
| Action | Haptic Type | iOS | Android |
|--------|-------------|-----|---------|
| Task complete | Success | `UIImpactFeedbackGenerator(.medium)` | `HapticFeedback.mediumImpact` |
| Error | Error | `UINotificationFeedbackGenerator(.error)` | `HapticFeedback.heavyImpact` |
| Selection | Light | `UISelectionFeedbackGenerator` | `HapticFeedback.selectionClick` |
| Long press | Heavy | `UIImpactFeedbackGenerator(.heavy)` | `HapticFeedback.heavyImpact` |
---
*End of Waqqit Mobile Screen Design Specifications*
