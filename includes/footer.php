<?php
// The bottom of every page: the site map of all ten pages, the page's data
// for JavaScript, and the closing tags.
$footerUser = current_user();

// "Lesson" points to the user's next lesson, or to the first lesson for guests.
$nextLesson = $footerUser !== null ? continue_lesson($footerUser['id']) : null;
$lessonHref = 'lesson.php?id=' . ($nextLesson['id'] ?? 1);

$siteMap = [];
foreach (PAGES as $pageId => $info) {
    $siteMap[$pageId] = $info['file'];
}
$siteMap['course'] = 'course.php?id=1';
$siteMap['lesson'] = $lessonHref;
?>
    <footer class="site-footer">
        <div class="container">
            <nav aria-label="Site map">
                <ul class="site-map">
<?php foreach ($siteMap as $pageId => $href): ?>
                    <li><a href="<?= e($href) ?>"<?= $page['id'] === $pageId ? ' aria-current="page"' : '' ?>><?= e(PAGES[$pageId]['label']) ?></a></li>
<?php endforeach; ?>
                </ul>
            </nav>
            <p class="footer-note">&copy; <?= e(date('Y')) ?> <?= e(SITE_NAME) ?>. A university Web Development project.</p>
        </div>
    </footer>
<?php if (isset($page['data'])): ?>
    <!-- Data for the page's JavaScript. The JSON_HEX flags turn < > & ' " into
         \u codes, so text in the data can never close this script tag. -->
    <script type="application/json" id="page-data"><?= json_encode($page['data'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
<?php endif; ?>
</body>
</html>
