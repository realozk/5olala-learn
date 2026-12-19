<?php
// The top of every page: <head>, the skip link and the site header.
// Expects $page = ['id', 'title', 'css' => [...], 'js' => [...]] from the page.
$navUser = current_user();
$navXp = $navUser !== null ? user_xp($navUser['id']) : 0;

// Header links after the logo, in order. Guests and users see different ones.
$navLinks = ['catalog', 'leaderboard', 'help'];
$navLinks = array_merge($navLinks, $navUser === null ? ['login', 'register'] : ['dashboard', 'settings']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page['title']) ?> | <?= e(SITE_NAME) ?></title>
    <link rel="icon" href="assets/mark.svg" type="image/svg+xml">
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/components.css">
<?php foreach ($page['css'] ?? [] as $cssFile): ?>
    <link rel="stylesheet" href="css/<?= e($cssFile) ?>">
<?php endforeach; ?>
<?php foreach ($page['js'] ?? [] as $jsFile): ?>
    <script type="module" src="js/<?= e($jsFile) ?>" defer></script>
<?php endforeach; ?>
</head>
<body class="page-<?= e($page['id']) ?>">
    <a class="skip" href="#main">Skip to main content</a>
    <header class="site-header">
        <div class="container bar">
            <a class="brand" href="index.php"<?= $page['id'] === 'home' ? ' aria-current="page"' : '' ?>><?= icon('mark') ?>5olala <span>Learn</span></a>
            <nav class="site-nav" aria-label="Main">
                <ul>
<?php foreach ($navLinks as $linkId): ?>
                    <li><a href="<?= e(PAGES[$linkId]['file']) ?>"<?= $page['id'] === $linkId ? ' aria-current="page"' : '' ?>><?= e(PAGES[$linkId]['label']) ?></a></li>
<?php endforeach; ?>
<?php if ($navUser !== null): ?>
                    <li>
                        <!-- Logging out changes data, so it is a POST form, not a link. -->
                        <form class="logout-form" method="post" action="logout.php">
                            <?= csrf_field() ?>
                            <button class="link-button" type="submit">Log out<?= local_demo_enabled() ? ' (demo)' : '' ?></button>
                        </form>
                    </li>
                    <li><span class="badge badge-xp" id="xp"><?= icon('bolt') ?><span><?= e($navXp) ?> XP</span></span></li>
<?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
