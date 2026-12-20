# 5olala Learn

## Run the whole site

All ten pages run on the shared code in `includes/`, and every query in
`includes/queries/` reads the MySQL database.

1. Start MySQL (in XAMPP: **Start** next to MySQL).
2. In phpMyAdmin, create a database called `5olala` with the collation `utf8mb4_unicode_ci`. Import `sql/schema.sql` into it, then `sql/seed.sql`. Import both again whenever you want the sample data back; `schema.sql` deletes everything first.
3. Copy `includes/db.local.example.php` to `includes/db.local.php` and change the details if your MySQL user or password differ. Git ignores this copy, so your password stays on your computer.
4. Start PHP from the repository folder. Use a PHP with `pdo_mysql` and `mbstring`, for example XAMPP's:

   ```sh
   C:\xampp\php\php.exe -S 127.0.0.1:8196 -t public
   ```

5. Open <http://127.0.0.1:8196/index.php>.

### Demo login

Log in at `login.php` with this account to see the pages a member sees:

| Email | Password |
| --- | --- |
| `demo@example.com` | `learnjs2026` |

The seed also creates seven other learners, so the leaderboard, streaks and
the activity calendar have data. Their completion times are counted back from
the moment you import `seed.sql`, so the demo account always has a 4-day streak
right after an import.

The rest of this README describes Omar's Lesson page milestone.

A beginner JavaScript course built with HTML, CSS, vanilla JavaScript and PHP.
This first milestone covers **one Lesson page** with three exercises. The same
template loads addition, multiplication or averages from the lesson ID.

## Start the lesson

With PHP 8 installed, run this from the repository folder.

```sh
php -S 127.0.0.1:8196 -t public
```

Open [lesson 1](http://127.0.0.1:8196/lesson.php?id=1). Leave the terminal running.
Press Ctrl+C in that terminal to stop the preview. No database, build step or npm install is needed.

1. Select **Run code** with the original starter. Only the zero case passes.
2. Change line 3 to `return a + b;` and run again. All three tests pass and you earn 10 XP.
3. Open **Console** to see the printed result. Select **Next lesson** to try multiplication.

[Follow the step-by-step guide](docs/lesson-walkthrough.md) or [repeat the browser checks](tests/lesson.md).

## Learn from the four Git checkpoints

Click a checkpoint to read its files on GitHub. Each one adds a working piece.

| Checkpoint | What to study |
| --- | --- |
| [Step 1](https://github.com/realozk/5olala-learn/tree/step-1) | PHP data and plain HTML. Run is intentionally disabled. |
| [Step 2](https://github.com/realozk/5olala-learn/tree/step-2) | CSS layout, function diagram, navigation and controls. |
| [Step 3](https://github.com/realozk/5olala-learn/tree/step-3) | Code editor, Web Worker, test feedback and console. |
| [Step 4](https://github.com/realozk/5olala-learn/tree/step-4) | Session progress, server-side lesson locks and browser drafts. |

For example, `git diff step-2 step-3 -- public/js/editor.js` shows how the Run button was wired up.
Work on a branch from the latest `main` so you keep all the features.

## Work together

After accepting the private repository invitation, the second teammate can run:

```sh
git clone https://github.com/realozk/5olala-learn.git
cd 5olala-learn
php -S 127.0.0.1:8196 -t public
```

Use your own GitHub accounts and separate branches. Start each change with a clean working tree.

```sh
git switch main
git pull --ff-only
git switch -c omar/lesson-hints
```

Omar can edit the hints in `includes/lessons.php`. After testing the change:

```sh
git add includes/lessons.php
git commit -m "Clarify the first function hint"
git push -u origin HEAD
```

Open a pull request on GitHub and ask the other person to review it.
For the database work, use a separate branch such as `accounts/progress` and stage the files you changed.
Keep passwords and database credentials outside the repository.

## Where the two parts meet

- **Omar** owns the lesson content, layout, editor, worker and tests.
- **Teammate** can replace the session counter in [progress.php](includes/progress.php) with signed-in users and database completions. Keep the current JSON response fields `completed` and `xp`, or agree on changes together.
- **Both** can test the transition from lesson 1 to lesson 2. Verify that a replay leaves the score unchanged.

The PHP session keeps XP across reloads. Draft code stays in the current browser tab.
Accounts, permanent MySQL progress, other lesson types and the other site pages are future work.
The browser reports success, so the score can be faked. Use this as a practice tool. Run only your own exercises.
