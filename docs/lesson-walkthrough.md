# How to build the Lesson page

Start with the [first checkpoint](https://github.com/realozk/5olala-learn/blob/step-1/public/lesson.php).
It has the exercise, a text box and a table. Keep the [running lesson](http://127.0.0.1:8196/lesson.php?id=1) open while you read.
Each step below includes a small experiment.

## 1. Put the content in one place

Open [includes/lessons.php](../includes/lessons.php). This file returns a PHP array.
Each number identifies a lesson. Each lesson has a title, explanation, function name, task, hint and tests.

```php
'name' => 'add',
'tests' => [[2, 3, 5], [10, -4, 6], [0, 0, 0]],
```

Read the first row as “call add with 2 and 3, then check for 5.”
The diagram, sample code and first table row all use this same example. One change updates all three.

Now open [public/lesson.php](../public/lesson.php).

```php
$lessons = require __DIR__ . '/../includes/lessons.php';
$id = filter_var($_GET['id'] ?? 1, FILTER_VALIDATE_INT);
```

- `require` loads the file. `__DIR__` means the folder holding the current file. `..` moves up one folder.
- `$_GET['id']` reads the number in `lesson.php?id=1`. The `??` supplies 1 if the parameter is missing.
- `filter_var` checks for an integer. The next `isset` check rejects unknown lessons with HTTP 404.
- `$lesson = $lessons[$id]` selects a single exercise.
- `[$a, $b, $result]` gives names to the three values in the first test.
- `$starter` builds the editable JavaScript string. Each `\n` starts a new line.
- `e()` escapes special HTML characters. The short PHP expression `<?= e($lesson['title']) ?>` writes the title into the HTML as text.

**Try it.** Change the first test to `[8, 4, 12]`. Save the PHP file and reload. Select Reset if a saved draft is still displayed. Check the diagram and the test table, then restore the original numbers.

## 2. Give the HTML elements clear jobs

The PHP server sends ordinary HTML to the browser. Here is a smaller version of the editor.

```html
<label for="code">solution.js</label>
<textarea id="code" spellcheck="false"></textarea>
<button type="button" id="run">Run code</button>
<p id="status" role="status"></p>
```

| Element | Job |
| --- | --- |
| `header` and `nav` | Show the course, session XP and available lessons. |
| `article` | Group the explanation, task and hint under a heading. |
| `details` and `summary` | Let the browser handle opening the hint with a mouse or keyboard. |
| `label` and `textarea` | Matching `for` and `id` connect the filename label to the editable code. |
| `button` | JavaScript listens for a click. The HTML contains no inline event handler. |
| `role="status"` | Let assistive technology announce the test summary as it changes. |
| `table` | A PHP `foreach` loop writes one row for every test. JavaScript fills in actual results. |
| `script type="application/json"` | Pass the lesson settings and tests to JavaScript as data. |

[diagram.php](../includes/diagram.php) draws the inputs, function and answer with SVG shapes.
The `icon()` helper reuses drawings from [icons.svg](../public/assets/icons.svg).
The diagram has a text description, and decorative icons are hidden from screen readers.

**Try it.** Use Tab to reach Hint, press Enter to open it, then move to the editor. Tab should take you out of the editor to Run code.

## 3. Style the page with CSS

Read [public/css/lesson.css](../public/css/lesson.css) in sections.

- `:root` defines reusable colors. `var(--green)` reads the accent color.
- `main` uses CSS Grid. The instructions get four shares of the available width and the code workspace gets six.
- Flexbox aligns items such as the filename and Reset button in one row.
- The media query at 950 pixels stacks the two columns. A second query at 560 pixels adjusts spacing for narrow phones.
- `:focus-visible` outlines keyboard focus. `.pass` and `.fail` add color alongside the written result.

**Try it.** Narrow the browser window. Find the rule that moves the editor below the instructions.

## 4. Connect Run code to JavaScript

Read [public/js/editor.js](../public/js/editor.js). The scripts use `defer` so the HTML exists by the time they run.

```js
const editor = document.querySelector("#code");
const run = document.querySelector("#run");
run.addEventListener("click", runCode);
```

`querySelector` finds an HTML element by its ID. `addEventListener` asks the browser to call `runCode` on a click.
Writing `runCode()` there would call it immediately. `editor.value` is the current text, including the student's edits.

Follow a click through these functions.

1. `clearResults()` removes the previous output. `showTests(true)` switches to the test table.
2. `runCode()` checks for blank input, creates a worker and temporarily locks editing so the results match the code.
3. `worker.postMessage(...)` sends the student's code, the function name and test inputs to that worker inside the browser.
4. `worker.onmessage` receives the reply. `stop()` cancels the timer, terminates the worker and restores the controls.
5. `showResults()` fills the table. `reportError()` displays a readable message and focuses the editor if the run fails.

The keyboard listener runs the same function for Ctrl+Enter or Command+Enter. Reset uses `editor.defaultValue` to recover the starter. Undo restores the text just removed. Expand toggles a CSS class and Escape restores the layout.

[highlight.js](../public/js/highlight.js) draws a second, read-only copy behind the textarea.
It colors common keywords, numbers, strings, comments and calls. `followScroll()` keeps that copy and the line numbers aligned.
The code uses text nodes so text resembling HTML stays visible as text. Highlighting is cosmetic and does not grade the program.

**Try it.** Delete the function, run the empty editor, then press Reset. Run again and check which row passes.

## 5. Understand what the worker tests

[public/worker.php](../public/worker.php) sends [includes/runner.worker.js](../includes/runner.worker.js) to the browser with a policy that restricts network access.
The browser runs the student code in a background thread. PHP never executes that JavaScript.

- `self.onmessage` receives the request from the editor.
- The small `output` object collects `console.log` messages. It limits how many messages and characters are displayed.
- `new Function` builds a function from the submitted text. The extra line `return add;` gives the test loop the student's function to call.
- `tests.map` runs each example through the function. The comparison `actual === expected` checks both value and type.
- `self.postMessage` returns results and logs to the editor. A `try/catch` reports syntax and runtime errors.
- The timer in the **main page** can still stop the worker after two seconds if a loop never ends.

For the first lesson, replace line 3 with `return a + b;`. Here is the full solution.

```js
function add(a, b) {
  return a + b;
}
console.log(add(2, 3));
```

When the function runs, `a` is 2 and `b` is 3. The expression produces 5, `return` gives 5 back to the caller, and `console.log` prints it. The tests also call the function with other inputs.

**Try it.** Replace the return statement with `console.log(a + b);`. The console prints numbers, but the tests see `undefined`. Without a return statement the function gives the caller no numeric answer.

## 6. Award points and unlock the next lesson

[public/js/progress.js](../public/js/progress.js) stores each draft in `sessionStorage` with its lesson ID. This is why the same tab remembers edits after a refresh.

After every test passes, `saveCompletion()` sends a POST to the current lesson URL.
The request includes the session's CSRF token so PHP can reject submissions without a matching token.
The body contains no solution code or client-selected XP amount.

[includes/progress.php](../includes/progress.php) checks the lesson order on the server.
The lessons use consecutive IDs starting at 1. The highest completed ID is also the number of completed lessons.

```php
$completed = max($completed, $id);
$xp = $completed * $reward;
```

For example, finishing lesson 1 twice still gives `max(1, 1) = 1`, worth 10 XP. Lesson 2 brings that to 20.
PHP returns the count and score as JSON. `displayProgress()` updates the score, menu and Next lesson link.

**Try it.** Pass lesson 1, reload, and pass it again. In a fresh private browsing session, open lesson 2 directly. You should get a locked lesson message.

**For the report.** Browser-side tests can be falsified. The server checks lesson order and repeat credit, but cannot prove that the code passed. The Web Worker keeps the page responsive and is not a complete security sandbox. Avoid running untrusted shared code. PHP sessions are temporary. Account-based progress will require a database and a unique completion per user and lesson.
