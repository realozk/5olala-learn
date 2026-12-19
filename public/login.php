<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
require_guest();

$page = [
    'id'    => 'login',
    'title' => 'Log in',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Log in</h1>
    <p>The log-in form will be here.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
