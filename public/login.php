<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';
require_guest();

// After testing logout, let the team return to the demo without a password.
if (local_demo_enabled() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    session_regenerate_id(true);
    unset($_SESSION['demo_signed_out'], $_SESSION['csrf']);
    redirect(safe_next(post_string('next')));
}

$next = $_GET['next'] ?? null;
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
    <?php if (local_demo_enabled()): ?>
        <form method="post" action="login.php">
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e(safe_next(is_string($next) ? $next : null)) ?>">
            <button class="btn btn-primary" type="submit">Continue as demo</button>
        </form>
    <?php else: ?>
        <p>The log-in form will be here.</p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
