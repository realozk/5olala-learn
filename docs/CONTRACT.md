# 5olala Learn — Team contract

This file is the single agreement between the five of us. If code and this file disagree, the code is wrong. If this file is wrong, propose a change to Mazen; he updates the file and the changelog at the bottom, then the code follows.

## 1. Product in one paragraph

5olala Learn teaches beginners JavaScript. Every lesson is short, and most end with code you write and run in the browser. The code runs in a Web Worker against test cases; passing earns XP, unlocks the next lesson and keeps your daily streak. Courses are split into chapters, chapters into lessons. Lessons are one of three types: `reading`, `quiz` or `code`.

Stack: HTML, CSS, vanilla JavaScript (ES modules), PHP 8.1+, MySQL 8 or MariaDB 10.4+. No frameworks, no libraries, no build step, no npm.

## 2. Ownership

| # | Page | File | Page id | Who can open it | Owner |
|---|---|---|---|---|---|
| 1 | Home | `index.php` | `home` | Everyone | Unassigned (pair A) |
| 2 | Catalog | `catalog.php` | `catalog` | Everyone | Unassigned (pair A) |
| 3 | Course | `course.php?id={courseId}` | `course` | Everyone (progress shown when logged in) | **Mazen** (was pair B) |
| 4 | Lesson | `lesson.php?id={lessonId}` | `lesson` | Logged in | **Omar** |
| 5 | Help | `help.php` | `help` | Everyone | **Omar** |
| 6 | Register | `register.php` | `register` | Guests only | **Mazen** |
| 7 | Log in | `login.php` | `login` | Guests only | **Mazen** |
| 8 | Dashboard | `dashboard.php` | `dashboard` | Logged in | Unassigned (pair C) |
| 9 | Leaderboard | `leaderboard.php` | `leaderboard` | Everyone | **Mazen** (was pair B) |
| 10 | Settings | `settings.php` | `settings` | Logged in | Unassigned (pair C) |

Pairs for the three unassigned members: **A** = Home + Catalog, **C** = Dashboard + Settings. Pair B (Course + Leaderboard) was never staffed: both members went to pair C, so Mazen took Course and Leaderboard (v3).

Shared files have one owner each. Anyone may propose a change to a shared file, but only through a pull request the owner approves.

| Shared file or area | Owner | Notes |
|---|---|---|
| `includes/bootstrap.php`, `config.php`, `helpers.php`, `auth.php`, `csrf.php`, `validate.php` | Mazen | The PHP API in section 6 |
| `includes/header.php`, `includes/footer.php`, `includes/error.php` | Mazen | Layout shell and navigation |
| `includes/queries/*.php` | Mazen | Every SQL query lives here |
| `sql/schema.sql`, `sql/seed.sql` (users, progress) | Mazen | Lesson rows in the seed come from Omar |
| `public/api/complete.php` | Omar | Uses Mazen's progress functions |
| `public/js/validate.js`, `public/js/rules.json` | Mazen | Shared validation, section 8 |
| `public/css/base.css`, `layout.css`, `components.css` | Omar (extracts them from `lesson.css`) | Design tokens and components, section 9 |
| `public/worker.php`, `includes/runner.worker.js` | Omar | Code runner, section 7.3 |
| `public/assets/icons.svg` | Omar | Anyone may add a symbol through a PR |
| `docs/CONTRACT.md`, `README.md`, the submission zip | Mazen | |

Each member also adds CSS or JavaScript to at least one page they don't own, as the course brief requires. Record it in the work-division table of the report.

## 3. Folder structure

