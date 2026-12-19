<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
$page = [
    'id'    => 'help',
    'title' => 'Help',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Help</h1>
    <p>Answers to common questions and a contact form will be here.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
