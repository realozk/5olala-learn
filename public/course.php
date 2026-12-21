<?php
// Course: one course's chapters and lessons, in order. Everyone can open it;
// logged-in members also see their progress and which lessons are unlocked.
require __DIR__ . '/../includes/bootstrap.php';

// 1. Read and check the id. A missing, broken or unknown id is a 404.
$courseId = query_int('id');
$course = $courseId === null ? null : course_by_id($courseId);
if ($course === null) {
    render_error(404, 'We could not find that course. Pick one from the catalog.');
}

// 2. Load the outline. For guests every lesson is "not completed" and only
//    the first one is unlocked (CONTRACT section 5).
$user = current_user();
$outline = course_outline($course['id'], $user['id'] ?? null);

$lessonTotal = 0;
$lessonsDone = 0;
$xpTotal = 0;
$next = null; // the first unlocked lesson not finished yet
foreach ($outline as $chapter) {
    foreach ($chapter['lessons'] as $lesson) {
        $lessonTotal++;
        $xpTotal += $lesson['xp_reward'];
        if ($lesson['completed']) {
            $lessonsDone++;
        } elseif ($next === null && $lesson['unlocked']) {
            $next = $lesson;
        }
    }
}

$typeLabels = ['reading' => 'Reading', 'quiz' => 'Quiz', 'code' => 'Code'];
$loginLink = 'login.php?next=' . rawurlencode('course.php?id=' . $course['id']);

$page = [
    'id'    => 'course',
    'title' => $course['title'],
    'css'   => ['pages/course.css'],
    'js'    => ['pages/course.js'],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <p class="course-back"><a href="catalog.php">All courses</a></p>
    <h1><?= e($course['title']) ?></h1>
    <p class="course-summary"><?= e($course['summary']) ?></p>
    <ul class="course-facts">
        <li class="badge"><?= e(ucfirst($course['level'])) ?></li>
        <li class="badge"><?= e($lessonTotal) ?> lessons</li>
        <li class="badge"><?= icon('bolt') ?><?= e($xpTotal) ?> XP</li>
    </ul>

    <section class="card course-progress" aria-labelledby="progress-title">
        <h2 id="progress-title">Your progress</h2>
        <?php if ($user === null): ?>
            <p>Log in to start the lessons, unlock the next ones and save your XP.</p>
            <p><a class="btn btn-primary" href="<?= e($loginLink) ?>">Log in to start</a></p>
        <?php else: ?>
            <progress class="progress" max="<?= e(max($lessonTotal, 1)) ?>" value="<?= e($lessonsDone) ?>" aria-labelledby="progress-text"><?= e($lessonsDone) ?> of <?= e($lessonTotal) ?></progress>
            <p id="progress-text"><?= e($lessonsDone) ?> of <?= e($lessonTotal) ?> lessons finished</p>
            <?php if ($next !== null): ?>
                <p><a class="btn btn-primary" href="lesson.php?id=<?= e($next['id']) ?>"><?= $lessonsDone === 0 ? 'Start' : 'Continue' ?>: <?= e($next['title']) ?> <?= icon('arrow') ?></a></p>
            <?php else: ?>
                <p><strong>You finished this course.</strong> <a href="catalog.php">Choose your next course</a>.</p>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <div class="outline-head">
        <h2 class="sr-only">Lessons</h2>
        <!-- course.js shows this button. Without JavaScript every lesson stays listed. -->
        <button class="btn btn-quiet" id="hide-done" type="button" aria-pressed="false" hidden>Hide finished lessons</button>
        <p class="outline-status" id="outline-status" role="status"></p>
    </div>

    <?php if ($outline === []): ?>
        <div class="empty"><p>This course has no lessons yet.</p></div>
    <?php endif; ?>

    <?php $number = 0; ?>
    <?php foreach ($outline as $chapterIndex => $chapter): ?>
        <section class="chapter" aria-labelledby="chapter-<?= e($chapter['id']) ?>">
            <h3 id="chapter-<?= e($chapter['id']) ?>">Chapter <?= e($chapterIndex + 1) ?>: <?= e($chapter['title']) ?></h3>
            <ol class="lesson-list">
                <?php foreach ($chapter['lessons'] as $lesson):
                    $number++;
                    $open = $lesson['unlocked'];
                ?>
                    <li class="lesson-item<?= $lesson['completed'] ? ' is-done' : '' ?>" data-done="<?= $lesson['completed'] ? 'true' : 'false' ?>">
                        <span class="lesson-number" aria-hidden="true"><?= e($number) ?></span>
                        <div class="lesson-main">
                            <?php if ($open): ?>
                                <a class="lesson-title" href="lesson.php?id=<?= e($lesson['id']) ?>"><?= e($lesson['title']) ?></a>
                            <?php else: ?>
                                <span class="lesson-title"><?= e($lesson['title']) ?></span>
                            <?php endif; ?>
                            <span class="lesson-meta">
                                <span class="badge"><?= e($typeLabels[$lesson['type']] ?? $lesson['type']) ?></span>
                                <span class="lesson-xp">+<?= e($lesson['xp_reward']) ?> XP</span>
                            </span>
                        </div>
                        <span class="lesson-state">
                            <?php if ($lesson['completed']): ?>
                                <span class="state-done"><?= icon('check') ?>Done</span>
                            <?php elseif ($open): ?>
                                <span class="state-open">Ready</span>
                            <?php else: ?>
                                <span class="lock"><?= icon('lock') ?>Locked</span>
                            <?php endif; ?>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ol>
            <p class="chapter-done" hidden>Every lesson in this chapter is finished.</p>
        </section>
    <?php endforeach; ?>

    <?php if ($user === null && $lessonTotal > 1): ?>
        <p class="outline-note">Lessons unlock one at a time: finish one to open the next.</p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
