<?php
require __DIR__ . '/../includes/bootstrap.php';

$user = current_user();

$topics = [
    'bug'     => 'Report a bug',
    'content' => 'Lesson content question',
    'account' => 'Account or login help',
    'other'   => 'Something else',
];

$faqGroups = [
    'Account' => [
        [
            'q' => 'Do I need an account to browse courses?',
            'a' => 'No. Anyone can read the Home page, Catalog, Course outlines, Leaderboard and Help page. You only need an account to open lessons, earn XP and keep a daily streak.',
        ],
        [
            'q' => 'How do I change my email address or password?',
            'a' => 'Log in and open Settings from the top navigation bar. Enter your current password to confirm any email or password change.',
        ],
        [
            'q' => 'What happens if I delete my account?',
            'a' => 'Deleting your account in Settings removes your profile and lesson completions permanently. Any contact messages you sent stay on file without your account linked to them.',
        ],
    ],
    'Lessons' => [
        [
            'q' => 'Why is a lesson locked?',
            'a' => 'Lessons inside each course unlock in order. Complete the previous lesson first and the next one unlocks straight away.',
        ],
        [
            'q' => 'What are the three types of lessons?',
            'a' => 'Reading lessons explain a concept with an example, quiz lessons check your understanding with a multiple-choice question, and code lessons let you write a JavaScript function and run it against test cases.',
        ],
        [
            'q' => 'Can I reset the starter code if I get stuck?',
            'a' => 'Yes. Select Reset in the editor toolbar to restore the original starter code. If you clicked Reset by mistake, select Undo right after to bring your code back.',
        ],
    ],
    'Progress' => [
        [
            'q' => 'How are XP and levels calculated?',
            'a' => 'Each completed lesson awards its XP once; replaying a finished lesson never changes your score. Your level goes up by 1 for every 100 XP you earn.',
        ],
        [
            'q' => 'How does the daily streak work?',
            'a' => 'Your streak counts consecutive days with at least one completed lesson, ending today or yesterday in server time (Asia/Riyadh).',
        ],
        [
            'q' => 'Why am I not shown on the weekly leaderboard?',
            'a' => 'The weekly leaderboard only ranks learners who earned XP in the last seven days. Complete any new lesson and your rank will appear.',
        ],
    ],
    'Technical' => [
        [
            'q' => 'Why did my code stop after two seconds?',
            'a' => 'Code runs in a sandboxed Web Worker with a two-second time limit so an infinite loop cannot freeze your browser. Check your loop condition, fix it and run again.',
        ],
        [
            'q' => 'Does 5olala Learn save my unfinished code?',
            'a' => 'Your code draft is stored in the current browser tab while you work on a lesson. Closing the tab clears the draft, while completed lessons stay saved to your account.',
        ],
        [
            'q' => 'Which browsers are supported?',
            'a' => 'Any modern version of Chrome, Edge, Firefox or Safari with JavaScript enabled for running code exercises. Reading, navigation and this FAQ work even without JavaScript.',
        ],
    ],
];

$totalQuestions = 0;
foreach ($faqGroups as $items) {
    $totalQuestions += count($items);
}

$errors = [];
$old = [
    'name'          => $user['username'] ?? '',
    'email'         => $user['email'] ?? '',
    'contact_topic' => '',
    'message'       => '',
];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();

    [$clean, $errors] = validate($_POST, [
        'name'          => 'name',
        'email'         => 'email',
        'contact_topic' => 'contact_topic',
        'message'       => 'message',
    ]);
    $old = $clean;

    if ($errors === []) {
        save_message(
            $user['id'] ?? null,
            $clean['name'],
            $clean['email'],
            $clean['contact_topic'],
            $clean['message']
        );
        flash('success', 'Thanks! Your message has been sent.');
        redirect('help.php');
    }
}

