<?php
// Who is logged in (CONTRACT section 6, auth.php).
// The session stores only the user's id; the rest is read from the database,
// so a changed email shows up straight away.

// Only the explicit local test router defines this constant. Stop using
// the demo automatically when the team replaces the sample users or progress.
function local_demo_enabled(): bool
{
    return PHP_SAPI === 'cli-server'
        && defined('LEARN_LOCAL_DEMO') && LEARN_LOCAL_DEMO === true
        && function_exists('stub_demo_user') && function_exists('stub_completed_lessons');
}

function current_user(): ?array
{
    // Never persist a demo user_id that could carry over to normal mode.
    if (local_demo_enabled()) {
        if (!empty($_SESSION['demo_signed_out'])) {
            return null;
        }
        $demo = stub_demo_user();
        unset($demo['password_hash']);
        return $demo;
    }

    // static: look the user up once per request, however often this is called.
    static $loaded = false;
    static $user = null;

    if (!$loaded) {
        $loaded = true;
        $id = $_SESSION['user_id'] ?? null;
        if (is_int($id)) {
            $row = find_user_by_id($id);
            if ($row === null) {
                unset($_SESSION['user_id']); // the account was deleted
            } else {
                // Leave password_hash out: it never leaves PHP.
                $user = [
                    'id'         => (int) $row['id'],
                    'username'   => $row['username'],
                    'email'      => $row['email'],
                    'created_at' => $row['created_at'],
                ];
            }
        }
    }
    return $user;
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        // Remember where the visitor wanted to go, e.g. lesson.php?id=4.
        $here = basename($_SERVER['SCRIPT_NAME']);
        if (($_SERVER['QUERY_STRING'] ?? '') !== '') {
            $here .= '?' . $_SERVER['QUERY_STRING'];
        }
        redirect('login.php?next=' . rawurlencode($here));
    }
    return $user;
}

function require_guest(): void
{
    if (current_user() !== null) {
        redirect('dashboard.php');
    }
}

function login_user(array $user): void
{
    // A new session id at login stops "session fixation": an attacker who
    // planted a session id before login cannot use it afterwards.
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    unset($_SESSION['csrf']); // a fresh form token for the new session
}

function logout_user(): void
{
    // Empty the session and move to a new id (the old one is deleted).
    // We keep a session running so logout.php can still show a flash message.
    $_SESSION = [];
    if (local_demo_enabled()) {
        $_SESSION['demo_signed_out'] = true;
    }
    session_regenerate_id(true);
}

// Only allow redirects to our own pages, so login.php?next=https://evil.example
// cannot send someone to another site after they log in.
function safe_next(?string $next): string
{
    $next = (string) $next;
    // A page name, optionally followed by one number parameter: lesson.php?id=4
    if (preg_match('/^([a-z]+\.php)(\?[a-z_]+=[0-9]+)?$/', $next, $parts) === 1) {
        $allowed = array_column(PAGES, 'file');
        $notAfterLogin = ['login.php', 'register.php'];
        if (in_array($parts[1], $allowed, true) && !in_array($parts[1], $notAfterLogin, true)) {
            return $next;
        }
    }
    return 'dashboard.php';
}
