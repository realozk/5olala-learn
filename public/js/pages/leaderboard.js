// Leaderboard page: sort the table by any column. Each header becomes a
// button; aria-sort on the header says which column is sorted and how.
// Without JavaScript the table stays in rank order.

const table = document.querySelector(".board-table");
const status = document.querySelector("#sort-status");

if (table) {
    const body = table.tBodies[0];
    const headers = [...table.querySelectorAll("th[data-sort]")];
    const names = { rank: "rank", name: "learner", xp: "XP", lessons: "lessons" };

    function sortBy(header, direction) {
        const key = header.dataset.sort;
        const isNumber = header.dataset.type === "number";
        const rows = [...body.rows];

        rows.sort((a, b) => {
            const first = a.dataset[key];
            const second = b.dataset[key];
            const order = isNumber ? Number(first) - Number(second) : first.localeCompare(second);
            return direction === "ascending" ? order : -order;
        });
        // appendChild moves an existing row, so the rows keep their content.
        for (const row of rows) {
            body.appendChild(row);
        }

        for (const other of headers) {
            other.removeAttribute("aria-sort");
        }
        header.setAttribute("aria-sort", direction);

        const way = isNumber
            ? (direction === "ascending" ? "lowest first" : "highest first")
            : (direction === "ascending" ? "A to Z" : "Z to A");
        status.textContent = `Sorted by ${names[key]}, ${way}.`;
    }

    for (const header of headers) {
        // Move the header text into a button so it can be reached with Tab.
        const button = document.createElement("button");
        button.type = "button";
        button.className = "sort-button";
        button.textContent = header.textContent;
        header.textContent = "";
        header.appendChild(button);

        button.addEventListener("click", () => {
            const current = header.getAttribute("aria-sort");
            // First click: rank and names go up, XP and lessons start highest first.
            let next = header.dataset.sort === "xp" || header.dataset.sort === "lessons" ? "descending" : "ascending";
            if (current === "ascending") {
                next = "descending";
            } else if (current === "descending") {
                next = "ascending";
            }
            sortBy(header, next);
        });
    }
}
