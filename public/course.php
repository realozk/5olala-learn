<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
$page = [
    'id'    => 'course',
    'title' => 'Course',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Course</h1>
    <p>A course's chapters and lessons will be listed here.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
