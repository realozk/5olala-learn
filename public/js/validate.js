// Shared form validation (CONTRACT section 8).
// Uses the same rules.json as includes/validate.php, so the browser and the
// server show the same messages. The server always checks again: this file is
// only there so people see mistakes sooner.

// Load the rules once, before any page module runs (top-level await).
// If the file cannot be loaded, forms simply submit and the server validates.
let rules = null;
try {
    const response = await fetch(new URL("./rules.json", import.meta.url));
    if (response.ok) {
        rules = await response.json();
    }
} catch {
    rules = null;
}

// Rough email check. The server uses PHP's FILTER_VALIDATE_EMAIL, which is
// stricter; if it disagrees, the server shows the same message after submit.
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// fieldRules maps input names to rule names, e.g. { password: "password_new" }.
export function attachValidation(form, fieldRules) {
    if (!form || rules === null) {
        return;
    }
    const names = Object.keys(fieldRules);

    function inputFor(name) {
        return form.elements.namedItem(name);
    }

    function valueOf(name) {
        const input = inputFor(name);
        const rule = rules[fieldRules[name]];
        const value = input ? input.value : "";
        return rule.trim === false ? value : value.trim(); // passwords keep their spaces
    }

    // Returns the error message for one field, or "" when it is valid.
    function check(name) {
        const rule = rules[fieldRules[name]];
        const value = valueOf(name);
        if (value === "") {
            return rule.required ? rule.message : "";
        }
        const length = [...value].length; // characters, like mb_strlen in PHP
        const failed =
            (rule.min !== undefined && length < rule.min) ||
            (rule.max !== undefined && length > rule.max) ||
            (rule.pattern !== undefined && !new RegExp(rule.pattern, "u").test(value)) ||
            (rule.patterns ?? []).some((pattern) => !new RegExp(pattern, "u").test(value)) ||
            (rule.type === "email" && !emailPattern.test(value)) ||
            (rule.oneOf !== undefined && !rule.oneOf.includes(value)) ||
            (rule.matches !== undefined && value !== valueOf(nameWithRule(rule.matches)));
        return failed ? rule.message ?? "" : "";
    }

    // "matches": "password_new" points at whichever field uses that rule.
    function nameWithRule(ruleName) {
        return names.find((name) => fieldRules[name] === ruleName);
    }

    function show(name, message) {
        const input = inputFor(name);
        const errorBox = document.getElementById(`${input.id}-error`);
        if (errorBox) {
            errorBox.textContent = message;
        }
        if (message) {
            input.setAttribute("aria-invalid", "true");
        } else {
            input.removeAttribute("aria-invalid");
        }
    }

    function isInvalid(name) {
        return inputFor(name).getAttribute("aria-invalid") === "true";
    }

    form.addEventListener("submit", (event) => {
        let firstInvalid = null;
        for (const name of names) {
            const message = check(name);
            show(name, message);
            if (message && firstInvalid === null) {
                firstInvalid = inputFor(name);
            }
        }
        if (firstInvalid !== null) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });

    for (const name of names) {
        const input = inputFor(name);
        if (!input) {
            continue;
        }
        // After a field has shown an error, check it again when focus leaves it...
        input.addEventListener("blur", () => {
            if (isInvalid(name)) {
                show(name, check(name));
            }
        });
        // ...and clear the error as soon as the value becomes valid.
        input.addEventListener("input", () => {
            if (isInvalid(name) && check(name) === "") {
                show(name, "");
            }
        });
    }
}