$page = [
    'id'    => 'help',
    'title' => 'Help',
    'css'   => ['pages/help.css'],
    'js'    => ['pages/help.js'],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main" class="container">
    <?= render_flashes() ?>

    <div class="help-intro">
        <h1>Help &amp; FAQ</h1>
        <p>Find quick answers about accounts, lessons, progress and the code runner, check keyboard shortcuts, or send us a message below.</p>
    </div>

    <section class="faq-section" aria-label="Frequently asked questions">
        <!-- Shown by help.js so visitors without JavaScript never see non-working controls. -->
        <div id="faq-controls" class="faq-controls" hidden>
            <div class="field faq-search-field">
                <label for="faq-search">Search questions</label>
                <input id="faq-search" type="search" placeholder="Type a keyword, e.g. streak, locked, loop" autocomplete="off">
            </div>
            <div class="faq-toolbar">
                <p id="faq-count" class="faq-count" role="status"><?= e($totalQuestions) ?> of <?= e($totalQuestions) ?> questions</p>
                <button type="button" id="faq-toggle-all" class="btn btn-quiet" aria-expanded="false">Expand all</button>
            </div>
        </div>

        <div id="faq-empty" class="empty" hidden>
            <p>No questions match your search.</p>
            <p>Try a different keyword or send us a message using the form below.</p>
        </div>

        <?php foreach ($faqGroups as $groupTitle => $items): ?>
            <section class="faq-group">
                <h2><?= e($groupTitle) ?></h2>
                <div class="faq-list">
                    <?php foreach ($items as $item): ?>
                        <details class="faq-item">
                            <summary><span><?= e($item['q']) ?></span><?= icon('down') ?></summary>
                            <p><?= e($item['a']) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </section>

    <section class="shortcuts-section" aria-labelledby="shortcuts-heading">
        <h2 id="shortcuts-heading">Keyboard shortcuts</h2>
        <div class="scroll">
            <table class="data-table">
                <caption>Keyboard shortcuts available on the Lesson page</caption>
                <thead>
                    <tr>
                        <th scope="col">Shortcut</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row"><kbd>Ctrl</kbd> / <kbd>⌘</kbd> + <kbd>Enter</kbd></th>
                        <td>Run your code against the test cases</td>
                    </tr>
                    <tr>
                        <th scope="row"><kbd>Tab</kbd></th>
                        <td>Leave the code editor and move focus to the next control</td>
                    </tr>
                    <tr>
                        <th scope="row"><kbd>Escape</kbd></th>
                        <td>Close the Lessons menu or restore an expanded workspace</td>
                    </tr>
                    <tr>
                        <th scope="row"><kbd>Enter</kbd> / <kbd>Space</kbd></th>
                        <td>Open or close a hint, menu or FAQ answer</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="contact-section" aria-labelledby="contact-heading">
        <h2 id="contact-heading">Contact us</h2>
        <p class="section-lead">Still stuck or found a bug? Send us a note and we will look into it.</p>

        <form id="contact-form" class="contact-form" method="post" action="help.php" novalidate data-validate>
            <?= csrf_field() ?>
            <div class="form-error" role="alert"<?= $errors === [] ? ' hidden' : '' ?>><?= $errors !== [] ? 'Please fix the highlighted fields below.' : '' ?></div>

            <div class="field">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" autocomplete="name" required minlength="2" maxlength="60"
                       aria-describedby="name-error"
                       value="<?= e($old['name']) ?>"
                       <?= isset($errors['name']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-error" id="name-error"><?= e($errors['name'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" required maxlength="254"
                       aria-describedby="email-error"
                       value="<?= e($old['email']) ?>"
                       <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-error" id="email-error"><?= e($errors['email'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="contact_topic">Topic</label>
                <select id="contact_topic" name="contact_topic" required
                        aria-describedby="contact_topic-error"
                        <?= isset($errors['contact_topic']) ? 'aria-invalid="true"' : '' ?>>
                    <option value="">Choose a topic…</option>
                    <?php foreach ($topics as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $old['contact_topic'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="field-error" id="contact_topic-error"><?= e($errors['contact_topic'] ?? '') ?></p>
            </div>

            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required minlength="20" maxlength="2000"
                          aria-describedby="message-hint message-error"
                          <?= isset($errors['message']) ? 'aria-invalid="true"' : '' ?>><?= e($old['message']) ?></textarea>
                <p class="field-hint" id="message-hint"><span id="message-count"><?= e(mb_strlen($old['message'])) ?></span> / 2000 characters (at least 20)</p>
                <p class="field-error" id="message-error"><?= e($errors['message'] ?? '') ?></p>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Send message</button>
            </div>
        </form>
    </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
