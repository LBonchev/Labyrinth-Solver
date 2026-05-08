<?php
require_once "autoload.php";


$solver = new \src\LabyrinthSolver();

// Example 1 from the task
$map1 = [
    [0, 0, 0, 0, 0, 0],
    [1, 1, 1, 1, 1, 0],
    [0, 0, 0, 0, 0, 0],
    [0, 1, 1, 1, 1, 1],
    [0, 1, 1, 1, 1, 1],
    [0, 0, 0, 0, 0, 0]
];

echo "Testing Map 1 (Expected: 11)...\n";
echo "Result: " . $solver->solution($map1) . "\n\n";

// Example 2 from the task
$map2 = [
    [0, 1, 1, 0],
    [0, 0, 0, 1],
    [1, 1, 0, 0],
    [1, 1, 1, 0]
];

echo "Testing Map 2 (Expected: 7)...\n";
echo "Result: " . $solver->solution($map2) . "\n";