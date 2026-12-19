# Catalog page test record

These checks were performed against the local PHP server in Firefox on Windows desktop. Responsive layout was checked using browser viewport testing. JavaScript was disabled temporarily to verify that the filters work without JavaScript.

| Action | Expected result | Observed |
| --- | --- | --- |
| Open the Catalog page | Page loads with intro, description and navigation | Passed |
| View course cards | Course cards display title, summary, level, topic and lesson count | Passed |
| Search for a course | Only matching courses are displayed | Passed |
| Filter by level | Only courses matching the selected level are displayed | Passed |
| Filter by topic | Only courses matching the selected topic are displayed | Passed |
| Combine search and filters | Only courses matching all selected criteria are displayed | Passed |
| Clear filters | All filters are reset and all courses are displayed | Passed |
| Enter a search query longer than 50 characters | Validation message is displayed | Passed |
| Submit invalid level or topic values | Invalid filter values are ignored safely | Passed |
| Enter an array as the search parameter | Page loads without a PHP error | Passed |
| Disable JavaScript | Search and filters work after submitting the form | Passed |
| Enable JavaScript | Results update without reloading the page | Passed |
| Check the live results count | Number of matching courses is updated | Passed |
| Search for a query with no matching courses | Empty state is displayed | Passed |
| Clear filters from the empty state | Filters reset and course results return | Passed |
| Test keyboard navigation using Tab | Focus moves between interactive elements and is visible | Passed |
| Activate a link using Enter | Link opens the expected page | Passed |
| Focus the search field using Tab | Visible focus indicator appears on the search field | Passed |
| Focus the filter controls using Tab | Visible focus indicator appears on the level and topic controls | Passed |
| Check responsive layout at 320px | Main content, filters and course cards remain within the viewport without horizontal scrolling | Passed |
| Validate Catalog HTML using W3C Nu HTML Checker | No HTML errors | Pending — 1 error found (`defer` on module script) |
| Validate `catalog.css` using W3C CSS Validator | No CSS errors | Passed — 0 errors, 2 warnings |

