<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
$user = require_login();

$page = [
    'id'    => 'settings',
    'title' => 'Settings',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Settings</h1>
    <p>Change your email or password, or delete your account, here.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