```
public/                    ← the web root; only this folder is served
  index.php  catalog.php  course.php  lesson.php  help.php
  register.php  login.php  logout.php
  dashboard.php  leaderboard.php  settings.php
  worker.php               ← serves includes/runner.worker.js with a strict CSP
  api/complete.php         ← the only JSON endpoint
  css/base.css  css/layout.css  css/components.css
  css/pages/{pageId}.css
  js/validate.js  js/rules.json
  js/pages/{pageId}.js
  js/lesson/editor.js  js/lesson/highlight.js
  assets/icons.svg  assets/mark.svg  assets/img/
includes/                  ← never served
  bootstrap.php  config.php  db.local.php (git-ignored)  db.local.example.php
  helpers.php  auth.php  csrf.php  validate.php
  header.php  footer.php  error.php
  queries/courses.php  queries/progress.php  queries/users.php  queries/messages.php
  runner.worker.js  diagram.php
sql/schema.sql  sql/seed.sql
docs/CONTRACT.md  docs/test-record.md
```

If a server is ever pointed at the project folder instead of `public/`, the `.htaccess` files in `includes/` and `sql/` (containing `Require all denied`) keep those folders private.

Naming: files and CSS classes are `lowercase-with-hyphens`; PHP functions are `snake_case`; JavaScript is `camelCase`; database tables are plural `snake_case`.

## 4. Every page follows this template

```php
<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_login();            // only on login-required pages
                                    // require_guest() on register/login
$page = [
    'id'    => 'dashboard',          // matches the table in section 2
    'title' => 'Dashboard',          // becomes "Dashboard | 5olala Learn"
    'css'   => ['pages/dashboard.css'],
    'js'    => ['pages/dashboard.js'],   // loaded as type="module"
    'data'  => ['xp' => 130],            // optional, becomes #page-data JSON
];

// 1. Read and validate input.  2. Handle POST, then redirect.
// 3. Load data.  Nothing is echoed before header.php.

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Dashboard</h1>
    …
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
```

What `header.php` outputs, in order: doctype, `<html lang="en">`, head with title, `base.css`, `layout.css`, `components.css`, the page's CSS files and its `<script type="module" defer>` files, then `<body class="page-{id}">`, the skip link to `#main`, and the site header with navigation.

What `footer.php` outputs: the site footer with the **site map of all ten pages**, the `#page-data` JSON block when `$page['data']` is set, and the closing tags.

Rules:

- Handle every POST at the top of the page, then **redirect** (Post/Redirect/Get), so reloading never submits twice. On validation errors, render the same page with the errors instead of redirecting.
- Never echo before `header.php`; you can't redirect after output has started.
- Exactly one `<h1>` per page, in `main`. Headings never skip a level. The site header has no headings.
- No inline styles, no `style` attributes, no `<style>` blocks, no `onclick` or other inline handlers, no `alert()`.

### Navigation

- **Header:** logo link to Home · Catalog · Leaderboard · Help, then for guests *Log in* · *Register*, and for users *Dashboard* · *Settings* · *Log out* (a POST form with a CSRF field, styled as a link) and the XP badge. The current page link gets `aria-current="page"`.
- **Footer:** a site map with all ten pages, always visible. *Course* links to `course.php?id=1`. *Lesson* links to the user's next lesson, or `lesson.php?id=1`. *Dashboard* and *Settings* are listed for guests too; they redirect to the login page, which is still a real page. This is how we pass the brief's "every page links to every other page" check.

## 5. Database

Character set `utf8mb4`, engine InnoDB, times stored in the server's time zone (`Asia/Riyadh`, set in `bootstrap.php` and on the connection).

```sql
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(20)  NOT NULL UNIQUE,
  email         VARCHAR(254) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug       VARCHAR(60)  NOT NULL UNIQUE,
  title      VARCHAR(100) NOT NULL,
  summary    VARCHAR(300) NOT NULL,
  level      ENUM('beginner','intermediate') NOT NULL,
  topic      ENUM('basics','functions','arrays','dom','async') NOT NULL,
  position   SMALLINT UNSIGNED NOT NULL
);

CREATE TABLE chapters (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id  INT UNSIGNED NOT NULL,
  title      VARCHAR(100) NOT NULL,
  position   SMALLINT UNSIGNED NOT NULL,
  UNIQUE (course_id, position),
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE lessons (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  chapter_id INT UNSIGNED NOT NULL,
  position   SMALLINT UNSIGNED NOT NULL,
  type       ENUM('reading','quiz','code') NOT NULL,
  title      VARCHAR(100) NOT NULL,
  intro      TEXT NOT NULL,
  hint       TEXT NULL,
  xp_reward  SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  data       JSON NOT NULL,          -- shape depends on type, see below
  UNIQUE (chapter_id, position),
  FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE
);

CREATE TABLE completions (
  user_id      INT UNSIGNED NOT NULL,
  lesson_id    INT UNSIGNED NOT NULL,
  completed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, lesson_id),
  FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
  FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

CREATE TABLE contact_messages (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NULL,
  name       VARCHAR(60)  NOT NULL,
  email      VARCHAR(254) NOT NULL,
  topic      ENUM('bug','content','account','other') NOT NULL,
  message    TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
```

