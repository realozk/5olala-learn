<?php
// Courses, chapters and lessons (CONTRACT section 6, queries/courses.php).
// Every function below is a STUB: it returns fixed sample data in the final
// shape, so pages can be built now. Step 5 replaces each body with SQL.

function courses_list(?int $userId): array
{
    // STUB
    $done = $userId === null ? 0 : 1; // completed_count is 0 for guests
    return [
        ['id' => 1, 'title' => 'JavaScript Basics', 'summary' => 'Values, variables, functions and your first programs.', 'level' => 'beginner', 'topic' => 'basics', 'lesson_count' => 12, 'completed_count' => $done * 3],
        ['id' => 2, 'title' => 'Functions in Depth', 'summary' => 'Parameters, return values and arrow functions.', 'level' => 'beginner', 'topic' => 'functions', 'lesson_count' => 3, 'completed_count' => $done],
        ['id' => 3, 'title' => 'Working with Arrays', 'summary' => 'Store lists of values and loop over them.', 'level' => 'beginner', 'topic' => 'arrays', 'lesson_count' => 3, 'completed_count' => 0],
        ['id' => 4, 'title' => 'The DOM', 'summary' => 'Read and change a web page with JavaScript.', 'level' => 'intermediate', 'topic' => 'dom', 'lesson_count' => 2, 'completed_count' => 0],
        ['id' => 5, 'title' => 'Async JavaScript', 'summary' => 'Timers, promises and async functions.', 'level' => 'intermediate', 'topic' => 'async', 'lesson_count' => 2, 'completed_count' => 0],
    ];
}

function course_by_id(int $id): ?array
{
    // STUB: ids 1–5 exist, anything else returns null (so pages can show 404).
    foreach (courses_list(null) as $course) {
        if ($course['id'] === $id) {
            return [
                'id'      => $course['id'],
                'title'   => $course['title'],
                'summary' => $course['summary'],
                'level'   => $course['level'],
                'topic'   => $course['topic'],
            ];
        }
    }
    return null;
}

function course_outline(int $courseId, ?int $userId): array
{
    // STUB: the same outline for every course.
    $loggedIn = $userId !== null;
    return [
        [
            'id' => 1,
            'title' => 'Getting started',
            'lessons' => [
                ['id' => 1, 'title' => 'Add two numbers', 'type' => 'code', 'xp_reward' => 10, 'completed' => $loggedIn, 'unlocked' => true],
                ['id' => 2, 'title' => 'What is a variable?', 'type' => 'reading', 'xp_reward' => 10, 'completed' => false, 'unlocked' => $loggedIn],
                ['id' => 3, 'title' => 'Check your types', 'type' => 'quiz', 'xp_reward' => 10, 'completed' => false, 'unlocked' => false],
            ],
        ],
        [
            'id' => 2,
            'title' => 'Functions',
            'lessons' => [
                ['id' => 4, 'title' => 'Multiply two numbers', 'type' => 'code', 'xp_reward' => 15, 'completed' => false, 'unlocked' => false],
            ],
        ],
    ];
}

function lesson_by_id(int $id): ?array
{
    // STUB: lesson 1 is a code lesson, 2 reading, 3 quiz; others are null.
    $common = [
        'course_id' => 1,
        'course_title' => 'JavaScript Basics',
        'chapter_title' => 'Getting started',
        'lesson_count' => 4,
        'xp_reward' => 10,
    ];
    $lessons = [
        1 => [
            'type' => 'code',
            'title' => 'Add two numbers',
            'intro' => 'Functions let you reuse a calculation with different inputs.',
            'hint' => 'Use the + operator to combine the two parameters.',
            'data' => [
                'function' => 'add',
                'params' => ['a', 'b'],
                'starter' => "function add(a, b) {\n  // Return the sum of a and b\n  return 0;\n}",
                'tests' => [['args' => [2, 3], 'expect' => 5], ['args' => [10, -4], 'expect' => 6]],
            ],
        ],
        2 => [
            'type' => 'reading',
            'title' => 'What is a variable?',
            'intro' => 'A variable is a name for a value.',
            'hint' => null,
            'data' => [
                'body' => ['Use const for values that never change.', 'Use let for values that do.'],
                'example' => 'const name = "Sara";',
            ],
        ],
        3 => [
            'type' => 'quiz',
            'title' => 'Check your types',
            'intro' => 'One question about typeof.',
            'hint' => 'Arrays are a kind of object.',
            'data' => [
                'question' => 'What does typeof [] return?',
                'options' => ['"array"', '"object"', '"list"'],
                'answer' => 1,
                'explain' => 'Arrays are objects in JavaScript.',
            ],
        ],
    ];
    if (!isset($lessons[$id])) {
        return null;
    }
    return ['id' => $id, 'position_in_course' => $id] + $common + $lessons[$id];
}

function next_lesson_id(int $lessonId): ?int
{
    // STUB: lessons 1 → 2 → 3, then the end of the course.
    return $lessonId < 3 ? $lessonId + 1 : null;
}
