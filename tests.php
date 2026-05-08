<?php
require_once 'autoload.php';

$labyrinthSolver = new \src\LabyrinthSolver();

$labyrinthSolverTest = new \tests\LabyrinthSolverTest($labyrinthSolver);
$labyrinthSolverTest->run();