<?php
// Log in with email and password, then go back to the page that sent you here.
require __DIR__ . '/../includes/bootstrap.php';
require_guest();

const LOGIN_MAX_FAILURES = 5;
const LOGIN_LOCK_SECONDS = 60;

// A real bcrypt hash of a random password nobody knows. Checking against it
// when the email is unknown makes both kinds of failure take the same time,
// so the response time does not reveal which emails have accounts.
const LOGIN_DUMMY_HASH = '$2y$10$dLhcFCal4NtIRwSZtTAkLutTLJ26mMr5yDzGsa9uZR9wh8FIzR3fq';

$old = [];
$errors = [];
$formError = ''; // one message for the whole form, shown at the top

// Where to go after logging in. safe_next() only allows our own pages.
$next = safe_next(is_string($_GET['next'] ?? null) ? $_GET['next'] : null);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $next = safe_next(post_string('next'));

    // Throttle: after 5 wrong attempts in this session, refuse for 60 seconds.
    // Clearing cookies starts a new session and gets around this; a real site
    // would count attempts per account and IP address in the database.
    $waitSeconds = ($_SESSION['login_locked_until'] ?? 0) - time();
    if ($waitSeconds > 0) {
        $formError = "Too many failed attempts. Wait $waitSeconds seconds, then try again.";
        $old['email'] = post_string('email');
    } else {
        [$clean, $errors] = validate($_POST, [
            'email'    => 'email',
            'password' => 'password_current',
        ]);
        $clean['email'] = mb_strtolower($clean['email']);
        $old['email'] = $clean['email'];

        if ($errors === []) {
            $user = find_user_by_email($clean['email']);
            // Always run password_verify, even for an unknown email (see LOGIN_DUMMY_HASH).
            $passwordOk = password_verify($clean['password'], $user['password_hash'] ?? LOGIN_DUMMY_HASH);

            if ($user !== null && $passwordOk) {
                unset($_SESSION['login_failures'], $_SESSION['login_locked_until']);
                // PHP's default hashing gets stronger over time; upgrade old hashes on login.
                if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                    update_password((int) $user['id'], $clean['password']);
                }
                login_user($user);
                redirect($next);
            }

            // Never say which part was wrong.
            $_SESSION['login_failures'] = ($_SESSION['login_failures'] ?? 0) + 1;
            if ($_SESSION['login_failures'] >= LOGIN_MAX_FAILURES) {
                $_SESSION['login_locked_until'] = time() + LOGIN_LOCK_SECONDS;
                $_SESSION['login_failures'] = 0;
                $formError = 'Too many failed attempts. Wait ' . LOGIN_LOCK_SECONDS . ' seconds, then try again.';
            } else {
                $formError = 'Email or password is incorrect.';
            }
        }
    }
}

$page = [
    'id'    => 'login',
    'title' => 'Log in',
    'css'   => ['pages/login.css'],
    'js'    => ['pages/login.js'],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <div class="auth-card">
        <h1>Log in</h1>
        <p class="auth-lead">Welcome back. Pick up where you left off.</p>

        <form id="login-form" method="post" action="login.php" novalidate data-validate>
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">
            <!-- tabindex="-1" lets login.js move focus here so the message is read out. -->
            <div class="form-error" id="login-error" role="alert" tabindex="-1"<?= $formError === '' ? ' hidden' : '' ?>><?= e($formError) ?></div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email"
                       required maxlength="254"
                       value="<?= e($old['email'] ?? '') ?>"
                       aria-describedby="email-error"<?= isset($errors['email']) ? ' aria-invalid="true"' : '' ?>>
                <p class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-row">
                    <input id="password" name="password" type="password" autocomplete="current-password"
                           required
                           aria-describedby="password-error"<?= isset($errors['password']) ? ' aria-invalid="true"' : '' ?>>
                    <button class="btn btn-quiet password-toggle" type="button"
                            aria-controls="password" aria-pressed="false" hidden>Show password</button>
                </div>
                <p class="field-error" id="password-error"><?= e($errors['password'] ?? '') ?></p>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Log in</button>
            </div>
        </form>

        <p class="auth-switch">New to 5olala Learn? <a href="register.php">Create an account</a></p>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
