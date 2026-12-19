<?php
// Courses, chapters and lessons (CONTRACT section 6, queries/courses.php).
// Every function below is a STUB: it returns sample data in the final shape,
// so pages can be built now. Step 5 replaces each body with SQL.
//
// All stubs read the same sample data (stub_courses() below and
// stub_completed_lessons() in progress.php), so lesson counts, outlines,
// progress and XP agree on every page.

// STUB data: five courses → chapters → lessons, in order.
// Lesson ids are numbered through all courses, like AUTO_INCREMENT ids would be.
function stub_courses(): array
{
    return [
        [
            'id' => 1, 'title' => 'JavaScript Basics', 'summary' => 'Values, variables, decisions and loops: your first programs.', 'level' => 'beginner', 'topic' => 'basics',
            'chapters' => [
                ['id' => 1, 'title' => 'Values and variables', 'lessons' => [
                    ['id' => 1, 'title' => 'Add two numbers', 'type' => 'code', 'xp_reward' => 20],
                    ['id' => 2, 'title' => 'What is a variable?', 'type' => 'reading', 'xp_reward' => 10],
                    ['id' => 3, 'title' => 'Check your types', 'type' => 'quiz', 'xp_reward' => 10],
                    ['id' => 4, 'title' => 'Multiply two numbers', 'type' => 'code', 'xp_reward' => 20],
                ]],
                ['id' => 2, 'title' => 'Making decisions', 'lessons' => [
                    ['id' => 5, 'title' => 'If and else', 'type' => 'reading', 'xp_reward' => 10],
                    ['id' => 6, 'title' => 'True or false?', 'type' => 'quiz', 'xp_reward' => 10],
                    ['id' => 7, 'title' => 'Find the larger number', 'type' => 'code', 'xp_reward' => 20],
                    ['id' => 8, 'title' => 'Find the average', 'type' => 'code', 'xp_reward' => 20],
                ]],
                ['id' => 3, 'title' => 'Loops', 'lessons' => [
                    ['id' => 9, 'title' => 'Repeating with for', 'type' => 'reading', 'xp_reward' => 10],
                    ['id' => 10, 'title' => 'How many times?', 'type' => 'quiz', 'xp_reward' => 10],
                    ['id' => 11, 'title' => 'Add up to n', 'type' => 'code', 'xp_reward' => 20],
                    ['id' => 12, 'title' => 'Count the vowels', 'type' => 'code', 'xp_reward' => 20],
                ]],
            ],
        ],
        [
            'id' => 2, 'title' => 'Functions in Depth', 'summary' => 'Parameters, return values and arrow functions.', 'level' => 'beginner', 'topic' => 'functions',
            'chapters' => [
                ['id' => 4, 'title' => 'Functions as values', 'lessons' => [
                    ['id' => 13, 'title' => 'Arrow functions', 'type' => 'reading', 'xp_reward' => 10],
                    ['id' => 14, 'title' => 'Spot the arrow function', 'type' => 'quiz', 'xp_reward' => 10],
                    ['id' => 15, 'title' => 'Double a number', 'type' => 'code', 'xp_reward' => 20],
                ]],
            ],
        ],
        [
            'id' => 3, 'title' => 'Working with Arrays', 'summary' => 'Store lists of values and loop over them.', 'level' => 'beginner', 'topic' => 'arrays',
            'chapters' => [
                ['id' => 5, 'title' => 'Lists of values', 'lessons' => [
                    ['id' => 16, 'title' => 'Making an array', 'type' => 'reading', 'xp_reward' => 10],
                    ['id' => 17, 'title' => 'Add up a list', 'type' => 'code', 'xp_reward' => 20],
                    ['id' => 18, 'title' => 'How long is it?', 'type' => 'quiz', 'xp_reward' => 10],
                ]],
            ],
        ],
        [
            'id' => 4, 'title' => 'The DOM', 'summary' => 'Read and change a web page with JavaScript.', 'level' => 'intermediate', 'topic' => 'dom',
            'chapters' => [
                ['id' => 6, 'title' => 'Reading the page', 'lessons' => [
                    ['id' => 19, 'title' => 'What is the DOM?', 'type' => 'reading', 'xp_reward' => 10],
                    ['id' => 20, 'title' => 'Finding elements', 'type' => 'quiz', 'xp_reward' => 10],
                ]],
            ],
        ],
        [
            'id' => 5, 'title' => 'Async JavaScript', 'summary' => 'Timers, promises and async functions.', 'level' => 'intermediate', 'topic' => 'async',
            'chapters' => [
                ['id' => 7, 'title' => 'Waiting for things', 'lessons' => [
                    ['id' => 21, 'title' => 'Timers with setTimeout', 'type' => 'reading', 'xp_reward' => 10],
                    ['id' => 22, 'title' => 'What runs first?', 'type' => 'quiz', 'xp_reward' => 10],
                ]],
            ],
        ],
    ];
}

// STUB helper: every lesson of one course in order, each with its chapter title.
function stub_course_lessons(array $course): array
{
    $lessons = [];
    foreach ($course['chapters'] as $chapter) {
        foreach ($chapter['lessons'] as $lesson) {
            $lessons[] = $lesson + ['chapter_title' => $chapter['title']];
        }
    }
    return $lessons;
}

// STUB helper: the course that contains a lesson, or null.
function stub_course_of_lesson(int $lessonId): ?array
{
    foreach (stub_courses() as $course) {
        if (in_array($lessonId, array_column(stub_course_lessons($course), 'id'), true)) {
            return $course;
        }
    }
    return null;
}

