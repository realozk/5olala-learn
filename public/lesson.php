<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = require_login();

$lessonId = query_int('id');
$lesson = $lessonId !== null ? lesson_by_id($lessonId) : null;
if ($lesson === null) {
    render_error(404, 'Lesson not found. Choose a course from the catalog to start learning.');
}

if (!is_unlocked($user['id'], $lesson['id'])) {
    $firstOpen = continue_lesson($user['id']);
    $message = $firstOpen !== null
        ? 'This lesson is locked. Finish "' . $firstOpen['title'] . '" first.'
        : 'This lesson is locked. Finish the previous lesson first.';
    render_error(403, $message);
}

$outline = course_outline($lesson['course_id'], $user['id']);
$completed = is_completed($user['id'], $lesson['id']);
$nextId = next_lesson_id($lesson['id']);
$lessonData = $lesson['data'];

// Only send the fields the browser needs; quiz answers never leave the server.
$pageData = [
    'id'             => $lesson['id'],
    'course_id'      => $lesson['course_id'],
    'type'           => $lesson['type'],
    'completed'      => $completed,
    'next_lesson_id' => $nextId,
    'csrf'           => csrf_token(),
];
if ($lesson['type'] === 'code') {
    $pageData['function'] = $lessonData['function'];
    $pageData['params']   = $lessonData['params'];
    $pageData['tests']    = $lessonData['tests'];
}

$page = [
    'id'    => 'lesson',
    'title' => $lesson['title'],
    'css'   => ['pages/lesson.css'],
    'js'    => ['pages/lesson.js'],
    'data'  => $pageData,
];