Decisions behind it:

- **XP is not stored.** It is `SUM(lessons.xp_reward)` over the user's completions, so it can never drift out of sync. Level = `floor(xp / 100) + 1`.
- **A completion is written once.** The primary key `(user_id, lesson_id)` makes replays harmless; use `INSERT IGNORE` and check the affected row count to know whether it was new.
- **Lesson order** is chapter position, then lesson position, inside one course. A lesson is unlocked when it is the first lesson of its course, or the lesson before it is completed.
- **Streak** = the number of consecutive days, ending today or yesterday, with at least one completion.
- Deleting a user deletes their completions; their contact messages stay with `user_id` set to NULL.

### `lessons.data` by type

```json
// reading
{ "body": ["Paragraph one.", "Paragraph two."], "example": "const x = 1;" }

// quiz  — "answer" never leaves the server
{ "question": "What does typeof [] return?",
  "options": ["\"array\"", "\"object\"", "\"list\""],
  "answer": 1,
  "explain": "Arrays are objects in JavaScript." }

// code
{ "function": "add",
  "params": ["a", "b"],
  "starter": "function add(a, b) {\n  // Return the sum of a and b\n  return 0;\n}",
  "tests": [ { "args": [2, 3], "expect": 5 },
             { "args": [10, -4], "expect": 6 } ] }
```

`body` paragraphs and `example` are plain text; pages print them with `e()`. No lesson stores HTML.

### Seed data (`sql/seed.sql`)

- Five courses so the catalog filter has something to filter. *JavaScript Basics* is complete (3 chapters, about 12 lessons, all three lesson types). The other four have 2–3 lessons each.
- Eight demo users with completions spread over the last 30 days, so the leaderboard, streaks and the activity calendar have data. The demo login is listed in `README.md`, never in the page.
- Omar writes the lesson rows; Mazen writes the rest.

## 6. PHP API (`includes/`)

`bootstrap.php` is the only file a page requires. It sets the time zone, starts the session with `httponly` and `SameSite=Lax` cookies, loads config, and requires every file below.

### helpers.php

| Function | Does |
|---|---|
| `e(mixed $value): string` | `htmlspecialchars` with `ENT_QUOTES`, UTF-8. Use on **every** value printed into HTML |
| `icon(string $name): string` | `<svg class="icon" aria-hidden="true"><use href="assets/icons.svg#name"></use></svg>` |
| `query_int(string $key): ?int` | Positive integer from `$_GET`, otherwise `null` |
| `post_string(string $key): string` | Trimmed string from `$_POST`; arrays and missing keys become `''` |
| `redirect(string $path): never` | `Location` header to a relative path, then exit |
| `render_error(int $status, string $message): never` | Full page with header and footer using `includes/error.php`, with the right status code (400, 403, 404, 405, 500) |
| `flash(string $type, string $message): void` | Stores a one-time message; types `success`, `error`, `info` |
| `render_flashes(): string` | Prints stored messages as `<div class="flash flash-{type}" role="status">` and clears them |
| `json_response(array $data, int $status = 200): never` | For `api/` only |
| `level_for_xp(int $xp): int` | `intdiv($xp, 100) + 1` |

### auth.php

