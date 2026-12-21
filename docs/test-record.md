# 5olala Learn — Test record

This is the test table from Lab 8, Milestone 4, filled in page by page. It goes into the report as it is.

**How to fill a row**

- Try the check yourself, then write what you saw: numbers, messages, what happened. Never write "works" without having tried it.
- **Result** is one of `Pass`, `Fail` or `Not tested yet`.
- When a check fails, keep the row and write the reason and what we decided in **Notes**. Add a new row when you re-test after a fix.
- Write the date and who ran it. Re-run every row on a fresh copy set up from the README before submission (CONTRACT section 12).

**Test setup:** Windows 11, XAMPP PHP 8.2.12, `php -S 127.0.0.1:8196 -t public`, the in-app Chromium browser and curl. Until 20 Dec morning the queries were stubs (no database). From Step 5 on (section 4) the site runs on XAMPP's MariaDB 10.4.32 with `sql/schema.sql` and `sql/seed.sql` imported.

## Contents

1. [Page checks (Lab 8 table)](#1-page-checks-lab-8-table)
2. [Feature tests](#2-feature-tests)
3. [Security and site-wide tests](#3-security-and-site-wide-tests)
4. [Database tests (Step 5)](#4-database-tests-step-5)
5. [Failures and decisions](#5-failures-and-decisions)

## 1. Page checks (Lab 8 table)

### Home — `index.php` (Pair A)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Not tested yet |  |  |  |
| Images | No broken-image icon anywhere | Not tested yet |  |  |  |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  |  |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  |  |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Not tested yet |  |  |  |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Not tested yet |  |  |  |
| alt | Every image has a readable alt (or alt="" if decorative) | Not tested yet |  |  |  |
| label | Every field has a `<label for>` | Not tested yet |  |  |  |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Not tested yet |  |  |  |
| Contrast | Text is at least 4.5:1 against its background | Not tested yet |  |  |  |
| JavaScript | Every interaction works | Not tested yet |  |  |  |
| Validation | Empty and invalid values are refused, with a message beside the field | Not tested yet |  |  |  |
| Console | No errors in the browser console | Not tested yet |  |  |  |

### Catalog — `catalog.php` (Pair A)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Not tested yet |  |  |  |
| Images | No broken-image icon anywhere | Not tested yet |  |  |  |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  |  |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  |  |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Not tested yet |  |  |  |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Not tested yet |  |  |  |
| alt | Every image has a readable alt (or alt="" if decorative) | Not tested yet |  |  |  |
| label | Every field has a `<label for>` | Not tested yet |  |  |  |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Not tested yet |  |  |  |
| Contrast | Text is at least 4.5:1 against its background | Not tested yet |  |  |  |
| JavaScript | Every interaction works | Not tested yet |  |  |  |
| Validation | Empty and invalid values are refused, with a message beside the field | Not tested yet |  |  |  |
| Console | No errors in the browser console | Not tested yet |  |  |  |

### Course — `course.php?id=1` (Mazen)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Pass | 21 Dec | Mazen | Guest: 8 links answer 200, 3 members-only links send you to Log in. Demo user: 16 answer 200; Register and Log in send members to the Dashboard. |
| Images | No broken-image icon anywhere | Pass | 21 Dec | Mazen | No `img` elements; the bolt, arrow, check and lock icons are inline SVG with `aria-hidden="true"`. |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  |  |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  |  |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Pass | 21 Dec | Mazen | Page width equals the window at 320, 375, 768 and 1280 px. At 560 px and below, the lesson state moves under the title. |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Pass | 21 Dec | Mazen | One h1 (the course title); h2 "Your progress" and "Lessons" (visually hidden); one h3 per chapter; lessons in an `ol`. |
| alt | Every image has a readable alt (or alt="" if decorative) | Pass | 21 Dec | Mazen | No images on the page. |
| label | Every field has a `<label for>` | Pass | 21 Dec | Mazen | No form fields. The progress bar is labelled by its "8 of 12 lessons finished" text. |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Not tested yet |  |  | The page only has links and one button; tab through it once to confirm. |
| Contrast | Text is at least 4.5:1 against its background | Pass | 21 Dec | Mazen | Lowest 7.52:1 (muted text on the panel). Done 12.22:1, Ready 10.81:1. |
| JavaScript | Every interaction works | Pass | 21 Dec | Mazen | Hide finished lessons: course 1 goes from 12 to 4 lessons, finished chapters say "Every lesson in this chapter is finished.", and the status line says what changed. Pressing it again shows all 12. |
| Validation | Empty and invalid values are refused, with a message beside the field | Pass | 21 Dec | Mazen | A missing, non-numeric, negative or unknown `id` gives the 404 page. |
| Console | No errors in the browser console | Pass | 21 Dec | Mazen | No errors after loading and using the button. |

### Lesson — `lesson.php?id=1` (Omar)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Not tested yet |  |  |  |
| Images | No broken-image icon anywhere | Not tested yet |  |  |  |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  |  |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  |  |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Not tested yet |  |  |  |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Not tested yet |  |  |  |
| alt | Every image has a readable alt (or alt="" if decorative) | Not tested yet |  |  |  |
| label | Every field has a `<label for>` | Not tested yet |  |  |  |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Not tested yet |  |  |  |
| Contrast | Text is at least 4.5:1 against its background | Not tested yet |  |  |  |
| JavaScript | Every interaction works | Not tested yet |  |  |  |
| Validation | Empty and invalid values are refused, with a message beside the field | Not tested yet |  |  |  |
| Console | No errors in the browser console | Not tested yet |  |  |  |

### Help — `help.php` (Omar)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Not tested yet |  |  |  |
| Images | No broken-image icon anywhere | Not tested yet |  |  |  |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  |  |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  |  |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Not tested yet |  |  |  |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Not tested yet |  |  |  |
| alt | Every image has a readable alt (or alt="" if decorative) | Not tested yet |  |  |  |
| label | Every field has a `<label for>` | Not tested yet |  |  |  |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Not tested yet |  |  |  |
| Contrast | Text is at least 4.5:1 against its background | Not tested yet |  |  |  |
| JavaScript | Every interaction works | Not tested yet |  |  |  |
| Validation | Empty and invalid values are refused, with a message beside the field | Not tested yet |  |  |  |
| Console | No errors in the browser console | Not tested yet |  |  |  |

### Register — `register.php` (Mazen)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Pass | 20 Dec | Mazen | All 13 page links and the 'Log in' link answer 200. Dashboard, Settings and Lesson redirect guests to Log in, as intended. |
| Images | No broken-image icon anywhere | Pass | 20 Dec | Mazen | No `img` elements. The two header icons are inline SVG with `aria-hidden="true"`. |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  | Paste view-source into validator.w3.org. |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  | Check base, layout, components and pages/register.css at jigsaw.w3.org/css-validator. |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Pass | 20 Dec | Mazen | Page width equals the window at 320, 375, 768 and 1280 px. At 560 px and below the Show password button moves under the field. |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Pass | 20 Dec | Mazen | header 1, nav 2 (Main, Site map), main 1, footer 1. One heading: h1 "Create your account". |
| alt | Every image has a readable alt (or alt="" if decorative) | Pass | 20 Dec | Mazen | No images on the page (see Images). |
| label | Every field has a `<label for>` | Pass | 20 Dec | Mazen | All 4 fields have a `label for`. None unlabelled. |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Pass | 20 Dec | Mazen | Tab order: skip link, logo, 5 nav links, Username, Email, Password, Show password, Confirm, Show password, Create account, Log in, footer links. Every stop shows a 2.7 px solid outline. Enter submits. |
| Contrast | Text is at least 4.5:1 against its background | Pass | 20 Dec | Mazen | Lowest ratio 6.72:1 (error text on the error box). Hints 7.52:1, field errors 8.35:1, checklist "Done" 12.22:1. |
| JavaScript | Every interaction works | Pass | 20 Dec | Mazen | Checklist changes Not yet/Done as you type and reads "1 of 3 password rules met.". Show password switches the field to text and sets `aria-pressed="true"`. |
| Validation | Empty and invalid values are refused, with a message beside the field | Pass | 20 Dec | Mazen | See the Register feature tests below: every value is refused with its own message, with and without JavaScript. |
| Console | No errors in the browser console | Pass | 20 Dec | Mazen | No errors after loading, submitting empty, typing and toggling. |

### Log in — `login.php` (Mazen)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Pass | 20 Dec | Mazen | All 13 page links and 'Create an account' answer 200. Dashboard, Settings and Lesson redirect guests to Log in, as intended. |
| Images | No broken-image icon anywhere | Pass | 20 Dec | Mazen | No `img` elements. Header icons are inline SVG with `aria-hidden="true"`. |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  | Paste view-source into validator.w3.org. |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  | Check base, layout, components and pages/login.css at jigsaw.w3.org/css-validator. |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Pass | 20 Dec | Mazen | Page width equals the window at 320, 375, 768 and 1280 px. |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Pass | 20 Dec | Mazen | header 1, nav 2, main 1, footer 1. One heading: h1 "Log in". The demo box adds an h2 only on the demo server. |
| alt | Every image has a readable alt (or alt="" if decorative) | Pass | 20 Dec | Mazen | No images on the page. |
| label | Every field has a `<label for>` | Pass | 20 Dec | Mazen | Email and Password both have a `label for`. |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Not tested yet |  |  | Same layout as Register; tab through it once to confirm. |
| Contrast | Text is at least 4.5:1 against its background | Pass | 20 Dec | Mazen | Same colours as Register; lowest 6.72:1. |
| JavaScript | Every interaction works | Pass | 20 Dec | Mazen | After a wrong password, focus lands on "Email or password is incorrect." (`#login-error`). Show password works. |
| Validation | Empty and invalid values are refused, with a message beside the field | Pass | 20 Dec | Mazen | See the Log in feature tests below. |
| Console | No errors in the browser console | Pass | 20 Dec | Mazen | No errors after a failed login. |

### Dashboard — `dashboard.php` (Pair C)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Not tested yet |  |  |  |
| Images | No broken-image icon anywhere | Pass | 21 Dec | Mazen | No `img` elements; the bolt and arrow icons are inline SVG. |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  |  |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  |  |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Not tested yet |  |  | Checked at 375 px only: page width 375, no sideways scroll; the calendar scrolls inside its own box. 320, 768 and 1280 px still to do. |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Pass | 21 Dec | Mazen | One h1 "Dashboard"; h2 for stats (visually hidden), Continue, Your courses, Activity, Recent lessons; h3 only for course names inside Your courses. |
| alt | Every image has a readable alt (or alt="" if decorative) | Pass | 21 Dec | Mazen | No images on the page. |
| label | Every field has a `<label for>` | Pass | 21 Dec | Mazen | No form fields. The filter buttons are named by their text and grouped as "Filter courses"; every `progress` has an `aria-label`. |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Not tested yet |  |  |  |
| Contrast | Text is at least 4.5:1 against its background | Not tested yet |  |  |  |
| JavaScript | Every interaction works | Pass | 21 Dec | Mazen | Filter: In progress shows 2 of 5, Completed shows 0 and the "No courses match" note, All shows 5; `aria-pressed` follows; status reads "Showing 2 of 5 courses.". The calendar opens scrolled to today. |
| Validation | Empty and invalid values are refused, with a message beside the field | Pass | 21 Dec | Mazen | Nothing to validate: the page has no form. |
| Console | No errors in the browser console | Pass | 21 Dec | Mazen | No errors after loading and using the filter. |

### Leaderboard — `leaderboard.php` (Mazen)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Pass | 21 Dec | Mazen | Guest: 9 links answer 200, 3 members-only links send you to Log in. Demo user: 10 answer 200; Register and Log in send members to the Dashboard. Same for `?range=week`. |
| Images | No broken-image icon anywhere | Pass | 21 Dec | Mazen | No `img` elements. |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  |  |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  |  |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Pass | 21 Dec | Mazen | Page width equals the window at 320, 375, 768 and 1280 px; the table sits in a `.scroll` box. |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Pass | 21 Dec | Mazen | One h1; the range links are a `nav` named "Leaderboard range"; the table has a caption, `scope="col"` headers and the learner as `scope="row"`. |
| alt | Every image has a readable alt (or alt="" if decorative) | Pass | 21 Dec | Mazen | No images on the page. |
| label | Every field has a `<label for>` | Pass | 21 Dec | Mazen | No form fields. |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Pass | 21 Dec | Mazen | Tab reaches This week, All time and the four sort buttons, each with a 3 px green outline. Enter on Learner sorts the table. |
| Contrast | Text is at least 4.5:1 against its background | Pass | 21 Dec | Mazen | Lowest 6.01:1 (muted text on your highlighted row); your row's name 12.86:1. |
| JavaScript | Every interaction works | Pass | 21 Dec | Mazen | Every header sorts both ways; `aria-sort` moves to the sorted column; the status says e.g. "Sorted by learner, A to Z.". |
| Validation | Empty and invalid values are refused, with a message beside the field | Pass | 21 Dec | Mazen | `?range=xyz` shows All time, as the contract says. |
| Console | No errors in the browser console | Pass | 21 Dec | Mazen | No errors after loading and sorting. |

### Settings — `settings.php` (Pair C)

| Check | How to verify | Result | Date | Tester | Notes |
|---|---|---|---|---|---|
| Links | Click every link on the page | Not tested yet |  |  |  |
| Images | No broken-image icon anywhere | Pass | 21 Dec | Mazen | No `img` elements. |
| HTML validity | W3C Markup Validation of the page output | Not tested yet |  |  |  |
| CSS validity | W3C CSS Validation of every CSS file the page loads | Not tested yet |  |  |  |
| Responsiveness | Resize to 320, 375, 768 and 1280 px; nothing scrolls sideways | Not tested yet |  |  | Checked at 375 px only: page width 375, no sideways scroll. 320, 768 and 1280 px still to do. |
| Semantics | Landmarks (header, nav, main, footer); one h1; no skipped heading level | Pass | 21 Dec | Mazen | One h1 "Settings"; four h2 cards: Your account, Change email, Change password, Delete account. |
| alt | Every image has a readable alt (or alt="" if decorative) | Pass | 21 Dec | Mazen | No images on the page. |
| label | Every field has a `<label for>` | Pass | 21 Dec | Mazen | All 6 fields have a `<label for>`. |
| Keyboard | Tab through without the mouse; focus always visible; no trap | Not tested yet |  |  |  |
| Contrast | Text is at least 4.5:1 against its background | Not tested yet |  |  |  |
| JavaScript | Every interaction works | Pass | 21 Dec | Mazen | All 4 Show password buttons appear and switch the field to text. A wrong username stops the delete form, shows "Type your username to confirm." and focuses the field. |
| Validation | Empty and invalid values are refused, with a message beside the field | Pass | 21 Dec | Mazen | Every form refuses empty and invalid values with a message beside the field, with and without JavaScript (see Feature tests). |
| Console | No errors in the browser console | Not tested yet |  |  |  |

## 2. Feature tests

Each owner adds the tests for their own page's features: what is typed or clicked, what should happen, and what did happen.

### Register (Mazen)

"JS off" = sent as a plain form POST with curl, so only the server checks. "JS on" = typed in the browser.

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | All four fields empty, submit | A message beside every field; focus on Username | JS on: all 4 messages, all 4 fields `aria-invalid="true"`, focus on Username, form not sent. JS off: same 4 messages from the server | Pass | 20 Dec | Mazen |
| 2 | Username `ab` | "Use 3–20 lowercase letters, numbers or underscores." | That message beside Username (JS off) | Pass | 20 Dec | Mazen |
| 3 | Username `Bad Name!` | Same username message | That message (JS off). JS on: shown again when focus leaves the field | Pass | 20 Dec | Mazen |
| 4 | Username `demo` (taken) | "That username is taken." | That message (JS off) | Pass | 20 Dec | Mazen |
| 5 | Email `not-an-email` | "Enter an email address like name@example.com." | That message (JS off) | Pass | 20 Dec | Mazen |
| 6 | Email `DEMO@Example.COM` (taken, other letter case) | "An account already uses this email." | That message (JS off) | Pass | 20 Dec | Mazen |
| 7 | Password `short1` | "Use 8–72 characters with at least one letter and one number." | That message (JS off) | Pass | 20 Dec | Mazen |
| 8 | Password `onlyletters` | Same password message | That message (JS off) | Pass | 20 Dec | Mazen |
| 9 | Password `12345678` | Same password message | That message (JS off) | Pass | 20 Dec | Mazen |
| 10 | Confirmation `goodpass2` for `goodpass1` | "The passwords don't match." | That message (JS off) | Pass | 20 Dec | Mazen |
| 11 | After an error | Username and email typed again; passwords never | Username and email (lowercased) back in the form; both password inputs have no `value` | Pass | 20 Dec | Mazen |
| 12 | Fix `Bad Name!` to `sara_1` while typing (JS on) | Error clears as soon as the value is valid | Message removed and `aria-invalid` removed while typing | Pass | 20 Dec | Mazen |
| 13 | Type `abcdefg`, then `1` (JS on) | Checklist updates and is announced | "Done: At least one letter", then all three Done; status "3 of 3 password rules met." | Pass | 20 Dec | Mazen |
| 14 | Show password button (JS on) | Field becomes text, `aria-pressed="true"` | Exactly that | Pass | 20 Dec | Mazen |
| 15 | JS off: Show password button | Hidden, because it cannot work | Has `hidden` in the HTML; register.js removes it | Pass | 20 Dec | Mazen |
| 16 | Valid account `sara_1` / `Sara@Example.com` / `goodpass1` | Logged in, dashboard, "Welcome to 5olala Learn" | 302 to dashboard.php; success flash shown (stub: you are logged in as demo) | Pass | 20 Dec | Mazen |
| 17 | Two people register the same name at once | "That username is taken." from the database's UNIQUE key | The database half is checked (section 4, row 13): a second `create_user()` with a taken name throws error 1062 for key `username`. Two requests at the same moment could not be produced with curl, so register.php's handler for that case has not run | Not tested yet |  |  |
| 18 | Open Register while logged in | Redirect to dashboard | 302 to dashboard.php | Pass | 20 Dec | Mazen |

### Log in (Mazen)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | Both fields empty | Field messages | "Enter an email address like name@example.com." and "Enter your password." | Pass | 20 Dec | Mazen |
| 2 | Email `not-an-email` | Email field message | "Enter an email address like name@example.com." | Pass | 20 Dec | Mazen |
| 3 | `demo@example.com` with a wrong password | "Email or password is incorrect." at the top; focus on it | That message; focus on `#login-error` (JS on); email kept, password empty | Pass | 20 Dec | Mazen |
| 4 | Unknown email `nobody@example.com` | The same single message | "Email or password is incorrect." | Pass | 20 Dec | Mazen |
| 5 | `Demo@Example.com` / `learnjs2026` (other letter case) | Logged in, redirect to dashboard | 302 to dashboard.php | Pass | 20 Dec | Mazen |
| 6 | `login.php?next=lesson.php%3Fid%3D4`, then log in | Back to lesson 4 | 302 to lesson.php?id=4 | Pass | 20 Dec | Mazen |
| 7 | `login.php?next=https://evil.example`, then log in | Dashboard, never the other site | Hidden field already holds `dashboard.php`; with a tampered POST too, 302 to dashboard.php | Pass | 20 Dec | Mazen |
| 8 | 6 wrong passwords in a row | Attempts 1–4: incorrect; from 5: wait 60 seconds | Tries 1–4 "Email or password is incorrect."; tries 5 and 6 "Too many failed attempts. Wait 60 seconds, then try again." | Pass | 20 Dec | Mazen |
| 9 | Right password while locked | Still refused | Same wait message, no redirect | Pass | 20 Dec | Mazen |
| 10 | Open Log in while logged in | Redirect to dashboard | 302 to dashboard.php | Pass | 20 Dec | Mazen |
| 11 | Demo server (`tests/demo.php`): Log out (demo), then Continue as demo from `login.php?next=settings.php` | Back to Settings without a password | 302 to settings.php, then Settings 200 | Pass | 20 Dec | Mazen |
| 12 | Demo server: log in with the real form | Works like the normal server | 302 to dashboard.php, then Dashboard 200 | Pass | 20 Dec | Mazen |
| 13 | Normal server: post `action=demo` | Ignored; treated as a normal login | Normal field messages; no demo login | Pass | 20 Dec | Mazen |
| 14 | Seed users `sara@example.com` and `fahad@example.com` with `learnjs2026` (database) | Logged in | 302 to dashboard.php for both | Pass | 20 Dec | Mazen |
| 15 | After demo mode was removed: post `action=demo` with no password | Refused like any empty login | "Enter an email address like name@example.com." and "Enter your password." | Pass | 20 Dec | Mazen |

Rows 11 and 12 tested the local demo mode (`tests/demo.php`). It was removed on 20 Dec after Step 5, so they no longer apply; row 15 checks the removal.

Known limit, for the report: the throttle is stored in the session, so clearing cookies starts a fresh count. A real site would count attempts per account and IP address in the database.

### Log out (Mazen)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | Open `logout.php` in the address bar (GET) | 405 page | 405 with "Use the Log out button…" | Pass | 19 Dec | Mazen |
| 2 | Log out button | Logged out, Home, "You're logged out." | 302 to index.php, flash shown, Dashboard then redirects to Log in | Pass | 19 Dec | Mazen |

### Home (Pair A)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 |  |  |  |  |  |  |

### Catalog (Pair A)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 |  |  |  |  |  |  |

### Course (Mazen)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | `course.php?id=99`, `?id=abc`, `?id=-1` and no id | 404 page | 404 for all four | Pass | 21 Dec | Mazen |
| 2 | Course 1 as a guest | Only the first lesson open; a way to log in | Lesson 1 linked, the other 11 show the lock and "Locked"; "Log in to start" goes to `login.php?next=course.php%3Fid%3D1` | Pass | 21 Dec | Mazen |
| 3 | Course 1 as the demo user | Progress and the next lesson | "8 of 12 lessons finished"; Continue goes to lesson 9; 8 Done, 1 Ready, 3 Locked; lessons 1–9 linked | Pass | 21 Dec | Mazen |
| 4 | Course 2 as the demo user | Progress in that course only | "1 of 3 lessons finished"; Continue goes to lesson 14 "Arrow function return" | Pass | 21 Dec | Mazen |
| 5 | Hide finished lessons on course 1, then press it again (JS on) | Only lessons left, then all | 4 lessons shown; chapters 1 and 2 say "Every lesson in this chapter is finished."; `aria-pressed="true"`; then all 12 again | Pass | 21 Dec | Mazen |
| 6 | Same on course 2 (one finished lesson) | Status in correct English | "Showing 2 lessons left. 1 lesson finished and hidden." | Pass | 21 Dec | Mazen |
| 7 | JS off | Every lesson listed, no dead button | The button has `hidden` in the HTML; course.js removes it | Pass | 21 Dec | Mazen |

### Lesson (Omar)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 |  |  |  |  |  |  |

### Help (Omar)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 |  |  |  |  |  |  |

### Dashboard (Pair C)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | Demo user right after a fresh import | Stats from the database | 95 XP; level 1 with "5 XP to level 2"; streak "4 days" and "You finished a lesson today."; 9 of 22 lessons; continue at lesson 9 "Making decisions with if and else" | Pass | 21 Dec | Mazen |
| 2 | Activity calendar for the demo user | One number per active day, same as the database | 21 Dec (today) 2, 20 Dec 1, 19 Dec 3, 18 Dec 1, 12 Dec 1, 1 Dec 1; every other day empty | Pass | 21 Dec | Mazen |
| 3 | Recent lessons for the demo user | Finished lessons, newest first | 9 rows, the demo user's 9 completions | Pass | 21 Dec | Mazen |
| 4 | `fahad_new` (one lesson, 27 days ago) | Streak 0 with a nudge | "0 days", "Finish a lesson to start a streak.", 1 of 22 | Pass | 21 Dec | Mazen |
| 5 | Course filter (JS on) | Shows matching courses and says how many | In progress: 2 of 5; Completed: none, "No courses match this filter."; All: 5; status "Showing 2 of 5 courses." | Pass | 21 Dec | Mazen |
| 6 | 375 px wide | No sideways page scroll | Page 375 px; the calendar scrolls in its box and starts at today | Pass | 21 Dec | Mazen |

### Leaderboard (Mazen)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | All time as the demo user | Everyone with XP, most first; your row marked | sara_codes 205, noor_js 165, yousef_k 115, demo 95, khalid99 60, lina_dev 60, huda_learns 40, fahad_new 10; the demo row has a "You" badge; "You are number 4 with 95 XP." | Pass | 21 Dec | Mazen |
| 2 | This week (Monday 21 Dec) | Only XP since Monday 00:00 | "Counting lessons finished since Monday 21 December."; demo, noor_js, sara_codes; "You are number 1 with 25 XP this week." | Pass | 21 Dec | Mazen |
| 3 | `?range=xyz` | All time | Caption "Top learners of all time"; All time marked with `aria-current="page"` | Pass | 21 Dec | Mazen |
| 4 | This week as `fahad_new` (no XP this week) | A nudge instead of a rank | "You have no XP this week yet. Finish a lesson to join the board." | Pass | 21 Dec | Mazen |
| 5 | This week with no completions since Monday (all moved back 60 days, then the seed re-imported) | Empty state | "Nobody has finished a lesson this week yet." and a Find a lesson button | Pass | 21 Dec | Mazen |
| 6 | Guest | No rank; an invitation | "Create an account to earn XP and join the board." | Pass | 21 Dec | Mazen |
| 7 | Sort by Learner, twice; by Lessons; by Rank, twice (JS on) | Rows reorder; `aria-sort` and status follow | A–Z starts with demo, Z–A with yousef_k; Lessons highest first; Rank back to sara_codes first, then reversed | Pass | 21 Dec | Mazen |
| 8 | JS off | Table in rank order, headers as text | Headers are plain text until leaderboard.js adds the buttons | Pass | 21 Dec | Mazen |

### Settings (Pair C)

| # | Input or action | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | Change email with both fields empty (JS off) | A message beside each field | "Enter an email address like name@example.com." and "Enter your password." | Pass | 21 Dec | Mazen |
| 2 | New email `LINA@example.com`, the current one in other letters | Refused | "That is already your email address." | Pass | 21 Dec | Mazen |
| 3 | New email `sara@example.com` (taken) | Refused | "An account already uses this email." | Pass | 21 Dec | Mazen |
| 4 | Valid new email with a wrong password | Refused | "Your current password is incorrect." | Pass | 21 Dec | Mazen |
| 5 | `Lina2@Example.com` with the right password | Saved in lowercase | 302 to settings.php, "Your email address was changed.", the card shows lina2@example.com | Pass | 21 Dec | Mazen |
| 6 | Change password with a wrong current password | Refused | "Your current password is incorrect." | Pass | 21 Dec | Mazen |
| 7 | New password the same as the current one | Refused | "Choose a password you are not using now." | Pass | 21 Dec | Mazen |
| 8 | New password `short`, confirmation `other` | Two messages | "Use 8–72 characters with at least one letter and one number." and "The passwords don't match." | Pass | 21 Dec | Mazen |
| 9 | Valid new password `newpass22`, then log in with the old and the new one | Old refused, new works | 302 to settings.php; old password refused on Log in; new one logs in | Pass | 21 Dec | Mazen |
| 10 | Delete with the username empty, `sara_codes`, or `LINA_DEV` | Refused | "Type your username to confirm." each time; account kept | Pass | 21 Dec | Mazen |
| 11 | Post an unknown `action` | Error page | 400 | Pass | 21 Dec | Mazen |
| 12 | Delete with a changed CSRF token | Error page | 403 | Pass | 21 Dec | Mazen |
| 13 | Delete with `lina_dev` | Account gone, logged out | 302 to index.php, "Your account was deleted.", Log in link shown; 7 users left; 0 completions for her; her email no longer logs in | Pass | 21 Dec | Mazen |
| 14 | JS on: submit Change email empty, and Delete with a wrong username | Stopped before sending | Both forms blocked with their messages; focus moves to the username field | Pass | 21 Dec | Mazen |

## 3. Security and site-wide tests

| # | Check | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | CSRF field removed from the Register form | 403 page | 403 "Access denied" | Pass | 20 Dec | Mazen |
| 2 | CSRF field changed on Register and on Log in | 403 page | 403 on both | Pass | 20 Dec | Mazen |
| 3 | CSRF field changed on Log out | 403 page | 403 | Pass | 19 Dec | Mazen |
| 4 | `<script>alert(1)</script>` as a Register username | Shown as text | Value printed as `&lt;script&gt;alert(1)&lt;/script&gt;` | Pass | 20 Dec | Mazen |
| 5 | `<script>` in a flash message | Shown as text | Printed escaped | Pass | 19 Dec | Mazen |
| 6 | `debug` false and a database that refuses connections | 500 page, no details | "Something went wrong" page, status 500, no SQL error shown | Pass | 19 Dec | Mazen |
| 7 | `debug` true, same database error | Full PHP error for developers | SQLSTATE error and stack trace shown | Pass | 19 Dec | Mazen |
| 8 | Every header and footer link from Register and Log in | Lands on a real page | All 200, or a redirect to Log in for members-only pages | Pass | 20 Dec | Mazen |
| 9 | Members-only pages as a guest (Dashboard, Settings, Lesson) | Redirect to Log in with `next` | 302 to `login.php?next=…`, query string kept | Pass | 20 Dec | Mazen |
| 10 | PHP warnings while running every test above | None | 0 warnings, notices or fatal errors in the server log | Pass | 20 Dec | Mazen |
| 11 | `<script>` typed into every other form on the site | Shown as text |  | Not tested yet |  |  |

## 4. Database tests (Step 5)

The real queries in `includes/queries/` against the seed data. Rows 4–9 and 13–17 call the query functions from a PHP script; the others go through the pages and `api/complete.php` with curl. The seed's times are counted back from the import, so the numbers below hold right after any import.

| # | Check | Expected | Actual | Result | Date | Tester |
|---|---|---|---|---|---|---|
| 1 | Import `schema.sql`, then `seed.sql`, into an empty `5olala` database; then both again | No errors either time | Both imports ran without errors | Pass | 20 Dec | Mazen |
| 2 | Seed contents | 5 courses, 7 chapters, 22 lessons, 8 users, 68 completions; lesson JSON valid | Exactly those counts; `JSON_VALID` false for 0 lessons | Pass | 20 Dec | Mazen |
| 3 | Seed follows the unlock rule | No completion whose previous lesson in the course is missing or later | SQL check returned 0 rows | Pass | 20 Dec | Mazen |
| 4 | Demo user right after import | 95 XP, streak 4, continue at lesson 9 | 95 XP (header badge too), streak 4, continue lesson 9 "Making decisions with if and else" | Pass | 20 Dec | Mazen |
| 5 | Streaks of users 1–8 | 4, 5, 2, 0, 1, 1, 0, 0 as planned in the seed | 4, 5, 2, 0, 1, 1, 0, 0 | Pass | 20 Dec | Mazen |
| 6 | All-time leaderboard | All 8 users, most XP first; on equal XP, username A–Z | sara_codes 205, noor_js 165, yousef_k 115, demo 95, khalid99 60, lina_dev 60, huda_learns 40, fahad_new 10 | Pass | 20 Dec | Mazen |
| 7 | This-week leaderboard (since Monday 14 Dec 00:00) | Only users with XP this week | 6 rows, sara_codes first and demo second; huda_learns and fahad_new left out; fahad's week rank is empty | Pass | 20 Dec | Mazen |
| 8 | Course 1 outline | Guest: only lesson 1 unlocked. Demo: lessons 1–9 unlocked, 10–12 locked | Exactly that | Pass | 20 Dec | Mazen |
| 9 | Ids that do not exist (course 99, lesson 99) | Nothing found, so pages can show 404 | `course_by_id` null, `lesson_by_id` null, outline empty, `next_lesson_id` null | Pass | 20 Dec | Mazen |
| 10 | Finish lesson 9 through `api/complete.php`, then again | First: saved, XP added. Second: no XP | First: `newly_completed` true, XP 95 → 105, next lesson 10. Second: `newly_completed` false, `xp_gained` 0 | Pass | 20 Dec | Mazen |
| 11 | Quiz lesson 10: wrong answer, then the right one | 422, then saved with the explanation | 422 "That answer is not right. Try again."; then 200, XP 115, explanation shown | Pass | 20 Dec | Mazen |
| 12 | API: locked lesson 12, lesson 99, wrong CSRF token | 403, 404, 403 | 403 "Finish the previous lesson first.", 404 "Lesson not found.", 403 | Pass | 20 Dec | Mazen |
| 13 | `create_user()` with a taken username, then a taken email | The database refuses both | PDOException 1062 for key `username`, then for key `email` | Pass | 20 Dec | Mazen |
| 14 | Register on the page: `sara_codes`, then `SARA@example.com`, then a new account | Two refusals, then a new user | "That username is taken.", "An account already uses this email.", then 302 to dashboard with 0 XP; logging out and in again with `New_Person@Example.com` works | Pass | 20 Dec | Mazen |
| 15 | `update_email()` and `update_password()` | New email saved; new password works | Both true when read back | Pass | 20 Dec | Mazen |
| 16 | `delete_user()` on a user with a completion and a message | User and completions gone; message kept without a user | User not found, 0 completions, message kept with `user_id` NULL | Pass | 20 Dec | Mazen |
| 17 | `save_message()` from a guest, and with `<b>` and `é` in the text | Saved as typed | Guest message saved with `user_id` NULL; text stored unchanged | Pass | 20 Dec | Mazen |
| 18 | Log in 5 times with a known email and wrong password, and 5 times with an unknown email | About the same time, so the time does not reveal which emails exist | 0.077–0.080 s and 0.076–0.080 s | Pass | 20 Dec | Mazen |
| 19 | PHP warnings during every row above | None | 0 warnings, notices or fatal errors in the server log | Pass | 20 Dec | Mazen |

## 5. Failures and decisions

Every failed check stays here with its reason and what we did about it.

| # | Date | What failed | Why | Decision | Re-tested |
|---|---|---|---|---|---|
| 1 | 20 Dec | Submitting Log in on a server started with plain `php` showed "Call to undefined function mb_strlen()" | That PHP 8.6 (installed with WinGet) has no `mbstring` extension. `validate.php` counts characters with `mb_strlen` (needed for Arabic and accented text) | Keep `mb_strlen`. The README says to use a PHP with `mbstring` and `pdo_mysql`, such as XAMPP's. Ask the team to start servers with `C:\xampp\php\php.exe` or enable `extension=mbstring` | Pass on XAMPP PHP 8.2, 20 Dec |
| 2 | 20 Dec | After the demo user logged in, its password hash changed from cost 12 (`$2y$12$`) to cost 10 (`$2y$10$`) | New hashes use PHP's default cost 10, but the seed and login's dummy hash were made at cost 12. An unknown email (checked against the cost-12 dummy) would answer more slowly than a known one, which reveals which emails have accounts | Use PHP's default cost everywhere: new seed hash and new dummy hash made with `PASSWORD_DEFAULT` | Pass, section 4 row 18, 20 Dec |
