# Task 3: Labyrinth Path Optimization
A high-performance algorithmic solver designed to find the shortest path through a 2D grid with a "one-wall-removal" constraint.

## Installing
1. PHP 8.0+ installed
2. Download/Clone: Extract the project files into your local directory.

## The Algorithm: Bi-Directional BFS
To solve the shortest path problem while allowing for a single structural modification (removing one wall), this implementation utilizes a Bi-Directional Breadth-First Search (BFS) strategy.

This solver optimizes the search by performing only two passes:
1. Forward Pass: Calculates the distance from the Entrance (0,0) to every reachable node.
2. Backward Pass: Calculates the distance from the Exit (w-1, h-1) to every reachable node.
3. Bridge Calculation: By iterating through every cell $(r, c)$ in the grid and summing the distances from both passes $(Dist_{start} + Dist_{end} - 1)$, we find the optimal path that "bridges" the two halves of the labyrinth through that specific cell—whether it is a floor or a wall.

## Execution
To run the demonstration script and see the solver in action with the task examples:

`php index.php`

To run the full suite of unit tests:

`php tests.php`

