<?php
// Protection against cross-site request forgery: another website could make a
// logged-in visitor's browser submit one of our forms. Every form we print
// carries a secret token from the session; a forged form cannot know it.

function csrf_token(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    // hash_equals takes the same time whether the first or the last character
    // differs, so the token cannot be guessed one character at a time.
    if (is_string($sent) && hash_equals(csrf_token(), $sent)) {
        return;
    }

    // The JSON endpoint answers in JSON; pages answer with the 403 page.
    if (str_contains($_SERVER['SCRIPT_NAME'] ?? '', '/api/')) {
        json_response(['ok' => false, 'error' => 'Your session expired. Reload the page and try again.'], 403);
    }
    render_error(403, 'This form has expired or did not come from our site. Go back, reload the page and try again.');
}
