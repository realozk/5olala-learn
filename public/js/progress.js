// A draft stays in this browser tab. The server only receives a completion.
const draftKey = "5olala-lesson-" + lesson.id;
try {
    editor.value = sessionStorage.getItem(draftKey) ?? editor.defaultValue;
    drawCode();
} catch {
    // The page still works when the browser blocks storage.
}
function saveDraft() {
    try {
        sessionStorage.setItem(draftKey, editor.value);
    } catch {
        // An unavailable or full storage area should not prevent running code.
    }
}
editor.addEventListener("input", saveDraft);
reset.addEventListener("click", saveDraft);

function displayProgress(completed, xp) {
    document.querySelector("#xp span").textContent = xp + " XP";
    for (const locked of document.querySelectorAll("nav span[data-id]")) {
        const number = Number(locked.dataset.id);
        if (number <= completed + 1) {
            const link = document.createElement("a");
            link.href = "lesson.php?id=" + number;
            link.textContent = locked.textContent;
            locked.replaceWith(link);
        }
    }
    if (completed < lesson.id) return;

    document.querySelector("#reward").textContent = "Completed";
    const last = lesson.id === lesson.total;
    const next = document.querySelector("#next");
    next.removeAttribute("aria-disabled");
    next.href = "lesson.php?id=" + (last ? 1 : lesson.id + 1);
    next.querySelector("use").setAttribute("href", "assets/icons.svg#arrow");
    next.querySelector("span").textContent = last ? "Review lessons" : "Next lesson";
}

async function saveCompletion() {
    run.disabled = true;
    editor.readOnly = true;
    reset.disabled = true;
    try {
        const response = await fetch("lesson.php?id=" + lesson.id, {
            method: "POST",
            body: new URLSearchParams({ csrf: lesson.csrf })
        });
        if (!response.ok) throw new Error("Save failed");
        const progress = await response.json();
        displayProgress(progress.completed, progress.xp);
        statusLine.textContent += lesson.id === lesson.total ? " All lessons complete!" : " Next lesson unlocked.";
    } catch {
        reportError("Tests passed, but progress could not be saved. Reload and run again.");
    } finally {
        editor.readOnly = false;
        reset.disabled = false;
        run.disabled = false;
    }
}

displayProgress(lesson.completed, lesson.xp);
