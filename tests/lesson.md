# Lesson page test record

These checks ran against the local PHP server in headless Chrome. Start a fresh private session for scoring and access tests. Repeat the checks after changes and keep your own screenshots for the coursework report.

| Action | Expected result | Observed |
| --- | --- | --- |
| Open a missing lesson or a nonnumeric ID | HTTP 404 | Passed |
| Open lesson 2 before passing lesson 1 | HTTP 403 | Passed |
| POST an incorrect CSRF token to lesson 1 | HTTP 403, lesson 2 stays locked | Passed |
| Open Hint, expand the workspace and press Escape | Hint opens, Escape restores the layout | Passed |
| Press Tab inside the editor | Focus moves to Run code | Passed |
| Run the starter code | 1 of 3 tests passes | Passed |
| Only print a number without returning it | 0 of 3 passes, Console shows the printed number | Passed |
| Run blank input, incomplete syntax and a thrown error | Visible error for each case | Passed |
| Run an endless loop, then correct it | Stops after two seconds, next run works | Passed |
| Return the sum and use the keyboard shortcut | 3 of 3 pass, 10 XP, lesson 2 unlocks | Passed |
| Print text containing HTML tags | Console displays plain text | Passed |
| Reset and undo, then reload | Draft restored in the current tab | Passed |
| Pass lesson 1 again | Score stays at 10 XP, lesson 3 stays locked | Passed |
| Complete multiplication and average | 30 XP, Review lessons link | Passed |
| Inspect the completion POST body | Only the CSRF token is sent | Passed |
| Check page widths 320, 375, 768, 951, 1280 and 1440 pixels | No horizontal page overflow | Passed |

Before final submission, add browser and device details, screenshot references and fixes. Check the rendered HTML and CSS with validators and test keyboard and screen reader use across all ten pages.
