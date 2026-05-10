<?php

namespace tests;

use src\LabyrinthSolver;

class LabyrinthSolverTest extends BaseTest
{
    private LabyrinthSolver $labyrinthSolver;

    public function __construct(LabyrinthSolver $labyrinthSolver)
    {
        $this->labyrinthSolver = $labyrinthSolver;
    }

    public function run(): void
    {
        echo "Running Tests for Task 3: Escape a labyrinth...\n";

        $this->test2x2NoWalls();
        $this->testComplexLabyrinth();
        $this->testIfExitIsWallButLabyrinthIsSolvable();
        $this->testIfEntranceIsBLockedButLabyrinthIsSolvable();
        $this->shouldThrowErrorIfDiffInColumnsInOneRow();
        $this->shouldThrowErrorIfEntranceAndExitAreBlocked();
        $this->shouldThrowErrorIfWrongSymbol();
        $this->shouldThrowErrorStingIsGiven();


        $this->printSummary();
    }

    private function test2x2NoWalls(): void
    {
        $this->assertEquals(
            "(test2x2NoWalls) 2x2 labyrinth with no walls",
            3,
            function() {
                return $this->labyrinthSolver->solution([
                    [0, 0],
                    [0, 0],
                ]);
            }
        );
    }

    private function testComplexLabyrinth(): void
    {
        $this->assertEquals(
            "(testComplexLabyrinth) Test complex labyrinth where removing wall is required to find shortest path",
            11,
            function() {
                return $this->labyrinthSolver->solution([
                    [0, 0, 0, 0, 0, 0],
                    [1, 1, 1, 1, 1, 0],
                    [0, 0, 0, 0, 0, 0],
                    [0, 1, 1, 1, 1, 1],
                    [0, 1, 1, 1, 1, 1],
                    [0, 0, 0, 0, 0, 0]
                ]);
            }
        );
    }

    private function testIfExitIsWallButLabyrinthIsSolvable(): void {
        $this->assertEquals(
            "(testIfExitIsWall) Test if exit is wall",
            3,
            function() {
                return $this->labyrinthSolver->solution([
                    [1, 0],
                    [0, 0],
                ]);
            }
        );
    }

    private function testIfEntranceIsBLockedButLabyrinthIsSolvable(): void {
        $this->assertEquals(
            "(testIfEntranceIsBLockedButLabyrinthIsSolvable) Test if entrance is wall",
            3,
            function() {
                return $this->labyrinthSolver->solution([
                    [0, 0],
                    [0, 1],
                ]);
            }
        );
    }

    private function shouldThrowErrorIfDiffInColumnsInOneRow(): void {
        $this->assertThrows(
            "(shouldThrowErrorIfDiffInColumnsInOneRow) Should throw error when there is different in columns in one of the rows",
            \InvalidArgumentException::class,
            function (){
                $this->labyrinthSolver->solution([
                    [0, 0],
                    [0, 0, 0],
                    [0, 0, 0],
                ]);
            }
        );
    }

    private function shouldThrowErrorIfEntranceAndExitAreBlocked(): void {
        $this->assertThrows(
            "(shouldThrowErrorIfEntranceAndExitAreBlocked) Should throw error when entrance and exit are both blocked",
            \InvalidArgumentException::class,
            function (){
                $this->labyrinthSolver->solution([
                    [1, 0],
                    [0, 1]
                ]);
            }
        );
    }

    private function shouldThrowErrorIfWrongSymbol(): void {
        $this->assertThrows(
            "(shouldThrowErrorIfWrongSymbol) Matrix with values other than 0 and 1 should throw exception",
            \InvalidArgumentException::class,
            function (){
                $this->labyrinthSolver->solution([
                    [0, 2],
                    [0, 0]
                ]);
            }
        );
    }

    private function shouldThrowErrorStingIsGiven(): void {
        $this->assertThrows(
            "(shouldThrowErrorStingIsGiven) Should throw error when string is given",
            \InvalidArgumentException::class,
            function (){
                $this->labyrinthSolver->solution([
                    [0, '0'],
                    [0, 0]
                ]);
            }
        );
    }
}