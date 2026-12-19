<?php
// The only file a page requires. It prepares everything a page needs:
// settings, the session, the database connection and the shared functions.
declare(strict_types=1);

date_default_timezone_set('Asia/Riyadh');

// 1. Local settings (database login and the debug switch).
$localConfigFile = __DIR__ . '/db.local.php';
if (!is_file($localConfigFile)) {
    http_response_code(500);
    exit('Setup needed: copy includes/db.local.example.php to includes/db.local.php and fill in your database details.');
}
define('DB_CONFIG', require $localConfigFile);
define('DEBUG', (bool) (DB_CONFIG['debug'] ?? false));

// While debugging we want to see errors; on the hosted site they go to the log only.
error_reporting(E_ALL);
ini_set('display_errors', DEBUG ? '1' : '0');
ini_set('log_errors', '1');

// 2. Buffer the output. If something fails halfway through a page, the error
// page can throw away the half-printed HTML instead of being glued onto it.
ob_start();

// 3. The session. httponly: JavaScript cannot read the cookie. SameSite=Lax:
// other sites cannot send our cookie with their forms. strict mode: PHP refuses
// session ids it did not create itself.
session_start([
    'cookie_httponly'  => true,
    'cookie_samesite'  => 'Lax',
    'cookie_secure'    => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'use_strict_mode'  => true,
    'use_only_cookies' => true,
]);

// 4. One shared database connection, opened the first time a query needs it.
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            DB_CONFIG['host'],
            DB_CONFIG['port'],
            DB_CONFIG['name']
        );
        $pdo = new PDO($dsn, DB_CONFIG['user'], DB_CONFIG['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // real prepared statements
        ]);
        // Same clock as PHP, so NOW() and date() agree (Riyadh has no daylight saving).
        $pdo->exec("SET time_zone = '+03:00'");
    }
    return $pdo;
}

// 5. The shared functions (CONTRACT section 6).
require __DIR__ . '/config.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/csrf.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/validate.php';
require __DIR__ . '/queries/courses.php';
require __DIR__ . '/queries/progress.php';
require __DIR__ . '/queries/users.php';
require __DIR__ . '/queries/messages.php';

// 6. On the hosted site, an unexpected error is logged and the visitor sees
// a plain 500 page with no details. While debugging, PHP shows the full error.
if (!DEBUG) {
    set_exception_handler(function (Throwable $error): void {
        error_log((string) $error);
        try {
            render_error(500, 'Something went wrong on our side. Please try again in a minute.');
        } catch (Throwable $alsoFailed) {
            // The normal error page needs the database for the navigation.
            // If the database is the problem, fall back to a page without it.
            error_log((string) $alsoFailed);
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            http_response_code(500);
            echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
                . '<title>Error | 5olala Learn</title></head><body><main>'
                . '<h1>Something went wrong</h1><p>Please try again in a minute.</p>'
                . '<p><a href="index.php">Go to the home page</a></p></main></body></html>';
        }
    });
}
