
const codeEditor = document.querySelector("#demo-code");
const runButton = document.querySelector("#demo-run");
const statusLine = document.querySelector("#demo-status");

if (codeEditor && runButton && statusLine) {
    runButton.addEventListener("click", () => {
        const code = codeEditor.value;

        statusLine.textContent = "Running tests...";
        runButton.disabled = true;

        // Create a new worker for every run so timed-out code cannot affect the next run.
        const worker = new Worker("worker.php");

        const timeoutId = setTimeout(() => {
            worker.terminate();
            statusLine.textContent = "Time limit exceeded. Your code took more than 2 seconds.";
            runButton.disabled = false;
        }, 2000);

        worker.onmessage = (event) => {
            clearTimeout(timeoutId);
            worker.terminate();
            runButton.disabled = false;

            const data = event.data;

            if (data.error) {
                statusLine.textContent = data.error;
                return;
            }

            const passedCount = data.results.filter(
                (result) => result.passed
            ).length;

            statusLine.textContent =
                `${passedCount} of ${data.results.length} tests passed`;
        };

        worker.onerror = () => {
            clearTimeout(timeoutId);
            worker.terminate();
            runButton.disabled = false;
            statusLine.textContent = "Something went wrong while running your code.";
        };

        worker.postMessage({
            code: code,
            function: "add",
            tests: [
                { args: [2, 3], expect: 5 },
                { args: [-1, 1], expect: 0 }
            ]
        });
    });
}