$formatValue = static function (mixed $value): string {
    return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
};

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>

    <div class="lesson-bar">
        <p class="course">
            <a href="course.php?id=<?= e($lesson['course_id']) ?>"><?= e($lesson['course_title']) ?></a>
            <span aria-hidden="true">/</span>
            <?= e($lesson['chapter_title']) ?>
        </p>
        <details class="lessons">
            <summary><?= icon('list') ?>Lessons<?= icon('down') ?></summary>
            <nav aria-label="<?= e($lesson['course_title']) ?> lessons">
                <?php foreach ($outline as $chapter): ?>
                    <p class="chapter-heading"><?= e($chapter['title']) ?></p>
                    <ul>
                        <?php foreach ($chapter['lessons'] as $item): ?>
                            <li>
                                <?php if ($item['unlocked']): ?>
                                    <a href="lesson.php?id=<?= e($item['id']) ?>"<?= $item['id'] === $lesson['id'] ? ' aria-current="page"' : '' ?>>
                                        <span><?= e($item['title']) ?></span>
                                        <?php if ($item['completed']): ?>
                                            <span class="lesson-state lesson-done"><?= icon('check') ?>Done</span>
                                        <?php elseif ($item['id'] === $lesson['id']): ?>
                                            <span class="lesson-state">Current</span>
                                        <?php endif; ?>
                                    </a>
                                <?php else: ?>
                                    <span class="lesson-locked" data-id="<?= e($item['id']) ?>">
                                        <span><?= e($item['title']) ?></span>
                                        <span class="lock"><?= icon('lock') ?>Locked</span>
                                    </span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </nav>
        </details>
    </div>

    <?php if ($lesson['type'] === 'code'): ?>
        <noscript>Enable JavaScript to run the code exercises.</noscript>
    <?php else: ?>
        <noscript>Enable JavaScript to submit your answer and save progress.</noscript>
    <?php endif; ?>

    <div class="lesson-layout">
        <article>
            <div class="meta">
                Lesson <?= e(sprintf('%02d', $lesson['position_in_course'])) ?> / <?= e(sprintf('%02d', $lesson['lesson_count'])) ?>
                <span id="reward"><?= $completed ? 'Completed' : icon('bolt') . '+' . e($lesson['xp_reward']) . ' XP' ?></span>
            </div>
            <h1><?= e($lesson['title']) ?></h1>
            <p><?= e($lesson['intro']) ?></p>

            <?php if ($lesson['type'] === 'code'): ?>
                <?php
                $name = $lessonData['function'];
                $params = implode(', ', $lessonData['params']);
                require __DIR__ . '/../includes/diagram.php';
                ?>
                <h2><?= icon('target') ?>Your task</h2>
                <p>Complete <code><?= e($name) ?>(<?= e($params) ?>)</code> so every test case passes, then select <strong>Run code</strong> to check your answer.</p>
            <?php endif; ?>

            <?php if (($lesson['hint'] ?? '') !== ''): ?>
                <details class="hint">
                    <summary><?= icon('hint') ?>Hint<?= icon('down') ?></summary>
                    <p><?= e($lesson['hint']) ?></p>
                </details>
            <?php endif; ?>
        </article>

        <section class="workspace" aria-label="Lesson workspace">
            <?php if ($lesson['type'] === 'code'): ?>
                <?php
                $starter = $lessonData['starter'];
                $lineCount = substr_count($starter, "\n") + 1;
                $lineNumbers = implode("\n", range(1, $lineCount));
                ?>
                <div class="editor">
                    <div class="toolbar">
                        <label for="code"><span class="js-badge">JS</span>solution.js</label>
                        <button type="button" id="reset" title="Restore starter code"><?= icon('reset') ?><span>Reset</span></button>
                        <button type="button" id="expand" aria-label="Expand workspace" aria-pressed="false" title="Expand workspace"><?= icon('expand') ?></button>
                    </div>
                    <div class="source">
                        <pre id="lines" aria-hidden="true"><?= e($lineNumbers) ?></pre>
                        <pre id="highlight" aria-hidden="true"></pre>
                        <textarea id="code" rows="8" maxlength="8000" spellcheck="false" autocapitalize="off" autocomplete="off"
                            aria-describedby="shortcut" aria-label="JavaScript code in solution.js"><?= e($starter) ?></textarea>
                    </div>
                    <div class="actions">
                        <small id="shortcut">Ctrl / ⌘ + Enter to run · Tab to exit</small>
                        <button type="button" id="run" disabled><?= icon('play') ?>Run code</button>
                    </div>
                </div>

                <div class="output">
                    <div class="views">
                        <button type="button" id="tests-view" aria-pressed="true" aria-controls="tests"><?= icon('tests') ?>Test cases <span id="count"><?= e(count($lessonData['tests'])) ?></span></button>
                        <button type="button" id="console-view" aria-pressed="false" aria-controls="console"><?= icon('console') ?>Console</button>
                    </div>
                    <p id="status" role="status"></p>
                    <table id="tests" aria-label="Function tests">
                        <thead class="sr-only">
                            <tr><th scope="col">Function call</th><th scope="col">Actual</th><th scope="col">Expected</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lessonData['tests'] as $test): ?>
                                <?php $argText = implode(', ', array_map($formatValue, $test['args'])); ?>
                                <tr>
                                    <th scope="row"><code><?= e($name) ?>(<?= e($argText) ?>)</code></th>
                                    <td class="actual"></td>
                                    <td>Expected <code><?= e($formatValue($test['expect'])) ?></code></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <pre id="console" hidden></pre>
                </div>
            <?php elseif ($lesson['type'] === 'quiz'): ?>
                <form id="quiz-form" class="quiz-card" method="post" action="api/complete.php" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="lesson_id" value="<?= e($lesson['id']) ?>">
                    <fieldset class="quiz-fieldset">
                        <legend><?= e($lessonData['question']) ?></legend>
                        <div class="quiz-options">
                            <?php foreach ($lessonData['options'] as $index => $option): ?>
                                <label class="quiz-option" for="option-<?= e($index) ?>">
                                    <input type="radio" id="option-<?= e($index) ?>" name="answer" value="<?= e($index) ?>">
                                    <span><?= e($option) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                    <p id="quiz-error" class="field-error" role="alert" tabindex="-1"></p>
                    <p id="status" class="quiz-explain" role="status"><?= $completed ? e($lessonData['explain'] ?? '') : '' ?></p>
                    <div class="form-actions">
                        <button type="submit" id="quiz-submit" class="btn btn-primary">Check answer</button>
                    </div>
                </form>
            <?php elseif ($lesson['type'] === 'reading'): ?>
                <div class="reading-card">
                    <?php foreach ($lessonData['body'] ?? [] as $paragraph): ?>
                        <p><?= e($paragraph) ?></p>
                    <?php endforeach; ?>

                    <?php if (($lessonData['example'] ?? '') !== ''): ?>
                        <div class="code-example">
                            <div class="toolbar">
                                <span class="example-label"><span class="js-badge">JS</span>Example</span>
                            </div>
                            <pre><code><?= e($lessonData['example']) ?></code></pre>
                        </div>
                    <?php endif; ?>

                    <p id="status" role="status"></p>
                    <form id="reading-form" method="post" action="api/complete.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="lesson_id" value="<?= e($lesson['id']) ?>">
                        <div class="form-actions">
                            <button type="submit" id="mark-read" class="btn btn-primary"<?= $completed ? ' disabled' : '' ?>><?= $completed ? 'Marked as read' : 'Mark as read' ?></button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <div class="continue">
                <?php if ($completed && $nextId !== null): ?>
                    <a id="next" href="lesson.php?id=<?= e($nextId) ?>"><?= icon('arrow') ?><span>Next lesson</span></a>
                <?php elseif ($completed): ?>
                    <a id="next" href="course.php?id=<?= e($lesson['course_id']) ?>"><?= icon('arrow') ?><span>Back to course</span></a>
                <?php else: ?>
                    <a id="next" role="link" aria-disabled="true"><?= icon('lock') ?><span>Next lesson</span></a>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
