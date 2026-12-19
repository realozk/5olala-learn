// This file runs in its own browser thread. It has no document or editor.
self.onmessage = ({ data }) => {
    const { code, name, tests } = data;
    const logs = [];
    const output = {
        log(...values) {
            if (logs.length < 30) {
                logs.push(values.map(String).join(" ").slice(0, 500));
            }
        }
    };

    try {
        // The last line hands the student's function back to our test loop.
        const load = new Function("console", '"use strict";\n' + code + '\nreturn ' + name + ';');
        const solution = load(output);
        if (typeof solution !== "function") {
            throw new Error("Define a function called " + name + ".");
        }

        const results = tests.map(([a, b, expected]) => {
            const actual = solution(a, b);
            return { passed: actual === expected, actual: String(actual).slice(0, 80) };
        });
        self.postMessage({ results, logs });
    } catch (error) {
        self.postMessage({ error: String(error).slice(0, 300), logs });
    }
};
