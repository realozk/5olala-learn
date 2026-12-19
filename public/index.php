<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
$page = [
    'id'    => 'home',
    'title' => 'Home',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Home</h1>
    <p>Learn JavaScript one short lesson at a time. This page is coming soon.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