| Function | Does |
|---|---|
| `current_user(): ?array` | `['id', 'username', 'email', 'created_at']` or `null` |
| `require_login(): array` | Returns the user, or redirects to `login.php?next={current path}` |
| `require_guest(): void` | Redirects logged-in users to `dashboard.php` |
| `login_user(array $user): void` | `session_regenerate_id(true)`, stores the user id |
| `logout_user(): void` | Clears the session and its cookie |
| `safe_next(?string $next): string` | Only accepts our own page names (for example `lesson.php?id=4`); anything else becomes `dashboard.php`. Stops open redirects |

### csrf.php

| Function | Does |
|---|---|
| `csrf_token(): string` | The session's token, created once |
| `csrf_field(): string` | `<input type="hidden" name="csrf" value="…">` — every POST form prints it |
| `csrf_check(): void` | Compares `$_POST['csrf']` with `hash_equals`. On failure: `render_error(403, …)` for pages, a JSON 403 for `api/` |

### validate.php

`validate(array $input, array $fields): array` returns `[$clean, $errors]`. `$fields` maps input names to rule names from section 8, for example `['email' => 'email', 'password' => 'password_current']`. `$errors` maps a field name to its message. Uniqueness checks (username, email) are done by the page after `validate()`, using the users queries.

### queries/ — every SQL statement lives here

All queries use PDO prepared statements. `db(): PDO` (in `bootstrap.php`) returns one shared connection with `ERRMODE_EXCEPTION`, `FETCH_ASSOC` and emulated prepares off.

**Stub first.** On day one Mazen commits every function below returning fixed sample arrays in exactly these shapes. Pages are built against the stubs, and the real SQL replaces them later without any page changing.

`queries/courses.php`

| Function | Returns |
|---|---|
| `courses_list(?int $userId): array` | List of `['id', 'title', 'summary', 'level', 'topic', 'lesson_count', 'completed_count']` ordered by position. `completed_count` is 0 for guests |
| `course_by_id(int $id): ?array` | `['id', 'title', 'summary', 'level', 'topic']` |
| `course_outline(int $courseId, ?int $userId): array` | Chapters: `['id', 'title', 'lessons' => [['id', 'title', 'type', 'xp_reward', 'completed' => bool, 'unlocked' => bool]]]` |
| `lesson_by_id(int $id): ?array` | `['id', 'course_id', 'course_title', 'chapter_title', 'position_in_course', 'lesson_count', 'type', 'title', 'intro', 'hint', 'xp_reward', 'data' => array]` (data already decoded) |
| `next_lesson_id(int $lessonId): ?int` | The following lesson in the same course, or `null` at the end |

`queries/progress.php`

| Function | Returns |
|---|---|
| `is_unlocked(int $userId, int $lessonId): bool` | Rule from section 5 |
| `is_completed(int $userId, int $lessonId): bool` | |
| `complete_lesson(int $userId, int $lessonId): bool` | `true` if newly completed, `false` if it already was |
| `user_xp(int $userId): int` | Total XP |
| `streak_days(int $userId): int` | Current streak |
| `continue_lesson(int $userId): ?array` | First unlocked, not completed lesson: `['id', 'title', 'course_title']` |
| `recent_activity(int $userId, int $limit = 10): array` | `['lesson_id', 'lesson_title', 'course_title', 'xp_reward', 'completed_at']` newest first |
| `activity_by_day(int $userId, int $days = 84): array` | `['2026-12-19' => 3, …]`, only days with activity |
| `leaderboard(string $range, int $limit = 20): array` | `$range` is `week` or `all`: `['rank', 'user_id', 'username', 'xp', 'lessons']` |
| `user_rank(int $userId, string $range): ?int` | `null` when the user has no XP in that range |

`queries/users.php`: `find_user_by_email(string $email): ?array`, `find_user_by_username(string $username): ?array`, `find_user_by_id(int $id): ?array` (all include `password_hash`, which never leaves PHP), `create_user(string $username, string $email, string $password): int`, `update_email(int $id, string $email): void`, `update_password(int $id, string $password): void`, `delete_user(int $id): void`. Passwords are hashed inside these functions with `password_hash($password, PASSWORD_DEFAULT)`.

