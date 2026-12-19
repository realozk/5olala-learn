
<?php
require __DIR__ . '/../includes/bootstrap.php';

$user = current_user();
$courses = courses_list($user['id'] ?? null);

// Read and validate filters.
$searchInput = $_GET['search'] ?? '';

$search = is_string($searchInput)
    ? trim($searchInput)
    : '';

$level = (string) ($_GET['level'] ?? '');
$topic = (string) ($_GET['topic'] ?? '');

$searchTooLong = strlen($search) > 50;

$allowedLevels = ['beginner', 'intermediate'];
$allowedTopics = ['basics', 'functions', 'arrays', 'dom', 'async'];

if (!in_array($level, $allowedLevels, true)) {
    $level = '';
}

if (!in_array($topic, $allowedTopics, true)) {
    $topic = '';
}

// Apply filters to the course list.
$filteredCourses = [];

foreach ($courses as $course) {
    if (!$searchTooLong && $search !== '') {
        $searchText = $course['title'] . ' ' . $course['summary'];

        if (stripos($searchText, $search) === false) {
            continue;
        }
    }

    if ($level !== '' && $course['level'] !== $level) {
        continue;
    }

    if ($topic !== '' && $course['topic'] !== $topic) {
        continue;
    }

    $filteredCourses[] = $course;
}

$filteredCourseIds = array_column($filteredCourses, 'id');

$page = [
    'id'    => 'catalog',
    'title' => 'Catalog',
    'css'   => ['pages/catalog.css'],
    'js'    => ['pages/catalog.js'],
];

require __DIR__ . '/../includes/header.php';
?>

<main id="main" class="container">
    <?= render_flashes() ?>

    <section class="catalog-intro">
        <h1>Explore courses</h1>
        <p>Find a JavaScript course and start learning step by step.</p>
    </section>

    <section class="catalog-filters" aria-labelledby="filters-heading">
        <h2 id="filters-heading">Find a course</h2>

        <form id="catalog-filter-form" method="get" action="catalog.php">
            <div class="field">
                <label for="catalog-search">Search courses</label>
                <input
                    id="catalog-search"
                    name="search"
                    type="search"
                    maxlength="50"
                    value="<?= e($search) ?>"
                    aria-describedby="search-error"
                    <?= $searchTooLong ? 'aria-invalid="true"' : '' ?>
                >
                <p class="field-error" id="search-error">
                    <?= $searchTooLong ? 'Search with 50 characters or fewer.' : '' ?>
                </p>
            </div>

            <div class="field">
                <label for="catalog-level">Level</label>
                <select id="catalog-level" name="level">
                    <option value="">Any level</option>
                    <option value="beginner" <?= $level === 'beginner' ? 'selected' : '' ?>>
                        Beginner
                    </option>
                    <option value="intermediate" <?= $level === 'intermediate' ? 'selected' : '' ?>>
                        Intermediate
                    </option>
                </select>
            </div>

            <div class="field">
                <label for="catalog-topic">Topic</label>
                <select id="catalog-topic" name="topic">
                    <option value="">Any topic</option>
                    <option value="basics" <?= $topic === 'basics' ? 'selected' : '' ?>>
                        Basics
                    </option>
                    <option value="functions" <?= $topic === 'functions' ? 'selected' : '' ?>>
                        Functions
                    </option>
                    <option value="arrays" <?= $topic === 'arrays' ? 'selected' : '' ?>>
                        Arrays
                    </option>
                    <option value="dom" <?= $topic === 'dom' ? 'selected' : '' ?>>
                        DOM
                    </option>
                    <option value="async" <?= $topic === 'async' ? 'selected' : '' ?>>
                        Async
                    </option>
                </select>
            </div>

            <div class="form-actions">
                <button
                    id="catalog-apply"
                    class="btn btn-primary"
                    type="submit"
                >
                    Apply filters
                </button>

                <a
                    id="catalog-clear"
                    class="btn btn-quiet"
                    href="catalog.php"
                >
                    Clear filters
                </a>
            </div>
        </form>
    </section>

    <section class="catalog-results" aria-labelledby="results-heading">
        <h2 id="results-heading">Courses</h2>

        <p id="catalog-count" role="status" aria-live="polite">
            <?= count($filteredCourses) ?>
            <?= count($filteredCourses) === 1 ? 'course' : 'courses' ?> found
        </p>

        <ul class="catalog-course-list">
            <?php foreach ($courses as $course): ?>
                <?php
                $isVisible = in_array(
                    $course['id'],
                    $filteredCourseIds,
                    true
                );
                ?>

                <li
                    class="card"
                    data-search="<?= e(strtolower($course['title'] . ' ' . $course['summary'])) ?>"
                    data-level="<?= e($course['level']) ?>"
                    data-topic="<?= e($course['topic']) ?>"
                    <?= !$isVisible ? 'hidden' : '' ?>
                >
                    <h3>
                        <a href="course.php?id=<?= e($course['id']) ?>">
                            <?= e($course['title']) ?>
                        </a>
                    </h3>

                    <p><?= e($course['summary']) ?></p>

                    <div class="catalog-badges">
                        <span class="badge">
                            <?= e(ucfirst($course['level'])) ?>
                        </span>
                        <span class="badge">
                            <?= e(ucfirst($course['topic'])) ?>
                        </span>
                    </div>

                    <p>
                        <?= e($course['lesson_count']) ?>
                        <?= (int) $course['lesson_count'] === 1 ? 'lesson' : 'lessons' ?>
                    </p>

                    <?php if ($user !== null): ?>
                        <label for="course-progress-<?= e($course['id']) ?>">
                            Course progress:
                            <?= e($course['completed_count']) ?>
                            of
                            <?= e($course['lesson_count']) ?>
                            lessons completed
                        </label>

                        <progress
                            class="progress"
                            id="course-progress-<?= e($course['id']) ?>"
                            value="<?= e($course['completed_count']) ?>"
                            max="<?= max(1, (int) $course['lesson_count']) ?>"
                        ></progress>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if ($filteredCourses === []): ?>
            <div class="empty" id="catalog-empty">
                <p>No courses match these filters.</p>
                <a class="btn btn-quiet" href="catalog.php">
                    Clear filters
                </a>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
