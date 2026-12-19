<?php
// JSON endpoint for completing code, quiz and reading lessons (CONTRACT section 7.2).
// Order of checks: POST (405) -> CSRF (403) -> logged in (401) -> lesson exists (404)
// -> lesson unlocked (403) -> quiz answer correct (422) -> complete_lesson() (200).
require __DIR__ . '/../../includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    json_response(['ok' => false, 'error' => 'Only POST requests are allowed.'], 405);
}

csrf_check();

$user = current_user();
if ($user === null) {
    json_response(['ok' => false, 'error' => 'Log in to save your progress.'], 401);
}

$lessonId = filter_var($_POST['lesson_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$lesson = $lessonId !== false ? lesson_by_id($lessonId) : null;
if ($lesson === null) {
    json_response(['ok' => false, 'error' => 'Lesson not found.'], 404);
}

if (!is_unlocked($user['id'], $lesson['id'])) {
    json_response(['ok' => false, 'error' => 'Finish the previous lesson first.'], 403);
}

if ($lesson['type'] === 'quiz') {
    $options = $lesson['data']['options'] ?? [];
    $answer = filter_var(
        $_POST['answer'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => count($options) - 1]]
    );
    if ($answer === false) {
        json_response(['ok' => false, 'correct' => false, 'error' => 'Choose one of the listed answers.'], 422);
    }
    if ($answer !== (int) $lesson['data']['answer']) {
        json_response(['ok' => false, 'correct' => false, 'error' => 'That answer is not right. Try again.'], 422);
    }
}

$newlyCompleted = complete_lesson($user['id'], $lesson['id']);
$xpGained = $newlyCompleted ? (int) $lesson['xp_reward'] : 0;
$xpTotal = user_xp($user['id']);
$level = level_for_xp($xpTotal);
$streak = streak_days($user['id']);
$nextLessonId = next_lesson_id($lesson['id']);

$response = [
    'ok'              => true,
    'newly_completed' => $newlyCompleted,
    'xp_gained'       => $xpGained,
    'xp_total'        => $xpTotal,
    'level'           => $level,
    'streak'          => $streak,
    'next_lesson_id'  => $nextLessonId,
];

// Only reveal the quiz explanation after the server confirms a right answer.
if ($lesson['type'] === 'quiz') {
    $response['explain'] = $lesson['data']['explain'] ?? '';
}

json_response($response, 200);
