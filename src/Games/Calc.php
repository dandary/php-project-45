<?php

namespace BrainGames\Games\Calc;

use InvalidArgumentException;

use function BrainGames\Engine\play;

const DESCRIPTION = 'What is the result of the expression?';
const OPERATORS = ['+', '-', '*'];
const MAX_NUMBER = 25;

function calculate(int $left, int $right, string $operator): int
{
    return match ($operator) {
        '+' => $left + $right,
        '-' => $left - $right,
        '*' => $left * $right,
        default => throw new InvalidArgumentException("Unknown operator: {$operator}"),
    };
}

/**
 * @return array{0: string, 1: string}
 */
function generateRound(): array
{
    $left = random_int(1, MAX_NUMBER);
    $right = random_int(1, MAX_NUMBER);
    $operator = OPERATORS[array_rand(OPERATORS)];

    return ["{$left} {$operator} {$right}", (string) calculate($left, $right, $operator)];
}

function run(): void
{
    play(DESCRIPTION, generateRound(...));
}
