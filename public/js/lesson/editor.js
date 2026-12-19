// Code editor, Tests/Console tabs, draft saving and Web Worker runner for code lessons.
import { createHighlighter } from "./highlight.js";

export function initCodeEditor(lesson, { onPass }) {
    const editor = document.querySelector("#code");
    if (!editor) return null;

    const lines = document.querySelector("#lines");
    const highlight = document.querySelector("#highlight");
    const run = document.querySelector("#run");
    const reset = document.querySelector("#reset");
    const expand = document.querySelector("#expand");
    const statusLine = document.querySelector("#status");
    const testsView = document.querySelector("#tests-view");
    const consoleView = document.querySelector("#console-view");
    const testTable = document.querySelector("#tests");
    const rows = [...testTable.tBodies[0].rows];
    const consoleOutput = document.querySelector("#console");

    const { drawCode, followScroll } = createHighlighter({ editor, highlight, lines });
    const draftKey = "5olala-lesson-" + lesson.id;

    // 1. Restore any unsaved draft for this lesson in the current browser tab.
    try {
        editor.value = sessionStorage.getItem(draftKey) ?? editor.defaultValue;
    } catch {
        // The editor still works when the browser blocks storage.
    }

    function saveDraft() {
        try {
            sessionStorage.setItem(draftKey, editor.value);
        } catch {
            // Storage failure should not prevent editing or running code.
        }
    }

    // 2. Switch between Test cases and Console output.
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

    function setBusy(busy) {
        run.disabled = busy;
        reset.disabled = busy;
        editor.readOnly = busy;
    }

    async function showResults({ results, logs, error }) {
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
            setBusy(true);
            try {
                await onPass(statusLine);
            } catch {
                reportError("Tests passed, but progress could not be saved. Reload and run again.");
            } finally {
                setBusy(false);
            }
        }
    }

    // 3. Each run gets a fresh Web Worker so an endless loop cannot block the timeout.
    function runCode() {
        if (run.disabled) return;
        clearResults();
        showTests(true);
        if (!editor.value.trim()) {
            reportError("Enter your function before running the tests.");
            return;
        }

        const worker = new Worker("worker.php");
        setBusy(true);
        statusLine.textContent = "Running tests…";

        function stop() {
            clearTimeout(timer);
            worker.terminate();
            setBusy(false);
        }

        const timer = setTimeout(() => {
            stop();
            reportError("Stopped after 2 seconds. Check your code for a loop that never ends.");
        }, 2000);

        worker.onmessage = ({ data }) => {
            stop();
            if (
                !data ||
                !Array.isArray(data.logs) ||
                (!data.error && (!Array.isArray(data.results) || data.results.length !== rows.length))
            ) {
                reportError("The runner received an unexpected result. Check your code.");
                return;
            }
            showResults(data);
        };

        worker.onerror = () => {
            stop();
            reportError("Could not start the runner. Reload the lesson and try again.");
        };

        worker.postMessage({
            code: editor.value,
            function: lesson.function,
            tests: lesson.tests,
        });
    }

    run.disabled = false;
    run.addEventListener("click", runCode);

    editor.addEventListener("keydown", (event) => {
        // Leave Tab alone so keyboard users can move out of the editor.
        if ((event.ctrlKey || event.metaKey) && event.key === "Enter") {
            event.preventDefault();
            runCode();
        }
    });

    // 4. Restore starter code with one chance to undo an accidental reset.
    let beforeReset = null;
    function setResetLabel(undo) {
        reset.querySelector("span").textContent = undo ? "Undo" : "Reset";
        reset.title = undo ? "Undo reset" : "Restore starter code";
    }

    reset.addEventListener("click", () => {
        const previous = editor.value;
        editor.value = beforeReset ?? editor.defaultValue;
        beforeReset = beforeReset === null && previous !== editor.defaultValue ? previous : null;
        setResetLabel(beforeReset !== null);
        clearResults();
        drawCode();
        saveDraft();
        editor.focus();
    });

    editor.addEventListener("input", () => {
        beforeReset = null;
        setResetLabel(false);
        clearResults();
        drawCode();
        saveDraft();
    });

    editor.addEventListener("scroll", followScroll);

    // 5. Expand/restore workspace width.
    function toggleWorkspace() {
        const expanded = document.body.classList.toggle("expanded");
        expand.setAttribute("aria-pressed", String(expanded));
        expand.title = expanded ? "Restore workspace" : "Expand workspace";
        expand.querySelector("use").setAttribute("href", "assets/icons.svg#" + (expanded ? "shrink" : "expand"));
    }

    expand.addEventListener("click", toggleWorkspace);

    clearResults();
    drawCode();

    return {
        isExpanded: () => document.body.classList.contains("expanded"),
        collapseWorkspace() {
            if (document.body.classList.contains("expanded")) {
                toggleWorkspace();
                expand.focus();
            }
        },
    };
}
