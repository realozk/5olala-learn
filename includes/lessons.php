<?php
// Each test is [first input, second input, expected return value].
// Edit these examples without changing the page layout or the test runner.
return [
    1 => [
        'title' => 'Add two numbers',
        'intro' => 'Functions let you reuse a calculation with different inputs. The return keyword sends the result back to the code that called the function.',
        'name' => 'add',
        'task' => 'return the sum of a and b',
        'hint' => 'Use the + operator to combine the two parameters. Replace the 0 after return with your expression.',
        'tests' => [[2, 3, 5], [10, -4, 6], [0, 0, 0]],
    ],
    2 => [
        'title' => 'Multiply two numbers',
        'intro' => 'A function can multiply its inputs just as easily as it can add them. For example, multiply a ticket price by the number of tickets to get the total.',
        'name' => 'multiply',
        'task' => 'return the product of a and b',
        'hint' => 'JavaScript uses an asterisk (*) for multiplication. Try replacing 0 with an expression that uses both parameters.',
        'tests' => [[3, 4, 12], [-2, 5, -10], [0, 9, 0]],
    ],
    3 => [
        'title' => 'Find the average',
        'intro' => 'An average tells you the midpoint between two numbers. JavaScript divides before it adds, so the order of operations matters here.',
        'name' => 'average',
        'task' => 'return the sum of a and b divided by two',
        'hint' => 'Put the sum inside parentheses so it is calculated first. Use / to divide the result by 2.',
        'tests' => [[4, 8, 6], [2, 3, 2.5], [-6, 2, -2]],
    ],
];
