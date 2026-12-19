// This file runs in its own browser thread. It has no document or editor.
// Input:  { code, function, tests: [{ args, expect }] }
// Output: { results: [{ passed, actual }], logs } or { error, logs }

function isEqual(actual, expected) {
    // Numbers match within 1e-9 so floating-point arithmetic like 0.1 + 0.2 === 0.3 passes.
    if (typeof actual === "number" && typeof expected === "number") {
        if (Number.isNaN(actual) && Number.isNaN(expected)) return true;
        if (!Number.isFinite(actual) || !Number.isFinite(expected)) {
            return Object.is(actual, expected);
        }
        return Math.abs(actual - expected) <= 1e-9;
    }

    // Arrays and plain objects compare by JSON text.
    if (
        actual !== null && expected !== null &&
        typeof actual === "object" && typeof expected === "object"
    ) {
        try {
            return JSON.stringify(actual) === JSON.stringify(expected);
        } catch {
            return false;
        }
    }

    return Object.is(actual, expected);
}

function formatValue(value) {
    if (typeof value === "string") {
        return JSON.stringify(value).slice(0, 80);
    }
    if (value !== null && typeof value === "object") {
        try {
            return JSON.stringify(value).slice(0, 80);
        } catch {
            return String(value).slice(0, 80);
        }
    }
    return String(value).slice(0, 80);
}

self.onmessage = ({ data }) => {
    const { code, function: fnName, tests } = data;
    const logs = [];
    const output = {
        log(...values) {
            if (logs.length < 30) {
                logs.push(values.map(String).join(" ").slice(0, 500));
            }
        }
    };

    try {
        if (typeof fnName !== "string" || !/^[A-Za-z_$][A-Za-z0-9_$]*$/.test(fnName)) {
            throw new Error("Invalid function name.");
        }

        // The last line hands the student's function back to our test loop.
        const load = new Function("console", '"use strict";\n' + code + "\nreturn " + fnName + ";");
        const solution = load(output);
        if (typeof solution !== "function") {
            throw new Error("Define a function called " + fnName + ".");
        }

        const results = tests.map(({ args, expect }) => {
            const actual = solution(...args);
            return { passed: isEqual(actual, expect), actual: formatValue(actual) };
        });
        self.postMessage({ results, logs });
    } catch (error) {
        self.postMessage({ error: String(error).slice(0, 300), logs });
    }
};
