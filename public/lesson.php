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
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($lesson['title']) ?> | 5olala Learn</title>
</head>
<body>
    <header>5olala Learn / JavaScript Basics / Functions</header>
    <main>
        <article>
            <p>Lesson <?= $id ?> of <?= count($lessons) ?></p>
            <h1><?= e($lesson['title']) ?></h1>
            <p><?= e($lesson['intro']) ?></p>
            <p>Example: <code><?= e($name) ?>(<?= $a ?>, <?= $b ?>)</code> returns <?= $result ?>.</p>
            <h2>Your task</h2>
            <p>Complete <code><?= e($name) ?>(a, b)</code> to <?= e($lesson['task']) ?>.</p>
            <details>
                <summary>Show hint</summary>
                <p><?= e($lesson['hint']) ?></p>
            </details>
        </article>

        <section aria-label="Code workspace">
            <label for="code">solution.js</label>
            <textarea id="code" rows="9" cols="48" spellcheck="false"><?= e($starter) ?></textarea>
            <button type="button" id="run" disabled>Run code</button>
            <h2>Tests</h2>
            <table>
                <thead><tr><th>Call</th><th>Expected</th></tr></thead>
                <tbody>
                    <?php foreach ($lesson['tests'] as [$x, $y, $expected]): ?>
                        <tr><td><?= e($name) ?>(<?= $x ?>, <?= $y ?>)</td><td><?= $expected ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
