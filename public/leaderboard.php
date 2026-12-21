<?php
// Leaderboard: learners ranked by XP, this week or of all time. Everyone can
// open it; a logged-in member's own row is marked and their rank is shown.
require __DIR__ . '/../includes/bootstrap.php';

// 1. Read the range. Anything but "week" means all time (CONTRACT section 8).
$range = ($_GET['range'] ?? '') === 'week' ? 'week' : 'all';
$user = current_user();

// 2. Load every ranked learner once: the top 20 are shown, and the full list
//    gives the member's own rank and XP even when they are below the top 20.
$everyone = leaderboard($range, PHP_INT_MAX);
$rows = array_slice($everyone, 0, 20);
$me = null;
if ($user !== null) {
    foreach ($everyone as $row) {
        if ($row['user_id'] === $user['id']) {
            $me = $row;
            break;
        }
    }
}
$meInTable = $me !== null && $me['rank'] <= 20;

$weekStart = strtotime('monday this week');
$ranges = [
    'week' => ['label' => 'This week', 'caption' => 'Top learners this week'],
    'all'  => ['label' => 'All time',  'caption' => 'Top learners of all time'],
];

$page = [
    'id'    => 'leaderboard',
    'title' => 'Leaderboard',
    'css'   => ['pages/leaderboard.css'],
    'js'    => ['pages/leaderboard.js'],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Leaderboard</h1>
    <p class="board-lead">Every finished lesson earns XP. Here is who earned the most.</p>

    <nav class="range-nav" aria-label="Leaderboard range">
        <ul>
            <?php foreach ($ranges as $key => $info): ?>
                <li><a class="btn btn-quiet" href="leaderboard.php?range=<?= e($key) ?>"<?= $key === $range ? ' aria-current="page"' : '' ?>><?= e($info['label']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php if ($range === 'week'): ?>
        <p class="range-note">Counting lessons finished since Monday <time datetime="<?= e(date('Y-m-d', $weekStart)) ?>"><?= e(date('j F', $weekStart)) ?></time>.</p>
    <?php endif; ?>

    <?php if ($user !== null): ?>
        <p class="my-rank">
            <?php if ($me !== null): ?>
                You are <strong>number <?= e($me['rank']) ?></strong> with <?= e($me['xp']) ?> XP<?= $range === 'week' ? ' this week' : '' ?>.
            <?php elseif ($range === 'week'): ?>
                You have no XP this week yet. Finish a lesson to join the board.
            <?php else: ?>
                You have no XP yet. Finish a lesson to join the board.
            <?php endif; ?>
        </p>
    <?php else: ?>
        <p class="my-rank"><a href="register.php">Create an account</a> to earn XP and join the board.</p>
    <?php endif; ?>

    <?php if ($rows === []): ?>
        <div class="empty">
            <p><?= $range === 'week' ? 'Nobody has finished a lesson this week yet.' : 'Nobody has finished a lesson yet.' ?></p>
            <p><a class="btn btn-primary" href="catalog.php">Find a lesson</a></p>
        </div>
    <?php else: ?>
        <p class="sr-only" id="sort-status" role="status"></p>
        <div class="scroll">
            <table class="data-table board-table">
                <caption><?= e($ranges[$range]['caption']) ?></caption>
                <thead>
                    <tr>
                        <!-- leaderboard.js turns these headers into sort buttons. -->
                        <th scope="col" data-sort="rank" data-type="number" aria-sort="ascending">Rank</th>
                        <th scope="col" data-sort="name" data-type="text">Learner</th>
                        <th scope="col" class="num" data-sort="xp" data-type="number">XP</th>
                        <th scope="col" class="num" data-sort="lessons" data-type="number">Lessons</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row):
                        $isMe = $user !== null && $row['user_id'] === $user['id'];
                    ?>
                        <tr<?= $isMe ? ' class="is-me"' : '' ?> data-rank="<?= e($row['rank']) ?>" data-name="<?= e($row['username']) ?>" data-xp="<?= e($row['xp']) ?>" data-lessons="<?= e($row['lessons']) ?>">
                            <td class="rank"><?= e($row['rank']) ?></td>
                            <th scope="row"><?= e($row['username']) ?><?php if ($isMe): ?> <span class="badge badge-accent">You</span><?php endif; ?></th>
                            <td class="num"><?= e($row['xp']) ?></td>
                            <td class="num"><?= e($row['lessons']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (count($everyone) > count($rows)): ?>
            <p class="board-note">Showing the top <?= e(count($rows)) ?> of <?= e(count($everyone)) ?> learners.<?= $me !== null && !$meInTable ? ' Your rank is above.' : '' ?></p>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