// STUB helper: the `data` column for a lesson. Code lessons have real tests so
// the runner can be tried; reading and quiz lessons get sample text.
function stub_lesson_data(array $lesson): array
{
    $code = [
        1  => ['add', ['a', 'b'], 'Return the sum of a and b', [[[2, 3], 5], [[10, -4], 6], [[0, 0], 0]]],
        4  => ['multiply', ['a', 'b'], 'Return the product of a and b', [[[3, 4], 12], [[-2, 5], -10], [[0, 9], 0]]],
        7  => ['larger', ['a', 'b'], 'Return the larger of a and b', [[[3, 8], 8], [[5, -1], 5], [[4, 4], 4]]],
        8  => ['average', ['a', 'b'], 'Return the average of a and b', [[[4, 8], 6], [[2, 3], 2.5], [[-6, 2], -2]]],
        11 => ['sumTo', ['n'], 'Return 1 + 2 + ... + n', [[[3], 6], [[10], 55], [[1], 1]]],
        12 => ['countVowels', ['text'], 'Return how many vowels text has', [[['hello'], 2], [['sky'], 0], [['AEIOU'], 5]]],
        15 => ['double', ['n'], 'Return n times two', [[[4], 8], [[-3], -6], [[0], 0]]],
        17 => ['sumList', ['numbers'], 'Return the sum of the numbers in the array', [[[[1, 2, 3]], 6], [[[]], 0], [[[5, -5, 10]], 10]]],
    ];

    if ($lesson['type'] === 'code') {
        [$name, $params, $task, $tests] = $code[$lesson['id']];
        $paramList = implode(', ', $params);
        return [
            'function' => $name,
            'params'   => $params,
            'starter'  => "function $name($paramList) {\n  // $task\n  return 0;\n}",
            'tests'    => array_map(fn ($test) => ['args' => $test[0], 'expect' => $test[1]], $tests),
        ];
    }
    if ($lesson['type'] === 'quiz') {
        return [
            'question' => 'Sample question for "' . $lesson['title'] . '": which option is correct?',
            'options'  => ['Option A', 'Option B', 'Option C'],
            'answer'   => 1,
            'explain'  => 'Option B is the sample correct answer.',
        ];
    }
    return [
        'body'    => ['Sample text for the lesson "' . $lesson['title'] . '".', 'The real lesson text comes with the seed data.'],
        'example' => 'const answer = 42;',
    ];
}

function courses_list(?int $userId): array
{
    // STUB
    $done = $userId === null ? [] : stub_completed_lessons($userId);
    $list = [];
    foreach (stub_courses() as $course) {
        $lessonIds = array_column(stub_course_lessons($course), 'id');
        $list[] = [
            'id'              => $course['id'],
            'title'           => $course['title'],
            'summary'         => $course['summary'],
            'level'           => $course['level'],
            'topic'           => $course['topic'],
            'lesson_count'    => count($lessonIds),
            'completed_count' => count(array_intersect($lessonIds, array_keys($done))), // 0 for guests
        ];
    }
    return $list;
}

function course_by_id(int $id): ?array
{
    // STUB: ids 1–5 exist, anything else returns null (so pages can show 404).
    foreach (stub_courses() as $course) {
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
    // STUB: a lesson is unlocked when it is the first of the course or the
    // lesson before it is completed (CONTRACT section 5).
    $done = $userId === null ? [] : stub_completed_lessons($userId);
    foreach (stub_courses() as $course) {
        if ($course['id'] !== $courseId) {
            continue;
        }
        $outline = [];
        $previousDone = true; // the first lesson is always unlocked
        foreach ($course['chapters'] as $chapter) {
            $lessons = [];
            foreach ($chapter['lessons'] as $lesson) {
                $completed = isset($done[$lesson['id']]);
                $lessons[] = $lesson + ['completed' => $completed, 'unlocked' => $previousDone];
                $previousDone = $completed;
            }
            $outline[] = ['id' => $chapter['id'], 'title' => $chapter['title'], 'lessons' => $lessons];
        }
        return $outline;
    }
    return [];
}

function lesson_by_id(int $id): ?array
{
    // STUB: lessons 1–22 exist, anything else returns null.
    $course = stub_course_of_lesson($id);
    if ($course === null) {
        return null;
    }
    $lessons = stub_course_lessons($course);
    foreach ($lessons as $index => $lesson) {
        if ($lesson['id'] === $id) {
            return [
                'id'                 => $lesson['id'],
                'course_id'          => $course['id'],
                'course_title'       => $course['title'],
                'chapter_title'      => $lesson['chapter_title'],
                'position_in_course' => $index + 1,
                'lesson_count'       => count($lessons),
                'type'               => $lesson['type'],
                'title'              => $lesson['title'],
                'intro'              => 'Sample introduction for "' . $lesson['title'] . '".',
                'hint'               => $lesson['type'] === 'reading' ? null : 'Sample hint: read the task again slowly.',
                'xp_reward'          => $lesson['xp_reward'],
                'data'               => stub_lesson_data($lesson),
            ];
        }
    }
    return null;
}

function next_lesson_id(int $lessonId): ?int
{
    // STUB: the following lesson in the same course, or null at the end.
    $course = stub_course_of_lesson($lessonId);
    if ($course === null) {
        return null;
    }
    $ids = array_column(stub_course_lessons($course), 'id');
    $index = array_search($lessonId, $ids, true);
    return $ids[$index + 1] ?? null;
}
