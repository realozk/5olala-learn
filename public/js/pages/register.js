// Register page: shared validation, a live password checklist and
// show/hide buttons for the two password fields.
import { attachValidation } from "../validate.js";

const form = document.querySelector("#register-form");

attachValidation(form, {
    username: "username",
    email: "email",
    password: "password_new",
    password_confirm: "password_confirm",
});

// 1. Password checklist. Each line says "Done" or "Not yet" in words, so the
//    state is never shown by colour alone.
const password = document.querySelector("#password");
const statusLine = document.querySelector("#password-status");
const checks = {
    length: (value) => [...value].length >= 8 && [...value].length <= 72,
    letter: (value) => /[A-Za-z]/.test(value),
    digit: (value) => /[0-9]/.test(value),
};
const items = [...document.querySelectorAll(".password-checklist li")];

// Add a state word in front of each line (only with JavaScript; without it
// the list is a plain list of requirements).
for (const item of items) {
    const state = document.createElement("span");
    state.className = "check-state";
    item.prepend(state, " ");
}

let lastMetCount = -1;
function updateChecklist() {
    let metCount = 0;
    for (const item of items) {
        const met = checks[item.dataset.check](password.value);
        item.classList.toggle("is-met", met);
        item.querySelector(".check-state").textContent = met ? "Done:" : "Not yet:";
        if (met) {
            metCount++;
        }
    }
    // Screen readers hear a short summary, and only when the count changes.
    if (metCount !== lastMetCount && password.value !== "") {
        statusLine.textContent = `${metCount} of ${items.length} password rules met.`;
    }
    lastMetCount = metCount;
}

password.addEventListener("input", updateChecklist);
updateChecklist();

// 2. Show/hide password. aria-pressed tells screen readers whether it is on.
for (const button of document.querySelectorAll(".password-toggle")) {
    const input = document.getElementById(button.getAttribute("aria-controls"));
    button.hidden = false;
    button.addEventListener("click", () => {
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        button.setAttribute("aria-pressed", String(show));
    });
}
