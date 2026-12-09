<?php

namespace BrainGames\Games\Gcd;

use function BrainGames\Engine\play;

const DESCRIPTION = 'Find the greatest common divisor of given numbers.';
const MAX_NUMBER = 100;

/**
 * Алгоритм Евклида.
 */
function gcd(int $a, int $b): int
{
    $a = abs($a);
    $b = abs($b);

    while ($b !== 0) {
        [$a, $b] = [$b, $a % $b];
    }

    return $a;
}

/**
 * @return array{0: string, 1: string}
 */
function generateRound(): array
{
    $a = random_int(1, MAX_NUMBER);
    $b = random_int(1, MAX_NUMBER);

    return ["{$a} {$b}", (string) gcd($a, $b)];
}

function run(): void
{
    play(DESCRIPTION, generateRound(...));
}
