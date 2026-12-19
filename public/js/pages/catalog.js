
const filterForm = document.querySelector("#catalog-filter-form");
const searchInput = document.querySelector("#catalog-search");
const levelSelect = document.querySelector("#catalog-level");
const topicSelect = document.querySelector("#catalog-topic");
const applyButton = document.querySelector("#catalog-apply");
const clearLink = document.querySelector("#catalog-clear");
const countLine = document.querySelector("#catalog-count");
const courseList = document.querySelector(".catalog-course-list");

if (
    filterForm &&
    searchInput &&
    levelSelect &&
    topicSelect &&
    applyButton &&
    clearLink &&
    countLine &&
    courseList
) {
    const courseCards = Array.from(courseList.querySelectorAll(".card"));

    // Hide the submit button when JavaScript is available.
    applyButton.hidden = true;

    function filterCourses() {
        const search = searchInput.value.trim().toLowerCase();
        const level = levelSelect.value;
        const topic = topicSelect.value;

        let visibleCount = 0;

        courseCards.forEach((card) => {
            const matchesSearch = card.dataset.search.includes(search);
            const matchesLevel =
                level === "" || card.dataset.level === level;
            const matchesTopic =
                topic === "" || card.dataset.topic === topic;

            const matches =
                matchesSearch && matchesLevel && matchesTopic;

            card.hidden = !matches;

            if (matches) {
                visibleCount++;
            }
        });

        countLine.textContent =
            `${visibleCount} ${visibleCount === 1 ? "course" : "courses"} found`;

        updateEmptyState(visibleCount);
        updateUrl(searchInput.value.trim(), level, topic);
    }

    function updateEmptyState(visibleCount) {
        let emptyMessage = document.querySelector("#catalog-empty");

        if (visibleCount === 0) {
            if (!emptyMessage) {
                emptyMessage = document.createElement("div");
                emptyMessage.id = "catalog-empty";
                emptyMessage.className = "empty";

                const message = document.createElement("p");
                message.textContent = "No courses match these filters.";

                emptyMessage.append(message);
                courseList.after(emptyMessage);
            }

            // Keep only the message, without another Clear filters link.
            emptyMessage.querySelector("a")?.remove();
        } else if (emptyMessage) {
            emptyMessage.remove();
        }
    }

    function updateUrl(search, level, topic) {
        const params = new URLSearchParams();

        if (search !== "") params.set("search", search);
        if (level !== "") params.set("level", level);
        if (topic !== "") params.set("topic", topic);

        const query = params.toString();
        const newUrl = query
            ? `${window.location.pathname}?${query}`
            : window.location.pathname;

        window.history.replaceState({}, "", newUrl);
    }

    searchInput.addEventListener("input", filterCourses);
    levelSelect.addEventListener("change", filterCourses);
    topicSelect.addEventListener("change", filterCourses);

    clearLink.addEventListener("click", (event) => {
        event.preventDefault();

        filterForm.reset();
        filterCourses();
        searchInput.focus();
    });

    // Show the correct empty state on initial load.
    filterCourses();
}
