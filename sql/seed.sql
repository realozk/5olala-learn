-- 5olala Learn seed data (CONTRACT section 5).
-- Import sql/schema.sql first, then import this file.
-- Course, chapter and lesson rows are authored by Omar.
-- Mazen's demo users and sample completions are at the end of the file.
-- Note: JSON strings inside SQL single-quoted literals double their backslashes
-- (\\n and \\") so MySQL/MariaDB unescapes them into valid JSON (\n and \").

SET NAMES utf8mb4;

-- Courses (ids 1-5 match the catalog filters and stub queries)
INSERT INTO courses (id, slug, title, summary, level, topic, position) VALUES
(1, 'javascript-basics',   'JavaScript Basics',   'Values, variables, functions and conditions through short interactive exercises.', 'beginner',     'basics',    1),
(2, 'functions-in-depth',  'Functions in Depth',  'Default parameters, return values and concise arrow functions.',                  'beginner',     'functions', 2),
(3, 'working-with-arrays', 'Working with Arrays', 'Store lists of values, access items by index and transform arrays with loops.',   'beginner',     'arrays',    3),
(4, 'the-dom',             'The DOM',             'Select elements, listen for events and update page text safely.',                 'intermediate', 'dom',       4),
(5, 'async-javascript',    'Async JavaScript',    'Timers, promises and async/await for work that finishes later.',                  'intermediate', 'async',     5);

-- Chapters (JavaScript Basics has 3 chapters; the other four courses have 1 each)
INSERT INTO chapters (id, course_id, title, position) VALUES
(1, 1, 'Values and variables',           1),
(2, 1, 'Functions',                      2),
(3, 1, 'Conditions',                     3),
(4, 2, 'Parameters and arrow functions', 1),
(5, 3, 'Lists and loops',                1),
(6, 4, 'Reading and updating elements',  1),
(7, 5, 'Timers and promises',            1);

-- Lessons: 12 in JavaScript Basics + 10 across the other four courses (22 total)
INSERT INTO lessons (id, chapter_id, position, type, title, intro, hint, xp_reward, data) VALUES

-- Course 1, Chapter 1: Values and variables
(1, 1, 1, 'reading', 'Numbers, strings and booleans',
 'Every JavaScript program works with values. Start with the three types you will use most often.',
 'Strings always need matching quotes around the text, while numbers and booleans do not.',
 10,
 '{"body":["Numbers represent quantities such as 42, -7 or 3.14. You can add, subtract, multiply and divide them directly.","Strings hold text wrapped in single or double quotes, like \\"Sara\\" or ''JavaScript''. Joining two strings with + puts them together.","Booleans have only two values: true and false. Programs use them to answer yes-or-no questions."],"example":"const age = 20;\\nconst name = \\"Sara\\";\\nconst isStudent = true;"}'),

(2, 1, 2, 'reading', 'Variables with const and let',
 'A variable gives a value a clear name so you can read or reuse it later.',
 'Start with const by default, and switch to let only when a variable needs a new value later.',
 10,
 '{"body":["Use const when the variable should always point to the same value. Trying to reassign a const variable causes an error, which helps catch mistakes early.","Use let when a value needs to change over time, such as a counter or a running total. Avoid the older var keyword in modern JavaScript."],"example":"const course = \\"JavaScript Basics\\";\\nlet score = 0;\\nscore = score + 10;"}'),

(3, 1, 3, 'quiz', 'Check your types',
 'Test how well you can tell numbers and strings apart.',
 'Look closely at the quotes around 42.',
 10,
 '{"question":"What does typeof \\"42\\" return in JavaScript?","options":["\\"number\\"","\\"string\\"","\\"text\\""],"answer":1,"explain":"Anything wrapped in quotes is a string, even if the characters inside look like digits."}'),

(4, 1, 4, 'code', 'Greeting message',
 'Functions can build and return strings using the + operator.',
 'Join the three pieces with +: "Hello, " + name + "!".',
 10,
 '{"function":"greet","params":["name"],"starter":"function greet(name) {\\n  // Return \\"Hello, \\" followed by name and \\"!\\"\\n  return \\"\\";\\n}","tests":[{"args":["Sara"],"expect":"Hello, Sara!"},{"args":["Omar"],"expect":"Hello, Omar!"},{"args":["world"],"expect":"Hello, world!"}]}'),

-- Course 1, Chapter 2: Functions
(5, 2, 1, 'reading', 'Defining and calling functions',
 'A function packages a small task under one name so you can call it with different inputs.',
 'A function only runs when you call it with parentheses, such as doubleNumber(4).',
 10,
 '{"body":["Write function followed by a name, a list of parameters in parentheses and a block of code in curly braces. Parameters act like local variables filled in when the function is called.","Use the return statement to hand an answer back to the caller. Once return runs, the function stops immediately.","Using console.log prints a value for debugging, but it does not return a value to the caller."],"example":"function square(n) {\\n  return n * n;\\n}\\n\\nconst area = square(5); // 25"}'),

(6, 2, 2, 'code', 'Double a number',
 'Write a small function that takes one number and returns twice its value.',
 'Multiply the parameter n by 2 and return the result.',
 10,
 '{"function":"doubleNumber","params":["n"],"starter":"function doubleNumber(n) {\\n  // Return n multiplied by 2\\n  return 0;\\n}","tests":[{"args":[4],"expect":8},{"args":[0],"expect":0},{"args":[-5],"expect":-10}]}'),

(7, 2, 3, 'code', 'Add two numbers',
 'Functions can accept several inputs separated by commas.',
 'Use the + operator: return a + b;',
 10,
 '{"function":"add","params":["a","b"],"starter":"function add(a, b) {\\n  // Return the sum of a and b\\n  return 0;\\n}","tests":[{"args":[2,3],"expect":5},{"args":[10,-4],"expect":6},{"args":[0.1,0.2],"expect":0.3}]}'),

(8, 2, 4, 'code', 'Average of three numbers',
 'Combine addition and division to compute the mean of three inputs.',
 'Put parentheses around the sum before dividing by 3: (a + b + c) / 3.',
 15,
 '{"function":"average3","params":["a","b","c"],"starter":"function average3(a, b, c) {\\n  // Return the average of a, b and c\\n  return 0;\\n}","tests":[{"args":[3,6,9],"expect":6},{"args":[1,2,3],"expect":2},{"args":[1,1,2],"expect":1.3333333333333333}]}'),

-- Course 1, Chapter 3: Conditions
(9, 3, 1, 'reading', 'Making decisions with if and else',
 'Conditions let your function choose different paths depending on its inputs.',
 'Prefer === over == so JavaScript checks both the value and its type.',
 10,
 '{"body":["An if statement checks a boolean condition inside parentheses. When the condition is true, the first block runs; otherwise the optional else block runs.","Compare values with === (equal), !== (not equal), <, <=, > and >=. Always prefer === over == to avoid surprising type conversions."],"example":"function labelScore(score) {\\n  if (score >= 60) {\\n    return \\"Pass\\";\\n  } else {\\n    return \\"Try again\\";\\n  }\\n}"}'),

(10, 3, 2, 'quiz', 'Strict equality',
 'Check how JavaScript compares a number and a string with ===.',
 'Does === convert a string to a number before comparing?',
 10,
 '{"question":"What does 5 === \\"5\\" evaluate to?","options":["true","false","\\"5\\""],"answer":1,"explain":"The strict equality operator === returns false when the two values have different types."}'),

(11, 3, 3, 'code', 'Even or odd',
 'Use the remainder operator % to check whether a number divides cleanly by 2.',
 'An even number has a remainder of 0 when divided by 2: return n % 2 === 0;',
 15,
 '{"function":"isEven","params":["n"],"starter":"function isEven(n) {\\n  // Return true if n is even, false otherwise\\n  return false;\\n}","tests":[{"args":[4],"expect":true},{"args":[7],"expect":false},{"args":[0],"expect":true},{"args":[-2],"expect":true}]}'),

(12, 3, 4, 'code', 'Larger of two numbers',
 'Compare two numbers with an if statement and return the larger one.',
 'Check if (a >= b) return a; otherwise return b.',
 15,
 '{"function":"maxOfTwo","params":["a","b"],"starter":"function maxOfTwo(a, b) {\\n  // Return whichever number is larger\\n  return 0;\\n}","tests":[{"args":[8,3],"expect":8},{"args":[-4,2],"expect":2},{"args":[5,5],"expect":5}]}'),

-- Course 2: Functions in Depth (3 lessons)
(13, 4, 1, 'reading', 'Default parameters and arrow functions',
 'Modern JavaScript gives you shorter ways to write small functions and handle missing arguments.',
 'Arrow functions without curly braces return the expression automatically.',
 10,
 '{"body":["A default parameter supplies a fallback when the caller leaves an argument out, for example function greet(name = \\"guest\\").","Arrow functions use => instead of the function keyword. When the body is a single expression, you can omit both the curly braces and the return keyword."],"example":"const greet = (name = \\"guest\\") => \\"Hi, \\" + name;\\nconst triple = n => n * 3;"}'),

(14, 4, 2, 'quiz', 'Arrow function return',
 'Check what a single-expression arrow function returns.',
 'Notice there are no curly braces around x * x.',
 10,
 '{"question":"Given const square = x => x * x;, what does square(5) return?","options":["10","25","undefined"],"answer":1,"explain":"An arrow function without curly braces automatically returns the value of its expression."}'),

(15, 4, 3, 'code', 'Rectangle area',
 'Multiply width and height to return the area of a rectangle.',
 'Return width * height.',
 15,
 '{"function":"rectangleArea","params":["width","height"],"starter":"function rectangleArea(width, height) {\\n  // Return the area of the rectangle\\n  return 0;\\n}","tests":[{"args":[4,5],"expect":20},{"args":[7,3],"expect":21},{"args":[0,9],"expect":0}]}'),

-- Course 3: Working with Arrays (3 lessons)
(16, 5, 1, 'reading', 'Storing lists in arrays',
 'An array keeps an ordered list of values inside square brackets.',
 'The first item in an array is always at index 0, and the last item is at length - 1.',
 10,
 '{"body":["Create an array with square brackets, such as [10, 20, 30]. Read any item by its zero-based index, and check how many items are inside with .length.","Use a for...of loop to visit every element in order, or build a new list with .push()."],"example":"const scores = [10, 20, 30];\\nfor (const value of scores) {\\n  console.log(value);\\n}"}'),

(17, 5, 2, 'quiz', 'Array indexing',
 'Practice reading an item from an array by its index.',
 'Remember that array indices start counting at 0, not 1.',
 10,
 '{"question":"Given const colors = [\\"red\\", \\"green\\", \\"blue\\"];, what is colors[1]?","options":["\\"red\\"","\\"green\\"","\\"blue\\""],"answer":1,"explain":"Index 0 is \\"red\\", so index 1 is \\"green\\"."}'),

(18, 5, 3, 'code', 'Double every item',
 'Loop over an array of numbers and return a new array with every number doubled.',
 'Create an empty result array, loop with for (const n of numbers), and push n * 2.',
 15,
 '{"function":"doubleAll","params":["numbers"],"starter":"function doubleAll(numbers) {\\n  // Return a new array with each number multiplied by 2\\n  return [];\\n}","tests":[{"args":[[1,2,3]],"expect":[2,4,6]},{"args":[[0,-4]],"expect":[0,-8]},{"args":[[]],"expect":[]}]}'),

-- Course 4: The DOM (2 lessons)
(19, 6, 1, 'reading', 'Selecting elements and updating text',
 'The Document Object Model (DOM) lets JavaScript read and update elements on a web page.',
 'Use textContent instead of innerHTML whenever text comes from a user or database.',
 15,
 '{"body":["Call document.querySelector() with any CSS selector to grab the first matching element on the page.","Attach behaviour with addEventListener() instead of inline HTML attributes like onclick. This keeps HTML and JavaScript cleanly separated.","When updating text, assign to element.textContent so the browser treats the value as plain text rather than executable HTML."],"example":"const button = document.querySelector(\\"#run\\");\\nconst status = document.querySelector(\\"#status\\");\\nbutton.addEventListener(\\"click\\", () => {\\n  status.textContent = \\"Done!\\";\\n});"}'),

(20, 6, 2, 'quiz', 'Safe text updates',
 'Choose the safest DOM property for displaying untrusted text.',
 'Think about which property never parses HTML tags.',
 15,
 '{"question":"Which property safely displays user-typed text without treating HTML tags as markup?","options":["innerHTML","textContent","outerHTML"],"answer":1,"explain":"textContent writes plain text only, preventing HTML or script injection."}'),

-- Course 5: Async JavaScript (2 lessons)
(21, 7, 1, 'reading', 'Timers and promises',
 'Some tasks, like waiting for a timer or a network response, finish later without freezing the page.',
 'Mark a function async whenever you want to use await inside it.',
 15,
 '{"body":["JavaScript handles slow tasks asynchronously so buttons and scrolling stay responsive while waiting. setTimeout runs a callback after a delay in milliseconds.","Modern APIs such as fetch() return a Promise representing a future result. Inside an async function, await pauses that function until the Promise resolves.","Always wrap awaited network calls in try/catch so you can show a clear message when a request fails."],"example":"async function loadData() {\\n  try {\\n    const response = await fetch(\\"api/complete.php\\", { method: \\"POST\\" });\\n    const data = await response.json();\\n    console.log(data.ok);\\n  } catch {\\n    console.log(\\"Request failed\\");\\n  }\\n}"}'),

(22, 7, 2, 'quiz', 'Using await',
 'Check the rule for where the await keyword is allowed inside a function.',
 'Look at the keyword placed before function loadData() in the previous lesson.',
 15,
 '{"question":"Where can you use the await keyword inside a function?","options":["In any normal function","Only inside a function marked async","Only inside a while loop"],"answer":1,"explain":"You can only use await inside a function declared with the async keyword."}');

-- ---------------------------------------------------------------------------
-- Demo users and completions (Mazen).
-- All eight users share the password learnjs2026; README.md lists only the
-- demo account. The hash is password_hash('learnjs2026', PASSWORD_DEFAULT).
-- Completion times are relative to NOW(), so whenever this file is imported
-- the streaks, the "this week" leaderboard and the activity calendar have data.
-- Every user's lessons follow the unlock rule: each course from its first
-- lesson, in order, with no gaps.
-- ---------------------------------------------------------------------------

INSERT INTO users (id, username, email, password_hash, created_at) VALUES
(1, 'demo',        'demo@example.com',  '$2y$10$5VZ5LQYGAV9baZ7xFIcTAu4lhvfsCVGwUB/fkzCV6DkUUkI6LWxD6', NOW() - INTERVAL 30 DAY),
(2, 'sara_codes',  'sara@example.com',  '$2y$10$5VZ5LQYGAV9baZ7xFIcTAu4lhvfsCVGwUB/fkzCV6DkUUkI6LWxD6', NOW() - INTERVAL 30 DAY),
(3, 'noor_js',     'noor@example.com',  '$2y$10$5VZ5LQYGAV9baZ7xFIcTAu4lhvfsCVGwUB/fkzCV6DkUUkI6LWxD6', NOW() - INTERVAL 29 DAY),
(4, 'khalid99',    'khalid@example.com','$2y$10$5VZ5LQYGAV9baZ7xFIcTAu4lhvfsCVGwUB/fkzCV6DkUUkI6LWxD6', NOW() - INTERVAL 26 DAY),
(5, 'lina_dev',    'lina@example.com',  '$2y$10$5VZ5LQYGAV9baZ7xFIcTAu4lhvfsCVGwUB/fkzCV6DkUUkI6LWxD6', NOW() - INTERVAL 7 DAY),
(6, 'yousef_k',    'yousef@example.com','$2y$10$5VZ5LQYGAV9baZ7xFIcTAu4lhvfsCVGwUB/fkzCV6DkUUkI6LWxD6', NOW() - INTERVAL 22 DAY),
(7, 'huda_learns', 'huda@example.com',  '$2y$10$5VZ5LQYGAV9baZ7xFIcTAu4lhvfsCVGwUB/fkzCV6DkUUkI6LWxD6', NOW() - INTERVAL 15 DAY),
(8, 'fahad_new',   'fahad@example.com', '$2y$10$5VZ5LQYGAV9baZ7xFIcTAu4lhvfsCVGwUB/fkzCV6DkUUkI6LWxD6', NOW() - INTERVAL 28 DAY);

INSERT INTO completions (user_id, lesson_id, completed_at) VALUES
-- demo: chapters 1-2 of JavaScript Basics and the first lesson of Functions
-- in Depth; active today and the 3 days before (streak 4), plus 9 and 20 days ago.
(1, 1,  NOW() - INTERVAL 20 DAY),
(1, 2,  NOW() - INTERVAL 9 DAY),
(1, 3,  NOW() - INTERVAL 3 DAY),
(1, 4,  NOW() - INTERVAL 2 DAY - INTERVAL 2 HOUR),
(1, 5,  NOW() - INTERVAL 2 DAY - INTERVAL 1 HOUR),
(1, 6,  NOW() - INTERVAL 2 DAY),
(1, 7,  NOW() - INTERVAL 1 DAY),
(1, 8,  NOW() - INTERVAL 3 MINUTE),
(1, 13, NOW() - INTERVAL 2 MINUTE),

-- sara_codes: courses 1, 2 and 3 complete; streak 5.
(2, 1,  NOW() - INTERVAL 28 DAY),
(2, 2,  NOW() - INTERVAL 27 DAY),
(2, 3,  NOW() - INTERVAL 25 DAY),
(2, 4,  NOW() - INTERVAL 22 DAY),
(2, 5,  NOW() - INTERVAL 20 DAY),
(2, 6,  NOW() - INTERVAL 18 DAY),
(2, 7,  NOW() - INTERVAL 15 DAY),
(2, 8,  NOW() - INTERVAL 13 DAY),
(2, 9,  NOW() - INTERVAL 11 DAY),
(2, 10, NOW() - INTERVAL 9 DAY),
(2, 11, NOW() - INTERVAL 7 DAY),
(2, 12, NOW() - INTERVAL 6 DAY),
(2, 13, NOW() - INTERVAL 4 DAY),
(2, 14, NOW() - INTERVAL 3 DAY),
(2, 15, NOW() - INTERVAL 2 DAY),
(2, 16, NOW() - INTERVAL 1 DAY - INTERVAL 1 HOUR),
(2, 17, NOW() - INTERVAL 1 DAY),
(2, 18, NOW() - INTERVAL 1 HOUR),

-- noor_js: course 1 complete and all of The DOM; streak 2.
(3, 1,  NOW() - INTERVAL 29 DAY),
(3, 2,  NOW() - INTERVAL 29 DAY + INTERVAL 1 HOUR),
(3, 3,  NOW() - INTERVAL 26 DAY),
(3, 4,  NOW() - INTERVAL 24 DAY),
(3, 5,  NOW() - INTERVAL 21 DAY),
(3, 6,  NOW() - INTERVAL 19 DAY),
(3, 7,  NOW() - INTERVAL 17 DAY),
(3, 8,  NOW() - INTERVAL 14 DAY),
(3, 9,  NOW() - INTERVAL 12 DAY),
(3, 10, NOW() - INTERVAL 10 DAY),
(3, 11, NOW() - INTERVAL 8 DAY),
(3, 12, NOW() - INTERVAL 5 DAY),
(3, 19, NOW() - INTERVAL 1 DAY),
(3, 20, NOW() - INTERVAL 30 MINUTE),

-- khalid99: the first 6 lessons of course 1; last active 2 days ago, so streak 0.
(4, 1,  NOW() - INTERVAL 25 DAY),
(4, 2,  NOW() - INTERVAL 23 DAY),
(4, 3,  NOW() - INTERVAL 16 DAY),
(4, 4,  NOW() - INTERVAL 12 DAY),
(4, 5,  NOW() - INTERVAL 6 DAY),
(4, 6,  NOW() - INTERVAL 2 DAY),

-- lina_dev: joined a week ago; 3 lessons of course 1 and all of Async JavaScript.
(5, 1,  NOW() - INTERVAL 6 DAY),
(5, 2,  NOW() - INTERVAL 5 DAY),
(5, 3,  NOW() - INTERVAL 4 DAY),
(5, 21, NOW() - INTERVAL 1 DAY),
(5, 22, NOW() - INTERVAL 1 DAY + INTERVAL 20 MINUTE),

-- yousef_k: 9 lessons of course 1 and 2 of course 2; streak 1 (yesterday).
(6, 1,  NOW() - INTERVAL 22 DAY),
(6, 2,  NOW() - INTERVAL 21 DAY),
(6, 3,  NOW() - INTERVAL 19 DAY),
(6, 4,  NOW() - INTERVAL 17 DAY),
(6, 5,  NOW() - INTERVAL 14 DAY),
(6, 6,  NOW() - INTERVAL 11 DAY),
(6, 7,  NOW() - INTERVAL 9 DAY),
(6, 8,  NOW() - INTERVAL 8 DAY),
(6, 9,  NOW() - INTERVAL 5 DAY),
(6, 13, NOW() - INTERVAL 3 DAY),
(6, 14, NOW() - INTERVAL 1 DAY),

-- huda_learns: 4 lessons of course 1, all more than a week ago.
(7, 1,  NOW() - INTERVAL 15 DAY),
(7, 2,  NOW() - INTERVAL 14 DAY),
(7, 3,  NOW() - INTERVAL 12 DAY),
(7, 4,  NOW() - INTERVAL 10 DAY),

-- fahad_new: one lesson, long ago, so he shows on "All time" but not "This week".
(8, 1,  NOW() - INTERVAL 27 DAY);
