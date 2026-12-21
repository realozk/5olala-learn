// Course page: a button that hides the lessons you already finished, so the
// ones left stand out. Without JavaScript the button stays hidden and every
// lesson is listed.

const button = document.querySelector("#hide-done");
const status = document.querySelector("#outline-status");
const items = [...document.querySelectorAll(".lesson-item")];
const doneCount = items.filter((item) => item.dataset.done === "true").length;

// Only useful when something is finished and something is left.
if (button && doneCount > 0 && doneCount < items.length) {
    button.hidden = false;

    button.addEventListener("click", () => {
        const hide = button.getAttribute("aria-pressed") !== "true";
        button.setAttribute("aria-pressed", String(hide));

        for (const item of items) {
            item.hidden = hide && item.dataset.done === "true";
        }

        // A chapter with nothing left says so instead of showing an empty list.
        for (const chapter of document.querySelectorAll(".chapter")) {
            const left = chapter.querySelectorAll('.lesson-item[data-done="false"]').length;
            chapter.querySelector(".lesson-list").hidden = hide && left === 0;
            chapter.querySelector(".chapter-done").hidden = !(hide && left === 0);
        }

        // Screen readers hear what changed.
        const left = items.length - doneCount;
        const lessons = (count) => (count === 1 ? "1 lesson" : `${count} lessons`);
        status.textContent = hide
            ? `Showing ${lessons(left)} left. ${lessons(doneCount)} finished and hidden.`
            : `Showing all ${lessons(items.length)}.`;
    });
}
