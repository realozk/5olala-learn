<?php
// Dashboard: the logged-in member's XP, level, streak, next lesson, course
// progress, 12-week activity calendar and recent lessons. Nothing is changed
// here, so there is no POST handling.
require __DIR__ . '/../includes/bootstrap.php';
$user = require_login();

// 1. Load the data. Every query lives in includes/queries/.
$userId = $user['id'];
$xp = user_xp($userId);
$level = level_for_xp($xp);
$xpIntoLevel = $xp % 100;            // 0-99: how far to the next level
$streak = streak_days($userId);
$courses = courses_list($userId);
$next = continue_lesson($userId);
$recent = recent_activity($userId, 10);
$activity = activity_by_day($userId, 84);

$lessonsDone = array_sum(array_column($courses, 'completed_count'));
$lessonsTotal = array_sum(array_column($courses, 'lesson_count'));
$doneToday = isset($activity[date('Y-m-d')]);

// 2. Shape the calendar: weeks are columns, Monday to Sunday are rows. The
//    grid starts on the Monday of the week that holds the first of the 84 days.
$today = new DateTimeImmutable('today');
$firstDay = $today->modify('-83 days');
$gridStart = $firstDay->modify('monday this week');
$weekCount = intdiv((int) $gridStart->diff($today)->days, 7) + 1;
$weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

$weekHeads = [];   // per column: the week's Monday, and its month when a new month starts
$previousMonth = '';
for ($week = 0; $week < $weekCount; $week++) {
    $monday = $gridStart->modify('+' . ($week * 7) . ' days');
    $month = $monday->format('M');
    $weekHeads[] = ['label' => $monday->format('j M'), 'month' => $month !== $previousMonth ? $month : ''];
    $previousMonth = $month;
}

// 0 lessons, 1, 2, or 3 and more: the class changes the shade, the number is always printed.
$dayLevel = static fn (int $count): int => min($count, 3);

