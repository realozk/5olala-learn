# Local demo login

Run these commands from the repository root. On a fresh checkout, copy
`includes/db.local.example.php` to `includes/db.local.php` once, as in the README.
Leave an existing local config in place.

## Start with the demo account

```sh
php -S 127.0.0.1:8197 -t public tests/demo.php
```

For Windows with XAMPP, use this command in a terminal in the project folder.

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8197 -t public tests/demo.php
```

Open [the lesson](http://127.0.0.1:8197/lesson.php?id=1) on the same computer.
Use the exact IP address in the link. **Log out (demo)** in the navigation
means the demo is active. Each developer runs their own local server.

- Open Dashboard, Settings and Lesson without entering a password.
- Select **Log out (demo)** to try guest pages, including Register and Log in.
- Open a protected page as a guest and select **Continue as demo** to return to it.
- The demo uses the project's sample account and progress. Lesson locks, quiz
  checks and form tokens still apply. The current progress stubs do not persist changes.

## Stop the demo

Press Ctrl+C in the demo terminal. To start with normal authentication run:

```sh
php -S 127.0.0.1:8196 -t public
```

Open [a protected page](http://127.0.0.1:8196/dashboard.php) as a guest.
It should redirect to the normal login page. No edits or database changes are needed.
You can run both servers side by side since the demo uses a separate session cookie.

## Remove after testing

Only the explicit test router defines the demo switch. The normal server and
Apache leave it off. The demo also requires the sample user and progress helpers.
Retire the test router and demo-only branches when replacing those helpers with
database access. The feature is kept in one commit so the team can revert it.
