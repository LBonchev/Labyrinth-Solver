<?php

namespace src;

class LabyrinthSolver
{
    public function solution(array $map): int {
        $this->validateMap($map);

        $height = count($map);
        $width = count($map[0]);

        $fromStart = $this->bfs($map, 0, 0);
        $fromEnd = $this->bfs($map, $height - 1, $width - 1);

        $minPath = PHP_INT_MAX;

        for ($r = 0; $r < $height; $r++) {
            for ($c = 0; $c < $width; $c++) {
                if (isset($fromStart[$r][$c]) && isset($fromEnd[$r][$c])) {
                    $minPath = min($minPath, $fromStart[$r][$c] + $fromEnd[$r][$c] - 1);
                }
            }
        }

        return $minPath;
    }

    private function bfs(array $map, int $startR, int $startC): array {
        $height = count($map);
        $width = count($map[0]);
        $distances = [[$startR, $startC]];
        $grid = array_fill(0, $height, array_fill(0, $width, null));
        $grid[$startR][$startC] = 1;

        $queue = [[$startR, $startC]];
        $head = 0;

        while ($head < count($queue)) {
            [$r, $c] = $queue[$head++];

            $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];
            foreach ($directions as [$dr, $dc]) {
                $nr = $r + $dr;
                $nc = $c + $dc;

                if ($nr >= 0 && $nr < $height && $nc >= 0 && $nc < $width) {
                    if ($grid[$nr][$nc] === null) {
                        $grid[$nr][$nc] = $grid[$r][$c] + 1;
                        if ($map[$nr][$nc] === 0) {
                            $queue[] = [$nr, $nc];
                        }
                    }
                }
            }
        }
        return $grid;
    }

    private function validateMap(array $map): void {
        $height = count($map);
        $width = count($map[0]);

        if ($height < 2 || $height > 20) {
            throw new \InvalidArgumentException("Map height must be between 2 and 20.");
        }

        if ($width < 2 || $width > 20) {
            throw new \InvalidArgumentException("Map width must be between 2 and 20.");
        }

        foreach ($map as $rowIndex => $row) {
            if (count($row) !== $width) {
                throw new \InvalidArgumentException("Every row must have a width of $width.");
            }

            foreach ($row as $colIndex => $cell) {
                if ($cell !== 0 && $cell !== 1) {
                    throw new \InvalidArgumentException("Invalid value at [$rowIndex][$colIndex]: Only 0 and 1 are allowed.");
                }
            }
        }

        if ($map[0][0] !== 0 && $map[$height-1][$width-1] !== 0) {
            throw new \InvalidArgumentException("Entrance and Exit must be passable (0).");
        }
    }
}