`queries/messages.php`: `save_message(?int $userId, string $name, string $email, string $topic, string $message): int`.

Need a query that isn't listed? Ask Mazen, or open a PR adding it to the right file with the same rules. No SQL in page files.

## 7. JavaScript contract

### 7.1 Files and loading

- One module per page: `public/js/pages/{pageId}.js`, loaded by `header.php` as `<script type="module">`. Modules keep each file's variables private, so pages cannot collide.
- Shared modules are imported, never copied: `import { attachValidation } from "../validate.js";`
- Data from PHP reaches JS only through `<script type="application/json" id="page-data">`, printed by the footer with `json_encode($page['data'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)`. Read it with `JSON.parse(document.getElementById("page-data").textContent)`.
- Every listener is added with `addEventListener` in the page's module.
- Text that came from a user or the database is written with `textContent`, never `innerHTML`.
- Every page works without JavaScript for reading and navigation. Filters and toggles fall back to normal links or GET forms; only running code needs JavaScript (show a `<noscript>` note there).
- Messages to the user appear in the page (a field error, a `role="status"` line, a flash), never in `alert()`.

### 7.2 The JSON endpoint: `POST api/complete.php`

The lesson page calls it when a code lesson passes, a quiz is answered, or a reading lesson is marked done.

Request (`application/x-www-form-urlencoded`):

| Field | Rule |
|---|---|
| `csrf` | Required |
| `lesson_id` | Positive integer |
| `answer` | Quiz lessons only: an option index |

Server order of checks: method is POST (405) → CSRF (403) → logged in (401) → lesson exists (404) → lesson unlocked (403) → quiz answer correct (422) → `complete_lesson()`.

Success, status 200:

```json
{ "ok": true, "newly_completed": true, "xp_gained": 10, "xp_total": 130,
  "level": 2, "streak": 4, "next_lesson_id": 5 }
```

`xp_gained` is 0 on a replay. `next_lesson_id` is `null` at the end of a course.

Every error has the same shape and a sentence the page can show as is:

```json
{ "ok": false, "error": "Finish the previous lesson first." }
```

A wrong quiz answer also returns `"correct": false`.

### 7.3 Code runner (Web Worker)

`new Worker("worker.php")`, one fresh worker per run, terminated after **2 seconds**.

Message in: `{ code, function, tests: [{ args, expect }] }`

Message out, success: `{ results: [{ passed: bool, actual: string }], logs: [string] }`
Message out, failure: `{ error: string, logs: [string] }`

Comparison: numbers are equal within `1e-9`; arrays and objects compare by `JSON.stringify`; everything else with `Object.is`. Logs are capped at 30 lines of 500 characters.

The browser decides whether code passed, so a student can fake a pass. We accept that and say so in the report. Quiz answers are checked on the server.

## 8. Forms and validation

Rules live once in `public/js/rules.json`. `validate.js` uses them in the browser and `validate.php` reads the same file on the server, so messages are identical in both places. Patterns are written so they work in both PHP and JS.

| Rule name | Used by | Constraint | Message |
|---|---|---|---|
| `username` | Register | Required, 3–20 characters, `^[a-z0-9_]+$`, unique | Use 3–20 lowercase letters, numbers or underscores. / That username is taken. |
| `email` | Register, Settings, Help | Required, at most 254 characters, valid address (PHP `FILTER_VALIDATE_EMAIL`), unique for accounts | Enter an email address like name@example.com. / An account already uses this email. |
| `password_new` | Register, Settings | 8–72 characters, at least one letter and one digit | Use 8–72 characters with at least one letter and one number. |
| `password_confirm` | Register, Settings | Equals `password_new` | The passwords don't match. |
| `password_current` | Log in, Settings | Required; checked with `password_verify` | Enter your password. / Your current password is incorrect. |
| `name` | Help | Required, 2–60 characters | Enter your name (2–60 characters). |
| `contact_topic` | Help | One of `bug`, `content`, `account`, `other` | Choose a topic. |
| `message` | Help | Required, 20–2000 characters | Write at least 20 characters (at most 2000). |
| `confirm_username` | Settings, delete account | Equals the user's username | Type your username to confirm. |
| `search` | Catalog | Optional, at most 50 characters | Search with 50 characters or fewer. |
| `level`, `topic` filter | Catalog | One of the enum values, or empty | Ignored if invalid |
| `range` | Leaderboard | `week` or `all`; anything else becomes `all` | — |
| any `id` | Course, Lesson | Positive integer that exists | 404 page |

