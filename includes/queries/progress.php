<?php
// Progress, XP, streaks and the leaderboard (CONTRACT section 6, queries/progress.php).
// Every query is a prepared statement. Times are Asia/Riyadh in PHP and
// +03:00 in the database session (bootstrap.php), so dates agree.

// Unlocked when it is the first lesson of its course or the lesson before it
// is completed (CONTRACT section 5).
function is_unlocked(int $userId, int $lessonId): bool
{
    $courseId = lesson_course_id($lessonId);
    if ($courseId === null) {
        return false;
    }
    $ids = course_lesson_ids($courseId);
    $index = array_search($lessonId, $ids, true);
    return $index === 0 || is_completed($userId, $ids[$index - 1]);
}

function is_completed(int $userId, int $lessonId): bool
{
    $statement = db()->prepare('SELECT 1 FROM completions WHERE user_id = ? AND lesson_id = ?');
    $statement->execute([$userId, $lessonId]);
    return $statement->fetchColumn() !== false;
}

// true if newly completed, false if it already was. The primary key
// (user_id, lesson_id) refuses a second row, so XP is never earned twice,
// even when two requests arrive at the same moment.
function complete_lesson(int $userId, int $lessonId): bool
{
    $statement = db()->prepare('INSERT INTO completions (user_id, lesson_id) VALUES (?, ?)');
    try {
        $statement->execute([$userId, $lessonId]);
    } catch (PDOException $exception) {
        if (($exception->errorInfo[1] ?? null) === 1062) { // duplicate key: already completed
            return false;
        }
        throw $exception;
    }
    return true;
}

function user_xp(int $userId): int
{
    $statement = db()->prepare(
        'SELECT COALESCE(SUM(l.xp_reward), 0)
         FROM completions cp JOIN lessons l ON l.id = cp.lesson_id
         WHERE cp.user_id = ?'
    );
    $statement->execute([$userId]);
    return (int) $statement->fetchColumn(); // SUM() arrives as a string
}

// It counts back day by day from today (or from yesterday, if nothing is
// done yet today) over activity_by_day().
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

// The first unlocked, not completed lesson, going through the courses in order.
function continue_lesson(int $userId): ?array
{
    foreach (courses_list($userId) as $course) {
        if ($course['completed_count'] >= $course['lesson_count']) {
            continue; // finished course: no need to load its outline
        }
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
    $statement = db()->prepare(
        'SELECT cp.lesson_id, l.title AS lesson_title, c.title AS course_title,
                l.xp_reward, cp.completed_at
         FROM completions cp
         JOIN lessons l ON l.id = cp.lesson_id
         JOIN chapters ch ON ch.id = l.chapter_id
         JOIN courses c ON c.id = ch.course_id
         WHERE cp.user_id = ?
         ORDER BY cp.completed_at DESC, cp.lesson_id DESC
         LIMIT ?'
    );
    $statement->bindValue(1, $userId, PDO::PARAM_INT);
    $statement->bindValue(2, $limit, PDO::PARAM_INT); // LIMIT needs a real integer
    $statement->execute();
    return $statement->fetchAll();
}

// Completions per day for the last $days days (today included), only days
// with activity: ['2026-12-19' => 3, ...], oldest first.
function activity_by_day(int $userId, int $days = 84): array
{
    $firstDay = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
    $statement = db()->prepare(
        'SELECT DATE(completed_at) AS day, COUNT(*) AS total
         FROM completions
         WHERE user_id = ? AND completed_at >= ?
         GROUP BY DATE(completed_at)
         ORDER BY day'
    );
    $statement->execute([$userId, $firstDay]);
    return array_map('intval', $statement->fetchAll(PDO::FETCH_KEY_PAIR));
}

// Users ranked by XP in the range: 'week' counts completions since Monday
// 00:00, anything else counts all time. Users with no XP in the range are
// left out. Ties: more XP first, then username A–Z; every row gets its own rank.
function leaderboard(string $range, int $limit = 20): array
{
    $since = $range === 'week'
        ? date('Y-m-d H:i:s', strtotime('monday this week'))
        : '1970-01-01 00:00:00';
    $statement = db()->prepare(
        'SELECT u.id AS user_id, u.username,
                SUM(l.xp_reward) AS xp, COUNT(*) AS lessons
         FROM completions cp
         JOIN users u ON u.id = cp.user_id
         JOIN lessons l ON l.id = cp.lesson_id
         WHERE cp.completed_at >= ?
         GROUP BY u.id, u.username
         ORDER BY xp DESC, u.username
         LIMIT ?'
    );
    $statement->bindValue(1, $since);
    $statement->bindValue(2, $limit, PDO::PARAM_INT);
    $statement->execute();

    $rows = [];
    foreach ($statement->fetchAll() as $index => $row) {
        $rows[] = [
            'rank'     => $index + 1,
            'user_id'  => (int) $row['user_id'],
            'username' => $row['username'],
            'xp'       => (int) $row['xp'],
            'lessons'  => (int) $row['lessons'],
        ];
    }
    return $rows;
}

// The user's place in leaderboard(), or null with no XP in that range.
function user_rank(int $userId, string $range): ?int
{
    foreach (leaderboard($range, PHP_INT_MAX) as $row) {
        if ($row['user_id'] === $userId) {
            return $row['rank'];
        }
    }
    return null;
}
