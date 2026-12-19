<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
$page = [
    'id'    => 'catalog',
    'title' => 'Catalog',
    'css'   => [],
    'js'    => [],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>
    <h1>Catalog</h1>
    <p>All courses, with search and filters, will be listed here.</p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
