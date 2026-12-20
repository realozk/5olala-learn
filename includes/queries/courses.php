<?php
// Courses, chapters and lessons (CONTRACT section 6, queries/courses.php).
// Every query is a prepared statement. Order always comes from the position
// columns: courses.position, then chapters.position, then lessons.position.

// Every course with its lesson count and, for a logged-in user, how many of
// its lessons they finished. For guests ($userId null) the completions join
// matches nothing, so completed_count is 0.
function courses_list(?int $userId): array
{
    $statement = db()->prepare(
        'SELECT c.id, c.title, c.summary, c.level, c.topic,
                COUNT(l.id) AS lesson_count,
                COUNT(cp.lesson_id) AS completed_count
         FROM courses c
         LEFT JOIN chapters ch ON ch.course_id = c.id
         LEFT JOIN lessons l ON l.chapter_id = ch.id
         LEFT JOIN completions cp ON cp.lesson_id = l.id AND cp.user_id = ?
         GROUP BY c.id, c.title, c.summary, c.level, c.topic, c.position
         ORDER BY c.position'
    );
    $statement->execute([$userId]);
    return $statement->fetchAll();
}

function course_by_id(int $id): ?array
{
    $statement = db()->prepare(
        'SELECT id, title, summary, level, topic FROM courses WHERE id = ?'
    );
    $statement->execute([$id]);
    return $statement->fetch() ?: null;
}

// The ids of a course's lessons in course order. Used to find a lesson's
// place in its course and the lesson after it.
function course_lesson_ids(int $courseId): array
{
    $statement = db()->prepare(
        'SELECT l.id
         FROM lessons l
         JOIN chapters ch ON ch.id = l.chapter_id
         WHERE ch.course_id = ?
         ORDER BY ch.position, l.position'
    );
    $statement->execute([$courseId]);
    return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
}

// Chapters with their lessons. A lesson is unlocked when it is the first of
// the course or the lesson before it is completed (CONTRACT section 5).
function course_outline(int $courseId, ?int $userId): array
{
    $statement = db()->prepare(
        'SELECT ch.id AS chapter_id, ch.title AS chapter_title,
                l.id, l.title, l.type, l.xp_reward,
                (cp.lesson_id IS NOT NULL) AS completed
         FROM chapters ch
         JOIN lessons l ON l.chapter_id = ch.id
         LEFT JOIN completions cp ON cp.lesson_id = l.id AND cp.user_id = ?
         WHERE ch.course_id = ?
         ORDER BY ch.position, l.position'
    );
    $statement->execute([$userId, $courseId]);

    $outline = [];
    $previousDone = true; // the first lesson is always unlocked
    foreach ($statement->fetchAll() as $row) {
        $chapterId = (int) $row['chapter_id'];
        if (!isset($outline[$chapterId])) {
            $outline[$chapterId] = ['id' => $chapterId, 'title' => $row['chapter_title'], 'lessons' => []];
        }
        $completed = (bool) $row['completed'];
        $outline[$chapterId]['lessons'][] = [
            'id'        => (int) $row['id'],
            'title'     => $row['title'],
            'type'      => $row['type'],
            'xp_reward' => (int) $row['xp_reward'],
            'completed' => $completed,
            'unlocked'  => $previousDone,
        ];
        $previousDone = $completed;
    }
    return array_values($outline); // a plain list, like the stub returned
}

function lesson_by_id(int $id): ?array
{
    $statement = db()->prepare(
        'SELECT l.id, c.id AS course_id, c.title AS course_title, ch.title AS chapter_title,
                l.type, l.title, l.intro, l.hint, l.xp_reward, l.data
         FROM lessons l
         JOIN chapters ch ON ch.id = l.chapter_id
         JOIN courses c ON c.id = ch.course_id
         WHERE l.id = ?'
    );
    $statement->execute([$id]);
    $lesson = $statement->fetch();
    if (!$lesson) {
        return null;
    }

    $ids = course_lesson_ids((int) $lesson['course_id']);
    $lesson['position_in_course'] = array_search((int) $lesson['id'], $ids, true) + 1;
    $lesson['lesson_count'] = count($ids);
    // The JSON column arrives as text; a broken row is a bug, so let it throw.
    $lesson['data'] = json_decode($lesson['data'], true, 512, JSON_THROW_ON_ERROR);
    return $lesson;
}

// The id of the course a lesson belongs to, or null if the lesson does not exist.
function lesson_course_id(int $lessonId): ?int
{
    $statement = db()->prepare(
        'SELECT ch.course_id FROM lessons l JOIN chapters ch ON ch.id = l.chapter_id WHERE l.id = ?'
    );
    $statement->execute([$lessonId]);
    $courseId = $statement->fetchColumn();
    return $courseId === false ? null : (int) $courseId;
}

// The following lesson in the same course, or null at the end of the course.
function next_lesson_id(int $lessonId): ?int
{
    $courseId = lesson_course_id($lessonId);
    if ($courseId === null) {
        return null;
    }
    $ids = course_lesson_ids($courseId);
    $index = array_search($lessonId, $ids, true);
    return $ids[$index + 1] ?? null;
}
