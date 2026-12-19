// Help page interactions: FAQ live search, Expand/Collapse all, message length counter
// and client-side contact form validation (CONTRACT section 8).

const controls = document.querySelector("#faq-controls");
const searchInput = document.querySelector("#faq-search");
const countLine = document.querySelector("#faq-count");
const toggleAllButton = document.querySelector("#faq-toggle-all");
const emptyState = document.querySelector("#faq-empty");
const faqGroups = [...document.querySelectorAll(".faq-group")];
const faqItems = [...document.querySelectorAll(".faq-item")];

// 1. Reveal JS-powered FAQ search and Expand/Collapse all controls.
if (controls && faqItems.length > 0) {
    controls.hidden = false;

    function visibleItems() {
        return faqItems.filter((item) => !item.hidden);
    }

    function syncToggleLabel() {
        const visible = visibleItems();
        const allOpen = visible.length > 0 && visible.every((item) => item.open);
        toggleAllButton.textContent = allOpen ? "Collapse all" : "Expand all";
        toggleAllButton.setAttribute("aria-expanded", String(allOpen));
        toggleAllButton.disabled = visible.length === 0;
    }

    function filterFaq() {
        const query = searchInput.value.trim().toLowerCase();
        let shown = 0;

        for (const group of faqGroups) {
            const items = [...group.querySelectorAll(".faq-item")];
            let groupMatches = 0;
            for (const item of items) {
                const text = item.textContent.toLowerCase();
                const matches = query === "" || text.includes(query);
                item.hidden = !matches;
                if (matches) {
                    groupMatches++;
                    shown++;
                }
            }
            group.hidden = groupMatches === 0;
        }

        const word = faqItems.length === 1 ? "question" : "questions";
        countLine.textContent = shown + " of " + faqItems.length + " " + word;
        emptyState.hidden = shown > 0;
        syncToggleLabel();
    }

    searchInput.addEventListener("input", filterFaq);

    toggleAllButton.addEventListener("click", () => {
        const visible = visibleItems();
        const shouldOpen = !visible.every((item) => item.open);
        for (const item of visible) {
            item.open = shouldOpen;
        }
        syncToggleLabel();
    });

    for (const item of faqItems) {
        item.addEventListener("toggle", syncToggleLabel);
    }

    syncToggleLabel();
}

// 2. Live character count for the contact message textarea.
const messageField = document.querySelector("#message");
const messageCount = document.querySelector("#message-count");
if (messageField && messageCount) {
    const updateCount = () => {
        messageCount.textContent = String(messageField.value.length);
    };
    messageField.addEventListener("input", updateCount);
    updateCount();
}

// 3. Attach shared validation from Mazen's ../validate.js once available,
//    with a fallback using the exact CONTRACT section 8 rules so the form works now.
const contactForm = document.querySelector("#contact-form");
if (contactForm) {
    const fieldRules = {
        name: "name",
        email: "email",
        contact_topic: "contact_topic",
        message: "message",
    };

    import("../validate.js")
        .then(({ attachValidation }) => {
            attachValidation(contactForm, fieldRules);
        })
        .catch(() => {
            attachFallbackValidation(contactForm);
        });
}

function attachFallbackValidation(form) {
    const allowedTopics = new Set(["bug", "content", "account", "other"]);
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function checkField(field) {
        const value = field.value.trim();
        switch (field.name) {
            case "name":
                return value.length >= 2 && value.length <= 60
                    ? ""
                    : "Enter your name (2–60 characters).";
            case "email":
                return value.length > 0 && value.length <= 254 && emailPattern.test(value)
                    ? ""
                    : "Enter an email address like name@example.com.";
            case "contact_topic":
                return allowedTopics.has(value) ? "" : "Choose a topic.";
            case "message":
                return value.length >= 20 && value.length <= 2000
                    ? ""
                    : "Write at least 20 characters (at most 2000).";
            default:
                return "";
        }
    }

    function showError(field, message) {
        const errorBox = document.getElementById(field.id + "-error");
        if (errorBox) errorBox.textContent = message;
        if (message) {
            field.setAttribute("aria-invalid", "true");
        } else {
            field.removeAttribute("aria-invalid");
        }
    }

    const fields = ["name", "email", "contact_topic", "message"]
        .map((name) => form.elements.namedItem(name))
        .filter(Boolean);

    for (const field of fields) {
        // Re-check on blur once a field has shown an error, and clear as soon as valid.
        field.addEventListener("blur", () => {
            if (field.getAttribute("aria-invalid") === "true") {
                showError(field, checkField(field));
            }
        });
        field.addEventListener("input", () => {
            if (field.getAttribute("aria-invalid") === "true" && checkField(field) === "") {
                showError(field, "");
            }
        });
    }

    form.addEventListener("submit", (event) => {
        let firstInvalid = null;
        for (const field of fields) {
            const message = checkField(field);
            showError(field, message);
            if (message && !firstInvalid) {
                firstInvalid = field;
            }
        }
        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });
}
