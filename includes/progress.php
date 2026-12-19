<?php
// Temporary progress for a single browser session. Lessons unlock in order.
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$completed = $_SESSION['lessonsCompleted'] ?? 0;
$reward = 10;

if ($id > $completed + 1) {
    http_response_code(403);
    $next = $completed + 1;
    exit('This lesson is locked. <a href="lesson.php?id=' . $next . '">Finish lesson ' . $next . ' first</a>.');
}

// A GET reads progress. Only a POST can change it.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit(json_encode(['error' => 'Reload the page before saving.']));
    }

    // Repeating a completed lesson must never increase the score.
    $completed = max($completed, $id);
    $_SESSION['lessonsCompleted'] = $completed;
    exit(json_encode(['completed' => $completed, 'xp' => $completed * $reward]));
}
