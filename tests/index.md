# Home page test record

These checks were performed against the local PHP server in Firefox on Windows desktop. Responsive layout was checked using browser viewport testing. JavaScript was disabled temporarily to verify that the main page content remained accessible.

| Action | Expected result | Observed |
| --- | --- | --- |
| Open the Home page | Page loads with intro, description and navigation buttons | Passed |
| Open Featured courses | Three course cards are displayed | Passed |
| Inspect course outlines | Each course card displays chapter information, lesson counts and XP | Passed |
| Run the starter JavaScript code | 2 of 2 tests pass | Passed |
| Change the function to return an incorrect result | 0 of 2 tests pass | Passed |
| Run an endless loop | Execution stops after two seconds | Passed |
| Run correct code after timeout | Worker runs successfully again | Passed |
| Open course links | Course page opens | Passed |
| Disable JavaScript | Main page content remains accessible and the fallback message is displayed | Passed |
| Test keyboard navigation using Tab | Focus moves between interactive elements and is visible | Passed |
| Activate a link using Enter | Link opens the expected page | Passed |
| Check responsive layout at 320px | Main content and course cards remain within the viewport without horizontal scrolling | Passed |
| Validate Home HTML using W3C Nu HTML Checker | No HTML errors | Pending — 1 error found (`defer` on module script) |
| Validate `home.css` using W3C CSS Validator | No CSS errors | Passed — 0 errors, 4 warnings |
| Focus the code textarea using Tab | Visible focus indicator appears on the textarea | Passed |
| Focus the Run code button using Tab | Visible focus indicator appears on the button | Passed |