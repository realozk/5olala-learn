<?php
// Opt-in router: php -S 127.0.0.1:8197 -t public tests/demo.php
// Never include this file from the site. Let PHP serve the requested file normally.
declare(strict_types=1);

if (PHP_SAPI !== 'cli-server'
    || ($_SERVER['SERVER_NAME'] ?? '') !== '127.0.0.1'
    || ($_SERVER['REMOTE_ADDR'] ?? '') !== '127.0.0.1'
    || ($_SERVER['HTTP_HOST'] ?? '') !== '127.0.0.1:' . $_SERVER['SERVER_PORT']) {
    http_response_code(403);
    exit('Demo mode requires the local PHP server at 127.0.0.1.');
}

// Localhost cookies span ports. Keep the normal browser session separate.
session_name('LearnDemoSession');
define('LEARN_LOCAL_DEMO', true);
return false;
