// Log in page: shared validation, focus on the server's error message,
// and a show/hide button for the password.
import { attachValidation } from "../validate.js";

attachValidation(document.querySelector("#login-form"), {
    email: "email",
    password: "password_current",
});

// After a failed login the server prints one message at the top of the form.
// Moving focus there makes screen readers read it straight away.
const formError = document.querySelector("#login-error");
if (formError && formError.textContent.trim() !== "") {
    formError.focus();
}

// Show/hide password. aria-pressed tells screen readers whether it is on.
for (const button of document.querySelectorAll(".password-toggle")) {
    const input = document.getElementById(button.getAttribute("aria-controls"));
    button.hidden = false;
    button.addEventListener("click", () => {
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        button.setAttribute("aria-pressed", String(show));
    });
}
