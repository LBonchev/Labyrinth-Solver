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
        $this->shouldThrowErrorIfDiffInColumnsInOneRow();
        $this->shouldThrowErrorIfExitIsBlocked();
        $this->shouldThrowErrorIfEntranceIsBlocked();
        $this->shouldThrowErrorIfWrongSymbol();
        $this->shouldThrowErrorStingIsGiven();


        $this->printSummary();
    }

    private function test2x2NoWalls(): void
    {
        $this->assertEquals(
            "(test2x2NoWalls) 2x2 Matrix with no walls",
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
            "(testComplexLabyrinth) Test complex labyrinth",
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

    private function shouldThrowErrorIfExitIsBlocked(): void {
        $this->assertThrows(
            "(shouldThrowErrorIfExitIsBlocked) Should throw error when exit is blocked",
            \InvalidArgumentException::class,
            function (){
                $this->labyrinthSolver->solution([
                    [1, 0],
                    [0, 0]
                ]);
            }
        );
    }

    private function shouldThrowErrorIfEntranceIsBlocked(): void {
        $this->assertThrows(
            "(shouldThrowErrorIfEntranceIsBlocked) Should throw error when entrance is blocked",
            \InvalidArgumentException::class,
            function (){
                $this->labyrinthSolver->solution([
                    [0, 0],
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
                    [2, 0],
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
                    ['0', 0],
                    [0, 0]
                ]);
            }
        );
    }
}