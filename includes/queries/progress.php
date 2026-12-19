<?php
// Progress, XP, streaks and the leaderboard (CONTRACT section 6, queries/progress.php).
// The functions marked STUB use sample data; Step 5 replaces them with SQL.
// They read the same sample courses as queries/courses.php, so numbers agree.

// STUB data: the demo user's completions, lesson id => completed_at.
// 9 lessons and 130 XP: all of chapters 1–2 of JavaScript Basics and the first
// lesson of Functions in Depth. Days with activity: today, 1, 2, 3, 9 and 20
// days ago, so the streak is 4. Other users have completed nothing.
function stub_completed_lessons(int $userId): array
{
    if ($userId !== 1) {
        return [];
    }
    $ago = fn (string $time) => date('Y-m-d H:i:s', strtotime($time));
    return [
        1  => $ago('-20 days'),
        2  => $ago('-9 days'),
        3  => $ago('-3 days'),
        4  => $ago('-2 days -2 hours'),
        5  => $ago('-2 days -1 hour'),
        6  => $ago('-2 days'),
        7  => $ago('-1 day'),
        8  => $ago('-3 minutes'),
        13 => $ago('-2 minutes'),
    ];
}

function is_unlocked(int $userId, int $lessonId): bool
{
    // STUB: reads the "unlocked" flag that course_outline() works out.
    $lesson = lesson_by_id($lessonId);
    if ($lesson === null) {
        return false;
    }
    foreach (course_outline($lesson['course_id'], $userId) as $chapter) {
        foreach ($chapter['lessons'] as $item) {
            if ($item['id'] === $lessonId) {
                return $item['unlocked'];
            }
        }
    }
    return false;
}

function is_completed(int $userId, int $lessonId): bool
{
    // STUB
    return isset(stub_completed_lessons($userId)[$lessonId]);
}

function complete_lesson(int $userId, int $lessonId): bool
{
    // STUB: answers like the real function would, but nothing is saved,
    // so the same lesson can be "newly completed" again after a reload.
    return !is_completed($userId, $lessonId);
}

function user_xp(int $userId): int
{
    // STUB: the sum of xp_reward over completed lessons, like the real SUM().
    $xp = 0;
    foreach (array_keys(stub_completed_lessons($userId)) as $lessonId) {
        $xp += lesson_by_id($lessonId)['xp_reward'];
    }
    return $xp;
}

// Not a stub: this is the final logic. It counts back day by day from today
// (or from yesterday, if nothing is done yet today) over activity_by_day().
function streak_days(int $userId): int
{
    $activeDays = activity_by_day($userId);
    $day = strtotime('today');
    if (!isset($activeDays[date('Y-m-d', $day)])) {
        $day = strtotime('-1 day', $day); // the streak is still alive until midnight
    }
    $streak = 0;
    while (isset($activeDays[date('Y-m-d', $day)])) {
        $streak++;
        $day = strtotime('-1 day', $day);
    }
    return $streak;
}

function continue_lesson(int $userId): ?array
{
    // STUB: the first unlocked, not completed lesson, going through the courses in order.
    foreach (courses_list($userId) as $course) {
        foreach (course_outline($course['id'], $userId) as $chapter) {
            foreach ($chapter['lessons'] as $lesson) {
                if ($lesson['unlocked'] && !$lesson['completed']) {
                    return ['id' => $lesson['id'], 'title' => $lesson['title'], 'course_title' => $course['title']];
                }
            }
        }
    }
    return null;
}

function recent_activity(int $userId, int $limit = 10): array
{
    // STUB
    $done = stub_completed_lessons($userId);
    arsort($done); // newest first
    $rows = [];
    foreach ($done as $lessonId => $completedAt) {
        $lesson = lesson_by_id($lessonId);
        $rows[] = [
            'lesson_id'    => $lessonId,
            'lesson_title' => $lesson['title'],
            'course_title' => $lesson['course_title'],
            'xp_reward'    => $lesson['xp_reward'],
            'completed_at' => $completedAt,
        ];
    }
    return array_slice($rows, 0, $limit);
}

function activity_by_day(int $userId, int $days = 84): array
{
    // STUB: counts the sample completions per day, for the last $days days.
    $firstDay = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
    $result = [];
    foreach (stub_completed_lessons($userId) as $completedAt) {
        $day = substr($completedAt, 0, 10);
        if ($day >= $firstDay) {
            $result[$day] = ($result[$day] ?? 0) + 1;
        }
    }
    ksort($result);
    return $result;
}

function leaderboard(string $range, int $limit = 20): array
{
    // STUB: fixed rows for the other users; the demo user's row is worked out
    // from the sample completions, so it matches the XP badge and dashboard.
    $range = $range === 'week' ? 'week' : 'all';
    $others = $range === 'week'
        ? [
            ['user_id' => 3, 'username' => 'sara_codes', 'xp' => 120, 'lessons' => 8],
            ['user_id' => 5, 'username' => 'khalid99', 'xp' => 20, 'lessons' => 2],
        ]
        : [
            ['user_id' => 3, 'username' => 'sara_codes', 'xp' => 310, 'lessons' => 24],
            ['user_id' => 4, 'username' => 'noor_js', 'xp' => 245, 'lessons' => 19],
            ['user_id' => 5, 'username' => 'khalid99', 'xp' => 90, 'lessons' => 8],
            ['user_id' => 6, 'username' => 'lina_dev', 'xp' => 40, 'lessons' => 4],
        ];

    // The week starts on Monday at 00:00.
    $since = $range === 'week' ? date('Y-m-d H:i:s', strtotime('monday this week')) : '';
    $demo = ['user_id' => 1, 'username' => 'demo', 'xp' => 0, 'lessons' => 0];
    foreach (stub_completed_lessons(1) as $lessonId => $completedAt) {
        if ($completedAt >= $since) {
            $demo['xp'] += lesson_by_id($lessonId)['xp_reward'];
            $demo['lessons']++;
        }
    }

    $rows = $others;
    if ($demo['xp'] > 0) {
        $rows[] = $demo; // users with no XP in the range are left out
    }
    usort($rows, fn ($a, $b) => $b['xp'] <=> $a['xp']);
    foreach ($rows as $index => $row) {
        $rows[$index] = ['rank' => $index + 1] + $row;
    }
    return array_slice($rows, 0, $limit);
}

function user_rank(int $userId, string $range): ?int
{
    // STUB: the user's place in leaderboard(), or null with no XP in that range.
    foreach (leaderboard($range, PHP_INT_MAX) as $row) {
        if ($row['user_id'] === $userId) {
            return $row['rank'];
        }
    }
    return null;
}
