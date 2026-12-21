// Settings page: shared validation for the three forms, a check that the
// typed username matches before the account is deleted, and show/hide buttons
// for the password fields.
import { attachValidation } from "../validate.js";

const { username } = JSON.parse(document.getElementById("page-data").textContent);

attachValidation(document.querySelector("#email-form"), {
    email: "email",
    email_password: "password_current",
});

attachValidation(document.querySelector("#password-form"), {
    current_password: "password_current",
    new_password: "password_new",
    new_password_confirm: "password_confirm",
});

attachValidation(document.querySelector("#delete-form"), {
    confirm_username: "confirm_username",
});

// 1. The rule for confirm_username only says "required". The username itself
//    is only known here, so the match is checked in this file. The server
//    checks it again.
const deleteForm = document.querySelector("#delete-form");
const confirmInput = document.querySelector("#confirm_username");
const confirmError = document.querySelector("#confirm_username-error");

deleteForm.addEventListener("submit", (event) => {
    if (confirmInput.value.trim() !== username) {
        event.preventDefault();
        confirmError.textContent = "Type your username to confirm.";
        confirmInput.setAttribute("aria-invalid", "true");
        confirmInput.focus();
    }
});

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

// 3. After a server-side error, jump to the first field that has one. The
//    three forms are far apart, so the error may be off screen otherwise.
const firstInvalid = document.querySelector('[aria-invalid="true"]');
if (firstInvalid) {
    firstInvalid.focus();
}
