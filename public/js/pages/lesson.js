// Lesson page entry module: reads #page-data, wires the lesson dropdown and all three lesson types.
import { initCodeEditor } from "../lesson/editor.js";

const dataElement = document.getElementById("page-data");
const lesson = dataElement ? JSON.parse(dataElement.textContent) : null;

if (lesson) {
    const reward = document.querySelector("#reward");
    const nextLink = document.querySelector("#next");
    const xpBadge = document.querySelector("#xp span");
    const menu = document.querySelector(".lessons");

    function unlockNext(nextLessonId) {
        if (reward) {
            reward.textContent = "Completed";
        }
        if (!nextLink) return;

        nextLink.removeAttribute("aria-disabled");
        nextLink.removeAttribute("role");
        nextLink.querySelector("use").setAttribute("href", "assets/icons.svg#arrow");

        if (nextLessonId !== null) {
            nextLink.href = "lesson.php?id=" + nextLessonId;
            nextLink.querySelector("span").textContent = "Next lesson";

            // Unlock the next lesson inside the dropdown menu without reloading.
            const locked = document.querySelector(`.lessons .lesson-locked[data-id="${nextLessonId}"]`);
            if (locked) {
                const title = locked.querySelector("span")?.textContent ?? "";
                const link = document.createElement("a");
                link.href = "lesson.php?id=" + nextLessonId;
                const label = document.createElement("span");
                label.textContent = title;
                link.append(label);
                locked.replaceWith(link);
            }
        } else {
            nextLink.href = "course.php?id=" + lesson.course_id;
            nextLink.querySelector("span").textContent = "Back to course";
        }
    }

    function applyCompletion(data) {
        if (xpBadge && typeof data.xp_total === "number") {
            xpBadge.textContent = data.xp_total + " XP";
        }
        unlockNext(data.next_lesson_id ?? lesson.next_lesson_id);
    }

    async function postCompletion(extraFields = {}) {
        const body = new URLSearchParams({
            csrf: lesson.csrf,
            lesson_id: String(lesson.id),
            ...extraFields,
        });
        const response = await fetch("api/complete.php", {
            method: "POST",
            body,
        });
        let data;
        try {
            data = await response.json();
        } catch {
            return { ok: false, error: "Could not save progress. Reload the page and try again." };
        }
        return data;
    }

    if (lesson.completed) {
        unlockNext(lesson.next_lesson_id);
    }

    // 1. Code lesson
    const codeWorkspace = lesson.type === "code"
        ? initCodeEditor(lesson, {
            async onPass(statusLine) {
                const data = await postCompletion();
                if (!data.ok) {
                    statusLine.className = "fail";
                    statusLine.textContent = data.error || "Tests passed, but progress could not be saved.";
                    return;
                }

                applyCompletion(data);
                const xpText = data.xp_gained > 0 ? " +" + data.xp_gained + " XP." : "";
                const nextText = data.next_lesson_id !== null
                    ? " Next lesson unlocked."
                    : " Course complete!";
                statusLine.className = "pass";
                statusLine.textContent += xpText + nextText;
            },
        })
        : null;

    // 2. Quiz lesson
    const quizForm = document.querySelector("#quiz-form");
    if (quizForm) {
        const quizError = document.querySelector("#quiz-error");
        const statusLine = document.querySelector("#status");
        const submitButton = document.querySelector("#quiz-submit");

        // Clear the error message as soon as the student picks a different option.
        quizForm.addEventListener("change", () => {
            quizError.textContent = "";
        });

        quizForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            quizError.textContent = "";

            const chosen = quizForm.querySelector('input[name="answer"]:checked');
            if (!chosen) {
                quizError.textContent = "Choose an answer before submitting.";
                quizError.focus();
                return;
            }

            submitButton.disabled = true;
            try {
                const data = await postCompletion({ answer: chosen.value });
                if (!data.ok) {
                    quizError.textContent = data.error || "That answer is not right. Try again.";
                    quizError.focus();
                    return;
                }

                applyCompletion(data);
                const xpText = data.xp_gained > 0 ? " (+" + data.xp_gained + " XP)" : "";
                statusLine.textContent = (data.explain || "Correct!") + xpText;
            } catch {
                quizError.textContent = "Could not check your answer. Reload the page and try again.";
                quizError.focus();
            } finally {
                submitButton.disabled = false;
            }
        });
    }

    // 3. Reading lesson
    const readingForm = document.querySelector("#reading-form");
    if (readingForm) {
        const statusLine = document.querySelector("#status");
        const markButton = document.querySelector("#mark-read");

        readingForm.addEventListener("submit", async (event) => {
            event.preventDefault();
            if (markButton.disabled) return;

            markButton.disabled = true;
            statusLine.className = "";
            statusLine.textContent = "Saving…";

            try {
                const data = await postCompletion();
                if (!data.ok) {
                    markButton.disabled = false;
                    statusLine.className = "fail";
                    statusLine.textContent = data.error || "Could not mark this lesson as read.";
                    return;
                }

                applyCompletion(data);
                markButton.textContent = "Marked as read";
                statusLine.className = "pass";
                statusLine.textContent = data.xp_gained > 0
                    ? "Marked as read (+" + data.xp_gained + " XP)."
                    : "Marked as read.";
            } catch {
                markButton.disabled = false;
                statusLine.className = "fail";
                statusLine.textContent = "Could not save progress. Reload the page and try again.";
            }
        });
    }

    // Close the lesson-list menu when clicking outside it or pressing Escape.
    if (menu) {
        document.addEventListener("click", (event) => {
            if (!menu.contains(event.target)) {
                menu.open = false;
            }
        });
    }

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;
        if (menu && menu.open) {
            menu.open = false;
            menu.querySelector("summary").focus();
        } else if (codeWorkspace && codeWorkspace.isExpanded()) {
            codeWorkspace.collapseWorkspace();
        }
    });
}
