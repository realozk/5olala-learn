```php
<?php
// PLACEHOLDER from the skeleton: replace the main content with the real page.
require __DIR__ . '/../includes/bootstrap.php';

$user = current_user();
$courses = courses_list($user['id'] ?? null);

$continueLesson = $user !== null
    ? continue_lesson((int) $user['id'])
    : null;

$page = [
    'id'    => 'home',
    'title' => 'Home',
    'css'   => ['pages/home.css'],
    'js'    => ['pages/home.js'],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>

    <section class="home-intro">
        <h1>Learn JavaScript through short lessons and coding exercises.</h1>

        <p>
            Build your JavaScript skills step by step with beginner-friendly
            lessons, practical examples, and interactive coding exercises.
        </p>

        <div class="home-actions">
            <a class="btn btn-primary" href="catalog.php">Browse courses</a>

            <?php if ($user === null): ?>
                <a class="btn btn-quiet" href="register.php">Create an account</a>
            <?php elseif ($continueLesson !== null): ?>
                <a class="btn btn-quiet"
                   href="lesson.php?id=<?= e($continueLesson['id']) ?>">
                    Continue: <?= e($continueLesson['title']) ?>
                </a>
            <?php endif; ?>
        </div>
    </section>

    <section class="home-try" aria-labelledby="try-heading">
        <h2 id="try-heading">Try JavaScript</h2>

        <p>Write a function and run it to see the result.</p>

        <label for="demo-code">Your JavaScript code</label>
        <textarea id="demo-code" rows="5" spellcheck="false">function add(a, b) {
        return a + b;
}</textarea>

        <button class="btn btn-primary" id="demo-run" type="button">
            Run code
        </button>

        <p id="demo-status" role="status" aria-live="polite">
            Ready to run your code.
        </p>

        <noscript>
            <p>JavaScript is required to run this example.</p>
            <pre><code>function add(a, b) {
    return a + b;
}</code></pre>
        </noscript>
    </section>

    <section class="home-featured" aria-labelledby="featured-heading">
        <h2 id="featured-heading">Featured courses</h2>

        <ul class="home-course-list">
            <?php foreach (array_slice($courses, 0, 3) as $course): ?>
                <?php
                $chapters = course_outline(
                    (int) $course['id'],
                    $user['id'] ?? null
                );
                ?>

                <li class="card">
                    <h3>
                        <a href="course.php?id=<?= e($course['id']) ?>">
                            <?= e($course['title']) ?>
                        </a>
                    </h3>

                    <span class="badge">
                        <?= e(ucfirst($course['level'])) ?>
                    </span>

                    <p><?= e($course['lesson_count']) ?> lessons</p>

                    <div class="home-outline">
                        <h4>Course outline</h4>

                        <?php foreach ($chapters as $chapter): ?>
                            <?php
                            $lessonCount = count($chapter['lessons']);
                            $chapterXp = 0;

                            foreach ($chapter['lessons'] as $lesson) {
                                $chapterXp += $lesson['xp_reward'];
                            }
                            ?>

                            <div class="home-chapter">
                                <strong><?= e($chapter['title']) ?></strong>

                                <p>
                                    <?= e($lessonCount) ?>
                                    <?= $lessonCount === 1 ? 'lesson' : 'lessons' ?>
                                    · <?= e($chapterXp) ?> XP
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="home-how" aria-labelledby="how-heading">
        <h2 id="how-heading">How a lesson works</h2>

        <p class="home-how-intro">
            Learn JavaScript step by step through explanations,
            coding practice, and lesson challenges.
        </p>

        <ol class="home-steps">
            <li>
                <h3>Learn</h3>
                <p>Read short explanations and follow practical examples.</p>
                <img
                    src="assets/img/lesson-learn.png"
                    alt="JavaScript lesson explanation with an add function example and task instructions"
                    loading="lazy"
                >
            </li>

            <li>
                <h3>Practice</h3>
                <p>Write JavaScript code and run it in the lesson editor.</p>
                <img
                    src="assets/img/lesson-practice.png"
                    alt="JavaScript code editor with test cases for the add function"
                    loading="lazy"
                >
            </li>

            <li>
                <h3>Complete</h3>
                <p>Pass the lesson tests and move forward to the next lesson.</p>
                <img
                    src="assets/img/lesson-complete.png"
                    alt="All three JavaScript lesson tests passed and the next lesson unlocked"
                    loading="lazy"
                >
            </li>
        </ol>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
```