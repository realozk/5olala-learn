<?php
// Progress, XP, streaks and the leaderboard (CONTRACT section 6, queries/progress.php).
// Every function below is a STUB with fixed sample data. Step 5 replaces them with SQL.

function is_unlocked(int $userId, int $lessonId): bool
{
    // STUB
    return true;
}

function is_completed(int $userId, int $lessonId): bool
{
    // STUB: lesson 1 counts as done.
    return $lessonId === 1;
}

function complete_lesson(int $userId, int $lessonId): bool
{
    // STUB: pretends the lesson was newly completed; nothing is saved.
    return true;
}

function user_xp(int $userId): int
{
    // STUB
    return 130;
}

function streak_days(int $userId): int
{
    // STUB
    return 4;
}

function continue_lesson(int $userId): ?array
{
    // STUB
    return ['id' => 2, 'title' => 'What is a variable?', 'course_title' => 'JavaScript Basics'];
}

function recent_activity(int $userId, int $limit = 10): array
{
    // STUB
    $rows = [
        ['lesson_id' => 1, 'lesson_title' => 'Add two numbers', 'course_title' => 'JavaScript Basics', 'xp_reward' => 10, 'completed_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))],
        ['lesson_id' => 5, 'lesson_title' => 'Arrow functions', 'course_title' => 'Functions in Depth', 'xp_reward' => 15, 'completed_at' => date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['lesson_id' => 7, 'lesson_title' => 'Looping over a list', 'course_title' => 'Working with Arrays', 'xp_reward' => 10, 'completed_at' => date('Y-m-d H:i:s', strtotime('-3 days'))],
    ];
    return array_slice($rows, 0, $limit);
}

function activity_by_day(int $userId, int $days = 84): array
{
    // STUB: a four-day streak ending today, plus two older days.
    $sample = [0 => 2, 1 => 1, 2 => 3, 3 => 1, 9 => 2, 20 => 1]; // days ago => lessons
    $result = [];
    foreach ($sample as $daysAgo => $count) {
        if ($daysAgo < $days) {
            $result[date('Y-m-d', strtotime("-$daysAgo days"))] = $count;
        }
    }
    return $result;
}

function leaderboard(string $range, int $limit = 20): array
{
    // STUB: the week list is shorter and has smaller numbers than all time.
    $rows = $range === 'week'
        ? [
            ['rank' => 1, 'user_id' => 3, 'username' => 'sara_codes', 'xp' => 60, 'lessons' => 5],
            ['rank' => 2, 'user_id' => 1, 'username' => 'demo', 'xp' => 45, 'lessons' => 4],
            ['rank' => 3, 'user_id' => 5, 'username' => 'khalid99', 'xp' => 20, 'lessons' => 2],
        ]
        : [
            ['rank' => 1, 'user_id' => 3, 'username' => 'sara_codes', 'xp' => 310, 'lessons' => 24],
            ['rank' => 2, 'user_id' => 4, 'username' => 'noor_js', 'xp' => 245, 'lessons' => 19],
            ['rank' => 3, 'user_id' => 1, 'username' => 'demo', 'xp' => 130, 'lessons' => 11],
            ['rank' => 4, 'user_id' => 5, 'username' => 'khalid99', 'xp' => 90, 'lessons' => 8],
            ['rank' => 5, 'user_id' => 6, 'username' => 'lina_dev', 'xp' => 40, 'lessons' => 4],
        ];
    return array_slice($rows, 0, $limit);
}

function user_rank(int $userId, string $range): ?int
{
    // STUB: the demo user (id 1) is 2nd this week and 3rd overall; others have no rank.
    if ($userId !== 1) {
        return null;
    }
    return $range === 'week' ? 2 : 3;
}
