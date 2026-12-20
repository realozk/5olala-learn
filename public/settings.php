<?php
// Settings: change email, change password, delete the account.
// Three forms share this page. A hidden "action" field says which one was sent.
require __DIR__ . '/../includes/bootstrap.php';
$user = require_login();

$old = [];     // what was typed, shown again after an error (never passwords)
$errors = [];  // field name => message
$active = '';  // which form the errors belong to

// Checks a typed password against the stored hash. The hash never leaves PHP,
// so it is read here and not kept in $user.
$passwordMatches = static function (string $typed) use ($user): bool {
    $row = find_user_by_id($user['id']);
    return $row !== null && password_verify($typed, $row['password_hash']);
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $active = post_string('action');

    if ($active === 'email') {
        [$clean, $errors] = validate($_POST, [
            'email'          => 'email',
            'email_password' => 'password_current',
        ]);
        // Emails are stored in lowercase (same rule as register.php).
        $clean['email'] = mb_strtolower($clean['email']);
        $old['email'] = $clean['email'];

        if (!isset($errors['email'])) {
            $owner = find_user_by_email($clean['email']);
            if ($clean['email'] === $user['email']) {
                $errors['email'] = 'That is already your email address.';
            } elseif ($owner !== null && (int) $owner['id'] !== $user['id']) {
                $errors['email'] = 'An account already uses this email.';
            }
        }
        if (!isset($errors['email_password']) && !$passwordMatches($clean['email_password'])) {
            $errors['email_password'] = 'Your current password is incorrect.';
        }

        if ($errors === []) {
            try {
                update_email($user['id'], $clean['email']);
                flash('success', 'Your email address was changed.');
                redirect('settings.php');
            } catch (PDOException $error) {
                // Someone may take the address between the check above and this update.
                // The UNIQUE key then refuses it with error 1062.
                if (($error->errorInfo[1] ?? null) !== 1062) {
                    throw $error; // a different problem: the 500 page handles it
                }
                $errors['email'] = 'An account already uses this email.';
            }
        }
    } elseif ($active === 'password') {
        [$clean, $errors] = validate($_POST, [
            'current_password'     => 'password_current',
            'new_password'         => 'password_new',
            'new_password_confirm' => 'password_confirm',
        ]);

        if (!isset($errors['current_password']) && !$passwordMatches($clean['current_password'])) {
            $errors['current_password'] = 'Your current password is incorrect.';
        }
        if (!isset($errors['new_password']) && !isset($errors['current_password'])
            && $clean['new_password'] === $clean['current_password']) {
            $errors['new_password'] = 'Choose a password you are not using now.';
        }

        if ($errors === []) {
            update_password($user['id'], $clean['new_password']);
            // A new session id after a security change, as at login.
            login_user(['id' => $user['id']]);
            flash('success', 'Your password was changed.');
            redirect('settings.php');
        }
    } elseif ($active === 'delete') {
        [$clean, $errors] = validate($_POST, ['confirm_username' => 'confirm_username']);

        // The rule only checks that something was typed; the page compares it.
        if (!isset($errors['confirm_username']) && $clean['confirm_username'] !== $user['username']) {
            $errors['confirm_username'] = 'Type your username to confirm.';
        }

        if ($errors === []) {
            delete_user($user['id']);
            logout_user();
            flash('success', 'Your account was deleted.');
            redirect('index.php');
        }
    } else {
        render_error(400, 'That form was not recognised. Go back and try again.');
    }

    // Still here means a form had errors. The message at the top tells the
    // reader to look below, since the three forms are far apart on a phone.
    flash('error', 'Some fields need your attention. They are marked below.');
}

// Prints aria-describedby and aria-invalid for one field.
$fieldAttributes = static function (string $name, bool $hasHint = false) use ($errors): string {
    $describedBy = ($hasHint ? $name . '-hint ' : '') . $name . '-error';
    $invalid = isset($errors[$name]) ? ' aria-invalid="true"' : '';
    return 'aria-describedby="' . e($describedBy) . '"' . $invalid;
};

