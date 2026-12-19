<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
$user = require_login();

$page = [
    'id'    => 'dashboard',
    'title' => 'Dashboard',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Dashboard</h1>
    <p>Your XP, streak, next lesson and recent activity will be here.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
