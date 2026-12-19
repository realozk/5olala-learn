<?php
// Small functions every page uses (CONTRACT section 6, helpers.php).

// Escape a value for HTML. Use it on every value printed into a page, so text
// such as <script> is shown as text instead of being run.
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function icon(string $name): string
{
    return '<svg class="icon" aria-hidden="true"><use href="assets/icons.svg#' . e($name) . '"></use></svg>';
}

// A positive whole number from the address bar (?id=4), otherwise null.
function query_int(string $key): ?int
{
    $value = filter_var($_GET[$key] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $value === false ? null : $value;
}

// A trimmed string from a form. Arrays (name[]=...) and missing keys become ''.
function post_string(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

// Show a full error page (header, message, footer) with the right status code.
function render_error(int $status, string $message): never
{
    $titles = [
        400 => 'Bad request',
        403 => 'Access denied',
        404 => 'Page not found',
        405 => 'Method not allowed',
        500 => 'Something went wrong',
    ];
    $errorTitle = $titles[$status] ?? 'Error';

    // Throw away anything the page printed before the error happened.
    if (ob_get_level() > 0) {
        ob_clean();
    }
    http_response_code($status);

    $page = ['id' => 'error', 'title' => $errorTitle, 'css' => [], 'js' => []];
    require __DIR__ . '/header.php';
    require __DIR__ . '/error.php';
    require __DIR__ . '/footer.php';
    exit;
}

// A one-time message shown on the next page, for example after a redirect.
function flash(string $type, string $message): void
{
    if (!in_array($type, ['success', 'error', 'info'], true)) {
        $type = 'info';
    }
    $_SESSION['flashes'][] = ['type' => $type, 'message' => $message];
}

function render_flashes(): string
{
    $html = '';
    foreach ($_SESSION['flashes'] ?? [] as $flash) {
        $html .= '<div class="flash flash-' . e($flash['type']) . '" role="status">' . e($flash['message']) . '</div>';
    }
    unset($_SESSION['flashes']);
    return $html;
}

// Only for files in public/api/.
function json_response(array $data, int $status = 200): never
{
    if (ob_get_level() > 0) {
        ob_clean();
    }
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_THROW_ON_ERROR);
    exit;
}

function level_for_xp(int $xp): int
{
    return intdiv($xp, 100) + 1;
}