$page = [
    'id'    => 'settings',
    'title' => 'Settings',
    'css'   => ['pages/settings.css'],
    'js'    => ['pages/settings.js'],
    'data'  => ['username' => $user['username']],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Settings</h1>

    <div class="settings-stack">
        <section class="card" aria-labelledby="account-title">
            <h2 id="account-title">Your account</h2>
            <dl class="account-facts">
                <div><dt>Username</dt><dd><?= e($user['username']) ?></dd></div>
                <div><dt>Email</dt><dd><?= e($user['email']) ?></dd></div>
                <div><dt>Member since</dt><dd><time datetime="<?= e(date('Y-m-d', strtotime($user['created_at']))) ?>"><?= e(date('j F Y', strtotime($user['created_at']))) ?></time></dd></div>
            </dl>
            <p class="field-hint">Your username is shown on the leaderboard and cannot be changed.</p>
        </section>

        <section class="card" aria-labelledby="email-title">
            <h2 id="email-title">Change email</h2>
            <form id="email-form" method="post" action="settings.php" novalidate data-validate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="email">
                <div class="form-error" role="alert" hidden></div>

                <div class="field">
                    <label for="email">New email</label>
                    <input id="email" name="email" type="email" autocomplete="email"
                           required maxlength="254"
                           value="<?= e($old['email'] ?? '') ?>"
                           <?= $fieldAttributes('email', true) ?>>
                    <p class="field-hint" id="email-hint">You log in with this address.</p>
                    <p class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></p>
                </div>

                <div class="field">
                    <label for="email_password">Current password</label>
                    <div class="password-row">
                        <input id="email_password" name="email_password" type="password" autocomplete="current-password"
                               required maxlength="72"
                               <?= $fieldAttributes('email_password') ?>>
                        <button class="btn btn-quiet password-toggle" type="button"
                                aria-controls="email_password" aria-pressed="false" hidden>Show password</button>
                    </div>
                    <p class="field-error" id="email_password-error"><?= e($errors['email_password'] ?? '') ?></p>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Change email</button>
                </div>
            </form>
        </section>

        <section class="card" aria-labelledby="password-title">
            <h2 id="password-title">Change password</h2>
            <form id="password-form" method="post" action="settings.php" novalidate data-validate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="password">
                <div class="form-error" role="alert" hidden></div>

                <div class="field">
                    <label for="current_password">Current password</label>
                    <div class="password-row">
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                               required maxlength="72"
                               <?= $fieldAttributes('current_password') ?>>
                        <button class="btn btn-quiet password-toggle" type="button"
                                aria-controls="current_password" aria-pressed="false" hidden>Show password</button>
                    </div>
                    <p class="field-error" id="current_password-error"><?= e($errors['current_password'] ?? '') ?></p>
                </div>

                <div class="field">
                    <label for="new_password">New password</label>
                    <div class="password-row">
                        <input id="new_password" name="new_password" type="password" autocomplete="new-password"
                               required minlength="8" maxlength="72"
                               <?= $fieldAttributes('new_password', true) ?>>
                        <button class="btn btn-quiet password-toggle" type="button"
                                aria-controls="new_password" aria-pressed="false" hidden>Show password</button>
                    </div>
                    <p class="field-hint" id="new_password-hint">8–72 characters with at least one letter and one number.</p>
                    <p class="field-error" id="new_password-error"><?= e($errors['new_password'] ?? '') ?></p>
                </div>

                <div class="field">
                    <label for="new_password_confirm">Confirm new password</label>
                    <div class="password-row">
                        <input id="new_password_confirm" name="new_password_confirm" type="password" autocomplete="new-password"
                               required maxlength="72"
                               <?= $fieldAttributes('new_password_confirm') ?>>
                        <button class="btn btn-quiet password-toggle" type="button"
                                aria-controls="new_password_confirm" aria-pressed="false" hidden>Show password</button>
                    </div>
                    <p class="field-error" id="new_password_confirm-error"><?= e($errors['new_password_confirm'] ?? '') ?></p>
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Change password</button>
                </div>
            </form>
        </section>

        <section class="card danger-zone" aria-labelledby="delete-title">
            <h2 id="delete-title">Delete account</h2>
            <p>This deletes your account, your XP and all your progress. It cannot be undone. Messages you sent through the Help page stay, without your name attached to your account.</p>
            <form id="delete-form" method="post" action="settings.php" novalidate data-validate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <div class="form-error" role="alert" hidden></div>

                <div class="field">
                    <label for="confirm_username">Type your username (<code><?= e($user['username']) ?></code>) to confirm</label>
                    <input id="confirm_username" name="confirm_username" type="text" autocomplete="off"
                           required autocapitalize="none" spellcheck="false"
                           <?= $fieldAttributes('confirm_username') ?>>
                    <p class="field-error" id="confirm_username-error"><?= e($errors['confirm_username'] ?? '') ?></p>
                </div>

                <div class="form-actions">
                    <button class="btn btn-danger" type="submit">Delete my account</button>
                </div>
            </form>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
