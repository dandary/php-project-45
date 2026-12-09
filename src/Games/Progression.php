<?php

namespace BrainGames\Games\Progression;

use InvalidArgumentException;

use function BrainGames\Engine\play;

const DESCRIPTION = 'What number is missing in the progression?';
const MIN_LENGTH = 5;
const MAX_LENGTH = 10;
const HIDDEN = '..';

/**
 * @return int[]
 */
function buildProgression(int $start, int $step, int $length): array
{
    if ($length < 1) {
        throw new InvalidArgumentException('Progression length must be positive');
    }

    return array_map(fn(int $i): int => $start + $i * $step, range(0, $length - 1));
}

/**
 * @return array{0: string, 1: string}
 */
function generateRound(): array
{
    $length = random_int(MIN_LENGTH, MAX_LENGTH);
    $progression = buildProgression(random_int(1, 50), random_int(1, 10), $length);

    $hiddenIndex = random_int(0, $length - 1);
    $answer = (string) $progression[$hiddenIndex];
    $progression[$hiddenIndex] = HIDDEN;

    return [implode(' ', $progression), $answer];
}

function run(): void
{
    play(DESCRIPTION, generateRound(...));
}