Login failures always say **"Email or password is incorrect."**, never which part was wrong.

### Field markup (identical on every form)

```html
<form method="post" novalidate data-validate>
  <?= csrf_field() ?>
  <div class="form-error" role="alert" hidden></div>
  <div class="field">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" autocomplete="email" required
           aria-describedby="email-error"
           value="<?= e($old['email'] ?? '') ?>"
           <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>>
    <p class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></p>
  </div>
  <div class="form-actions"><button class="btn btn-primary">Create account</button></div>
</form>
```

- `novalidate` turns off the browser's bubbles so our messages show instead; the HTML attributes (`required`, `type`, `maxlength`) stay for meaning.
- A hint goes in `<p class="field-hint" id="email-hint">`, added to `aria-describedby`.
- Passwords are never put back into `value` after an error.

### `validate.js`

```js
import { attachValidation } from "../validate.js";
attachValidation(document.querySelector("#register-form"), {
  username: "username", email: "email",
  password: "password_new", password_confirm: "password_confirm",
});
```

Behaviour: on submit, check every field; write messages into the `-error` paragraphs; set `aria-invalid="true"`; move focus to the first invalid field; stop the submit. A field is re-checked when it loses focus once it has shown an error, and its error clears as soon as it becomes valid. Server-rendered errors use the same markup, so they look the same.

## 9. CSS contract

Load order: `base.css` → `layout.css` → `components.css` → `pages/{pageId}.css`.

- `base.css`: tokens, reset, typography, links, focus ring, `.sr-only`, `.skip`.
- `layout.css`: `.container`, site header, navigation, footer, page grid.
- `components.css`: the shared components below.
- `pages/{pageId}.css`: **every** selector starts with `.page-{pageId}`. No bare element selectors in page files. This is the fix for the current `lesson.css`, where rules for `nav`, `label`, `h2`, `th`, `td` and `button` would leak into every page.

