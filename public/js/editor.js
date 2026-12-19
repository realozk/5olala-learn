// 1. Match the controls in lesson.php by their IDs.
const editor = document.querySelector("#code");
const lines = document.querySelector("#lines");
const run = document.querySelector("#run");
const reset = document.querySelector("#reset");
const expand = document.querySelector("#expand");
const statusLine = document.querySelector("#status");
const testsView = document.querySelector("#tests-view");
const consoleView = document.querySelector("#console-view");
const testTable = document.querySelector("#tests");
const rows = [...testTable.tBodies[0].rows];
const consoleOutput = document.querySelector("#console");
const lesson = JSON.parse(document.querySelector("#exercise").textContent);

// 2. Switch between return values (Tests) and printed values (Console).
function showTests(visible) {
    testsView.setAttribute("aria-pressed", String(visible));
    consoleView.setAttribute("aria-pressed", String(!visible));
    testTable.hidden = !visible;
    consoleOutput.hidden = visible;
}
testsView.addEventListener("click", () => showTests(true));
consoleView.addEventListener("click", () => showTests(false));

function clearResults() {
    statusLine.textContent = "";
    statusLine.className = "";
    consoleOutput.textContent = "Run your code to see console.log output.";
    for (const row of rows) {
        row.className = "";
        row.querySelector(".actual").textContent = "";
    }
}

function reportError(message) {
    statusLine.className = "fail";
    statusLine.textContent = message;
    editor.focus();
}

function showResults({ results, logs, error }) {
    consoleOutput.textContent = logs.join("\n") || "No console output.";
    if (error) {
        reportError(error);
        return;
    }

    let passed = 0;
    results.forEach((result, index) => {
        const row = rows[index];
        row.className = result.passed ? "pass" : "fail";
        row.querySelector(".actual").textContent = result.passed ? "Passed" : "Got " + result.actual;
        if (result.passed) passed++;
    });

    statusLine.textContent = passed + " of " + rows.length + " tests passed.";
    if (passed === rows.length) {
        statusLine.className = "pass";
        saveCompletion();
    }
}

// 3. Each run gets a fresh worker. A running loop cannot block our timer.
function runCode() {
    if (run.disabled) return;
    clearResults();
    showTests(true);
    if (!editor.value.trim()) {
        reportError("Enter your function before running the tests.");
        return;
    }

    const worker = new Worker("worker.php");
    run.disabled = true;
    reset.disabled = true;
    editor.readOnly = true;
    statusLine.textContent = "Running tests…";

    function stop() {
        clearTimeout(timer);
        worker.terminate();
        editor.readOnly = false;
        reset.disabled = false;
        run.disabled = false;
    }

    const timer = setTimeout(() => {
        stop();
        reportError("Stopped after 2 seconds. Check your code for a loop that never ends.");
    }, 2000);

    worker.onmessage = ({ data }) => {
        stop();
        if (!data || !Array.isArray(data.logs) ||
            (!data.error && (!Array.isArray(data.results) || data.results.length !== rows.length))) {
            reportError("The runner received an unexpected result. Check your code.");
            return;
        }
        showResults(data);
    };
    worker.onerror = () => {
        stop();
        reportError("Could not start the runner. Reload the lesson and try again.");
    };
    worker.postMessage({ code: editor.value, name: lesson.name, tests: lesson.tests });
}

run.disabled = false;
run.addEventListener("click", runCode);
editor.addEventListener("keydown", (event) => {
    // Leave Tab alone so keyboard users can move out of the code field.
    if ((event.ctrlKey || event.metaKey) && event.key === "Enter") {
        event.preventDefault();
        runCode();
    }
});

// 4. Restore the original code, with one chance to undo an accidental reset.
let beforeReset = null;
function resetLabel(undo) {
    reset.querySelector("span").textContent = undo ? "Undo" : "Reset";
    reset.title = undo ? "Undo reset" : "Restore starter code";
}
reset.addEventListener("click", () => {
    const previous = editor.value;
    editor.value = beforeReset ?? editor.defaultValue;
    beforeReset = beforeReset === null && previous !== editor.defaultValue ? previous : null;
    resetLabel(beforeReset !== null);
    clearResults();
    drawCode();
    editor.focus();
});

editor.addEventListener("input", () => {
    beforeReset = null;
    resetLabel(false);
    clearResults();
    drawCode();
});

function toggleWorkspace() {
    const expanded = document.body.classList.toggle("expanded");
    expand.setAttribute("aria-pressed", String(expanded));
    expand.title = expanded ? "Restore workspace" : "Expand workspace";
    expand.querySelector("use").setAttribute("href", "assets/icons.svg#" + (expanded ? "shrink" : "expand"));
}
expand.addEventListener("click", toggleWorkspace);
const menu = document.querySelector(".lessons");
document.addEventListener("click", event => {
    if (!menu.contains(event.target)) menu.open = false;
});
document.addEventListener("keydown", event => {
    if (event.key !== "Escape") return;
    if (menu.open) {
        menu.open = false;
        menu.querySelector("summary").focus();
    } else if (document.body.classList.contains("expanded")) {
        toggleWorkspace();
        expand.focus();
    }
});

editor.addEventListener("scroll", followScroll);
clearResults();
drawCode();
