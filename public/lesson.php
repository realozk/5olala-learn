<?php
$lessons = require __DIR__ . '/../includes/lessons.php';
$id = filter_var($_GET['id'] ?? 1, FILTER_VALIDATE_INT);
if (!isset($lessons[$id])) {
    http_response_code(404);
    exit('Lesson not found. <a href="lesson.php?id=1">Open the first lesson</a>.');
}
$lesson = $lessons[$id];
$name = $lesson['name'];
[$a, $b, $result] = $lesson['tests'][0];
$starter = "function $name(a, b) {\n  // " . ucfirst($lesson['task']) . "\n  return 0;\n}\n\nconsole.log($name($a, $b));";

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
require __DIR__ . '/../includes/progress.php';

function icon(string $name): string
{
    return '<svg class="icon" aria-hidden="true"><use href="assets/icons.svg#' . e($name) . '"></use></svg>';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($lesson['title']) ?> | 5olala Learn</title>
    <link rel="icon" href="assets/mark.svg">
    <link rel="stylesheet" href="css/lesson.css">
    <script src="js/highlight.js" defer></script>
    <script src="js/editor.js" defer></script>
    <script src="js/progress.js" defer></script>
</head>
<body>
    <a class="skip" href="#code">Skip to editor</a>
    <header class="site-header">
        <div class="container bar">
            <span class="brand"><?= icon('mark') ?>5olala<span>Learn</span></span>
            <span class="course">JavaScript Basics <span>/</span> Functions</span>
            <span id="xp" title="Points in this session"><?= icon('bolt') ?><span><?= $completed * $reward ?> XP</span></span>
            <details class="lessons">
                <summary><?= icon('list') ?>Lessons<?= icon('down') ?></summary>
                <nav aria-label="JavaScript Basics lessons">
                    <?php foreach ($lessons as $number => $item): ?>
                        <?php if ($number <= $completed + 1): ?>
                            <a href="lesson.php?id=<?= $number ?>" <?= $number === $id ? 'aria-current="page"' : '' ?>>
                                <?= $number ?>. <?= e($item['title']) ?>
                            </a>
                        <?php else: ?>
                            <span data-id="<?= $number ?>" title="Complete the previous lesson first">
                                <?= $number ?>. <?= e($item['title']) ?><?= icon('lock') ?>
                            </span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            </details>
        </div>
    </header>
    <noscript>Enable JavaScript to run the exercises.</noscript>
    <main class="container">
        <article>
            <div class="meta">
                Lesson <?= sprintf('%02d', $id) ?> / <?= sprintf('%02d', count($lessons)) ?>
                <span id="reward"><?= icon('bolt') ?>+<?= $reward ?> XP</span>
            </div>
            <h1><?= e($lesson['title']) ?></h1>
            <p><?= e($lesson['intro']) ?></p>
            <?php require __DIR__ . '/../includes/diagram.php'; ?>
            <h2><?= icon('target') ?>Your task</h2>
            <p>Complete <code><?= e($name) ?>(a, b)</code> to <?= e($lesson['task']) ?>.
                Replace <code>0</code> on line 3, then select <strong>Run code</strong> to check your answer.</p>
            <details class="hint">
                <summary><?= icon('hint') ?>Hint<?= icon('down') ?></summary>
                <p><?= e($lesson['hint']) ?></p>
            </details>
        </article>

        <section class="workspace" aria-label="Code workspace">
            <div class="editor">
                <div class="toolbar">
                    <label for="code"><span class="js-badge">JS</span>solution.js</label>
                    <button type="button" id="reset" title="Restore starter code"><?= icon('reset') ?><span>Reset</span></button>
                    <button type="button" id="expand" aria-label="Expand workspace" aria-pressed="false" title="Expand workspace"><?= icon('expand') ?></button>
                </div>
                <div class="source">
                    <pre id="lines" aria-hidden="true">1&#10;2&#10;3&#10;4&#10;5&#10;6</pre>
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
                    <button id="tests-view" aria-pressed="true" aria-controls="tests"><?= icon('tests') ?>Test cases <span id="count"><?= count($lesson['tests']) ?></span></button>
                    <button id="console-view" aria-pressed="false" aria-controls="console"><?= icon('console') ?>Console</button>
                </div>
                <p id="status" role="status"></p>
                <table id="tests" aria-label="Function tests">
                    <thead class="sr-only"><tr><th>Function call</th><th>Actual</th><th>Expected</th></tr></thead>
                    <tbody>
                        <?php foreach ($lesson['tests'] as [$x, $y, $expected]): ?>
                            <tr>
                                <th scope="row"><code><?= e($name) ?>(<?= $x ?>, <?= $y ?>)</code></th>
                                <td class="actual"></td>
                                <td>Expected <code><?= $expected ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <pre id="console" hidden></pre>
            </div>
            <div class="continue">
                <a id="next" role="link" aria-disabled="true"><?= icon('lock') ?><span>Next lesson</span></a>
            </div>
        </section>
    </main>
    <script type="application/json" id="exercise"><?= json_encode([
        'id' => $id,
        'total' => count($lessons),
        'completed' => $completed,
        'xp' => $completed * $reward,
        'csrf' => $_SESSION['csrf'],
        'name' => $name,
        'tests' => $lesson['tests'],
    ], JSON_HEX_TAG) ?></script>
</body>
</html>
