// Dashboard page: filter the course cards by progress. Without JavaScript the
// buttons stay hidden and every course is simply listed.

const group = document.querySelector(".course-filter");
const items = [...document.querySelectorAll(".course-item")];

if (group && items.length > 0) {
    const buttons = [...group.querySelectorAll("button")];
    const status = document.querySelector("#course-status");
    const emptyNote = document.querySelector("#course-empty");

    function applyFilter(filter) {
        let shown = 0;
        for (const item of items) {
            const visible = filter === "all" || item.dataset.state === filter;
            item.hidden = !visible;
            if (visible) {
                shown++;
            }
        }
        for (const button of buttons) {
            button.setAttribute("aria-pressed", String(button.dataset.filter === filter));
        }
        emptyNote.hidden = shown > 0;
        // Screen readers hear how many courses are showing now.
        status.textContent = `Showing ${shown} of ${items.length} courses.`;
    }

    for (const button of buttons) {
        button.addEventListener("click", () => applyFilter(button.dataset.filter));
    }
    group.hidden = false;
}

// On a narrow screen the calendar scrolls sideways. Start at the right end,
// where the newest days are.
const calendarBox = document.querySelector(".calendar")?.closest(".scroll");
if (calendarBox) {
    calendarBox.scrollLeft = calendarBox.scrollWidth;
}
