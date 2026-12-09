<?php

namespace BrainGames\Games\Even;

use function BrainGames\Engine\play;

const DESCRIPTION = 'Answer "yes" if the number is even, otherwise answer "no".';
const MIN_NUMBER = 1;
const MAX_NUMBER = 100;

function isEven(int $number): bool
{
    return $number % 2 === 0;
}

/**
 * @return array{0: string, 1: string}
 */
function generateRound(): array
{
    $number = random_int(MIN_NUMBER, MAX_NUMBER);

    return [(string) $number, isEven($number) ? 'yes' : 'no'];
}

function run(): void
{
    play(DESCRIPTION, generateRound(...));
}
