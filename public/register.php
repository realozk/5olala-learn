<?php
// Register: create an account, log in, go to the dashboard.
require __DIR__ . '/../includes/bootstrap.php';
require_guest();

$old = [];     // what the visitor typed, shown again after an error (never passwords)
$errors = [];  // field name => message

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    [$clean, $errors] = validate($_POST, [
        'username'         => 'username',
        'email'            => 'email',
        'password'         => 'password_new',
        'password_confirm' => 'password_confirm',
    ]);
    // Emails are stored in lowercase, so Sara@Example.com and sara@example.com are one account.
    $clean['email'] = mb_strtolower($clean['email']);
    $old = ['username' => $clean['username'], 'email' => $clean['email']];

    // Only look for a taken name or email if the value itself is valid.
    if (!isset($errors['username']) && find_user_by_username($clean['username']) !== null) {
        $errors['username'] = 'That username is taken.';
    }
    if (!isset($errors['email']) && find_user_by_email($clean['email']) !== null) {
        $errors['email'] = 'An account already uses this email.';
    }

    if ($errors === []) {
        try {
            $userId = create_user($clean['username'], $clean['email'], $clean['password']);
            login_user(['id' => $userId]);
            flash('success', 'Welcome to 5olala Learn');
            redirect('dashboard.php');
        } catch (PDOException $error) {
            // Two people can pass the checks above at the same moment. The UNIQUE
            // keys in the database then refuse the second insert with error 1062.
            $duplicateKey = ($error->errorInfo[1] ?? null) === 1062
                && preg_match("/for key '([^']+)'/", $error->getMessage(), $match) === 1;
            if (!$duplicateKey) {
                throw $error; // a different problem: let the 500 page handle it
            }
            if (str_ends_with($match[1], 'username')) {
                $errors['username'] = 'That username is taken.';
            } else {
                $errors['email'] = 'An account already uses this email.';
            }
        }
    }
}

// Prints aria-invalid and aria-describedby for one field.
$fieldAttributes = static function (string $name, bool $hasHint) use ($errors): string {
    $describedBy = ($hasHint ? $name . '-hint ' : '') . $name . '-error';
    $invalid = isset($errors[$name]) ? ' aria-invalid="true"' : '';
    return 'aria-describedby="' . e($describedBy) . '"' . $invalid;
};

$page = [
    'id'    => 'register',
    'title' => 'Register',
    'css'   => ['pages/register.css'],
    'js'    => ['pages/register.js'],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <div class="auth-card">
        <h1>Create your account</h1>
        <p class="auth-lead">Save your progress, earn XP and keep your daily streak.</p>

        <form id="register-form" method="post" action="register.php" novalidate data-validate>
            <?= csrf_field() ?>
            <div class="form-error" role="alert" hidden></div>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" autocomplete="username"
                       required minlength="3" maxlength="20" autocapitalize="none" spellcheck="false"
                       value="<?= e($old['username'] ?? '') ?>"
                       <?= $fieldAttributes('username', true) ?>>
                <p class="field-hint" id="username-hint">3–20 lowercase letters, numbers or underscores. Shown on the leaderboard.</p>
                <p class="field-error" id="username-error"><?= e($errors['username'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email"
                       required maxlength="254"
                       value="<?= e($old['email'] ?? '') ?>"
                       <?= $fieldAttributes('email', true) ?>>
                <p class="field-hint" id="email-hint">You log in with this address.</p>
                <p class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-row">
                    <input id="password" name="password" type="password" autocomplete="new-password"
                           required minlength="8" maxlength="72"
                           <?= $fieldAttributes('password', true) ?>>
                    <button class="btn btn-quiet password-toggle" type="button"
                            aria-controls="password" aria-pressed="false" hidden>Show password</button>
                </div>
                <!-- The checklist is the hint. register.js marks each line as it is met. -->
                <ul class="field-hint password-checklist" id="password-hint">
                    <li data-check="length">8–72 characters</li>
                    <li data-check="letter">At least one letter</li>
                    <li data-check="digit">At least one number</li>
                </ul>
                <p class="sr-only" id="password-status" aria-live="polite"></p>
                <p class="field-error" id="password-error"><?= e($errors['password'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="password_confirm">Confirm password</label>
                <div class="password-row">
                    <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password"
                           required maxlength="72"
                           <?= $fieldAttributes('password_confirm', false) ?>>
                    <button class="btn btn-quiet password-toggle" type="button"
                            aria-controls="password_confirm" aria-pressed="false" hidden>Show password</button>
                </div>
                <p class="field-error" id="password_confirm-error"><?= e($errors['password_confirm'] ?? '') ?></p>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Create account</button>
            </div>
        </form>

        <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