Tokens (from Omar's lesson page; only `base.css` contains colour values):

```css
--page: #101215;  --panel: #171a1f;  --raised: #1d2026;  --line: #30353d;
--text: #f4f6f8;  --muted: #a2abb8;  --accent: #70efb6;  --danger: #ff9696;
--sans: -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
--mono: "SFMono-Regular", Menlo, Consolas, "Liberation Mono", monospace;
--radius: 8px;  --gap: 16px;
```

Components:

| Class | Use |
|---|---|
| `.btn`, `.btn-primary`, `.btn-danger`, `.btn-quiet` | All buttons and button-like links; 44px minimum height |
| `.field`, `.field-hint`, `.field-error`, `.form-error`, `.form-actions` | Forms, section 8 |
| `.card` | Course cards on Home, Catalog, Dashboard |
| `.data-table` | Every data table, with a `<caption>` and `scope` on header cells |
| `.badge` | Level, XP, lesson type |
| `progress.progress` | Course and level progress (the native `<progress>` element, labelled) |
| `.flash`, `.flash-success`, `.flash-error`, `.flash-info` | One-time messages |
| `.empty` | Empty states ("No courses match these filters.") |
| `.lock` | Locked lesson: icon **and** the word "Locked", never colour alone |

Breakpoints: `max-width: 950px` (one column) and `max-width: 560px` (phone). Nothing may scroll sideways at 320px wide, except inside a `.scroll` wrapper around a wide table.

Look: dark, one green accent used only for things you can act on or that succeeded, monospace for code and numbers. No gradients, no emoji, no stock illustrations.

## 10. Accessibility and safety checklist (every page)

- One `<h1>`, landmarks `header`, `nav`, `main`, `footer`; headings in order.
- Every input has a `<label for>`; every image has meaningful `alt` (or `alt=""` if decorative); icons are `aria-hidden`.
- Everything works with the keyboard alone, focus is always visible, and nothing traps focus.
- Text contrast at least 4.5:1 (check `--muted` on `--panel`).
- State is never shown by colour alone (pass/fail, locked, current).
- Dynamic results are announced: a `role="status"` region for results, `role="alert"` for form errors.
- Every value printed into HTML goes through `e()`. Every SQL statement is prepared. Every POST has a CSRF field. Every `?id=` is checked and returns 404 when it doesn't exist.
- Server-side validation is complete on its own; the JavaScript checks are only for convenience.
- No PHP warnings or notices on the page, and no errors in the browser console.

## 11. Definition of done (a page is finished when)

1. It follows the template in section 4 and passes the checklist in section 10.
2. The rendered HTML passes the W3C Markup Validator and its CSS passes the W3C CSS Validator. Validate the page's **output** (by URL or by pasting view-source), not the `.php` file.
3. It works at 320, 375, 768 and 1280 pixels wide.
4. Its rows in `docs/test-record.md` are filled with real results.
5. The owner has written, for the report: one paragraph describing the page, its entries in the feature list, what it validates, and two screenshots (desktop and phone).
6. The owner can explain every line of it out loud. Anything you can't explain, rewrite until you can.

## 12. Running it

**Local (everyone):** XAMPP (PHP 8.1+ with MariaDB). Create a database `5olala`, import `sql/schema.sql`, then `sql/seed.sql`, copy `includes/db.local.example.php` to `includes/db.local.php` and fill in the credentials. Serve `public/` (`php -S 127.0.0.1:8196 -t public`, or point XAMPP at it).

`db.local.php` returns:

```php
<?php
return ['host' => '127.0.0.1', 'port' => 3306, 'name' => '5olala',
        'user' => 'root', 'pass' => '', 'debug' => true];
```

`debug` true shows PHP errors. With `debug` false, errors go to the log and the user sees the 500 page; test this once before submission.

**No hosting.** The course accepts "the site, as a link or an archive" (Lab 8), so we submit an archive and do not host the site.

**Submission (Mazen):** a zip of the project including `sql/` and a README with the run steps and the demo login, without `includes/db.local.php`. Before zipping, unzip a fresh copy on a clean machine and set it up by following only the README; the grader will do exactly that.

## 13. How we work

- One branch per person per feature; merge into `main` through a pull request that one other member has read. Mazen merges. `main` must always run.
- Never edit a file you don't own without the owner's approval. Shared files are listed in section 2.
- Any change to sections 5–9 (schema, PHP API, JSON shapes, rules, CSS tokens) is a contract change: agree it in the group chat first, then Mazen updates this file and the changelog.
- Every member keeps their earlier versions; the presentation requires it.

### Order of work

1. **Skeleton** — Mazen: `bootstrap`, helpers, auth, CSRF, header, footer, error page, schema, stub queries. Omar: split `lesson.css` into `base`, `layout`, `components` and `pages/lesson.css`. Everyone else: write the page's content and HTML structure on paper or in plain HTML.
2. **Pages on stubs** — all ten pages exist, linked, with real markup and CSS, using the stub data. Every link lands on a real page.
3. **Interaction and validation** — each page's JavaScript and both client and server validation.
4. **Real data** — stubs replaced with SQL, seed data loaded, everything re-tested on a fresh copy set up from the README.
5. **Freeze and test** — no new features. Fill the test record, validate, screenshot, write the report.
6. **Presentation** — each member rehearses explaining their own two pages.

## Changelog

- v1 — first version.
- v2 (19 Dec 2026) — no hosting: Lab 8 accepts the site as a link or an archive, so we submit a zip. Section 12 rewritten; sections 2, 3 and 13 no longer mention the hosted copy.
- v3 (21 Dec 2026) — Course and Leaderboard move from pair B to Mazen (section 2), because both remaining members were assigned to pair C.
