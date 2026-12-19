<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
$page = [
    'id'    => 'leaderboard',
    'title' => 'Leaderboard',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Leaderboard</h1>
    <p>The learners with the most XP this week and of all time will be here.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