$page = [
    'id'    => 'dashboard',
    'title' => 'Dashboard',
    'css'   => ['pages/dashboard.css'],
    'js'    => ['pages/dashboard.js'],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Dashboard</h1>
    <p class="dash-lead">Welcome back, <strong><?= e($user['username']) ?></strong>.</p>

    <h2 class="sr-only">Your stats</h2>
    <dl class="stats">
        <div class="stat">
            <dt>Total XP</dt>
            <dd class="stat-value"><?= icon('bolt') ?><?= e($xp) ?></dd>
        </div>
        <div class="stat">
            <dt>Level</dt>
            <dd class="stat-value"><?= e($level) ?></dd>
            <dd class="stat-note">
                <progress class="progress" max="100" value="<?= e($xpIntoLevel) ?>" aria-label="Progress to level <?= e($level + 1) ?>"><?= e($xpIntoLevel) ?>%</progress>
                <?= e(100 - $xpIntoLevel) ?> XP to level <?= e($level + 1) ?>
            </dd>
        </div>
        <div class="stat">
            <dt>Daily streak</dt>
            <dd class="stat-value"><?= e($streak) ?> <?= $streak === 1 ? 'day' : 'days' ?></dd>
            <dd class="stat-note">
                <?php if ($doneToday): ?>
                    You finished a lesson today.
                <?php elseif ($streak > 0): ?>
                    Finish a lesson today to keep it.
                <?php else: ?>
                    Finish a lesson to start a streak.
                <?php endif; ?>
            </dd>
        </div>
        <div class="stat">
            <dt>Lessons finished</dt>
            <dd class="stat-value"><?= e($lessonsDone) ?> <span class="stat-of">of <?= e($lessonsTotal) ?></span></dd>
        </div>
    </dl>

    <section class="card continue" aria-labelledby="continue-title">
        <?php if ($next !== null): ?>
            <h2 id="continue-title"><?= $lessonsDone === 0 ? 'Start your first lesson' : 'Continue learning' ?></h2>
            <p><strong><?= e($next['title']) ?></strong> · <?= e($next['course_title']) ?></p>
            <p><a class="btn btn-primary" href="lesson.php?id=<?= e($next['id']) ?>"><?= $lessonsDone === 0 ? 'Start lesson' : 'Continue lesson' ?> <?= icon('arrow') ?></a></p>
        <?php else: ?>
            <h2 id="continue-title">Every lesson finished</h2>
            <p>You have completed everything we have so far. Look through the catalog to review a course.</p>
            <p><a class="btn" href="catalog.php">Browse the catalog</a></p>
        <?php endif; ?>
    </section>

    <section class="dash-section" aria-labelledby="courses-title">
        <div class="section-head">
            <h2 id="courses-title">Your courses</h2>
            <!-- dashboard.js shows these buttons. Without JavaScript the full list is simply always shown. -->
            <div class="course-filter" role="group" aria-label="Filter courses" hidden>
                <button class="btn btn-quiet" type="button" data-filter="all" aria-pressed="true">All</button>
                <button class="btn btn-quiet" type="button" data-filter="started" aria-pressed="false">In progress</button>
                <button class="btn btn-quiet" type="button" data-filter="done" aria-pressed="false">Completed</button>
            </div>
        </div>
        <p class="sr-only" id="course-status" role="status"></p>
        <?php if ($courses === []): ?>
            <div class="empty"><p>No courses yet.</p></div>
        <?php else: ?>
            <ul class="course-list">
                <?php foreach ($courses as $course):
                    $total = (int) $course['lesson_count'];
                    $done = (int) $course['completed_count'];
                    $state = $total > 0 && $done >= $total ? 'done' : ($done > 0 ? 'started' : 'new');
                ?>
                    <li class="card course-item" data-state="<?= e($state) ?>">
                        <h3><a href="course.php?id=<?= e($course['id']) ?>"><?= e($course['title']) ?></a></h3>
                        <p>
                            <span class="badge"><?= e(ucfirst($course['level'])) ?></span>
                            <?php if ($state === 'done'): ?><span class="badge badge-accent">Completed</span><?php endif; ?>
                        </p>
                        <progress class="progress" max="<?= e(max($total, 1)) ?>" value="<?= e($done) ?>" aria-label="Progress in <?= e($course['title']) ?>"><?= e($done) ?> of <?= e($total) ?></progress>
                        <p class="course-count"><?= e($done) ?> of <?= e($total) ?> lessons</p>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="empty" id="course-empty" hidden><p>No courses match this filter.</p></div>
        <?php endif; ?>
    </section>

    <section class="dash-section" aria-labelledby="activity-title">
        <h2 id="activity-title">Activity</h2>
        <div class="scroll">
            <table class="data-table calendar">
                <caption>Lessons finished per day, last 12 weeks</caption>
                <thead>
                    <tr>
                        <th scope="col"><span class="sr-only">Day</span></th>
                        <?php foreach ($weekHeads as $head): ?>
                            <th scope="col"><span class="sr-only">Week of <?= e($head['label']) ?></span><span aria-hidden="true"><?= e($head['month']) ?></span></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($weekdays as $row => $weekday): ?>
                        <tr>
                            <th scope="row"><?= e($weekday) ?></th>
                            <?php for ($week = 0; $week < $weekCount; $week++):
                                $date = $gridStart->modify('+' . ($week * 7 + $row) . ' days');
                                if ($date < $firstDay || $date > $today): ?>
                                    <td class="day is-outside"></td>
                                <?php else:
                                    $count = $activity[$date->format('Y-m-d')] ?? 0; ?>
                                    <td class="day level-<?= e($dayLevel($count)) ?><?= $date == $today ? ' is-today' : '' ?>"><span class="sr-only"><?= e($date->format('j M')) ?><?= $date == $today ? ' (today)' : '' ?>: </span><?= $count > 0 ? e($count) : '' ?><span class="sr-only"><?= $count === 0 ? '0 ' : '' ?>lessons</span></td>
                                <?php endif;
                            endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="calendar-key">The number in a square is how many lessons you finished that day. A square with a border is today.</p>
    </section>

    <section class="dash-section" aria-labelledby="recent-title">
        <h2 id="recent-title">Recent lessons</h2>
        <?php if ($recent === []): ?>
            <div class="empty">
                <p>You have not finished a lesson yet.</p>
                <?php if ($next !== null): ?><p><a class="btn btn-primary" href="lesson.php?id=<?= e($next['id']) ?>">Start lesson</a></p><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="scroll">
                <table class="data-table">
                    <caption>Your last <?= e(count($recent)) ?> finished lessons</caption>
                    <thead>
                        <tr>
                            <th scope="col">Lesson</th>
                            <th scope="col">Course</th>
                            <th scope="col">XP</th>
                            <th scope="col">Finished</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent as $row): ?>
                            <tr>
                                <th scope="row"><a href="lesson.php?id=<?= e($row['lesson_id']) ?>"><?= e($row['lesson_title']) ?></a></th>
                                <td><?= e($row['course_title']) ?></td>
                                <td class="num">+<?= e($row['xp_reward']) ?></td>
                                <td><time datetime="<?= e(date('c', strtotime($row['completed_at']))) ?>"><?= e(date('j M, H:i', strtotime($row['completed_at']))) ?></time></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
