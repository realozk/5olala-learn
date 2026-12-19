<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
require_guest();

$page = [
    'id'    => 'register',
    'title' => 'Register',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Register</h1>
    <p>The form to create an account will be here.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
