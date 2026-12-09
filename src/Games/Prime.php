<?php

namespace BrainGames\Games\Prime;

use function BrainGames\Engine\play;

const DESCRIPTION = 'Answer "yes" if given number is prime. Otherwise answer "no".';
const MAX_NUMBER = 100;

function isPrime(int $number): bool
{
    if ($number < 2) {
        return false;
    }

    for ($divisor = 2; $divisor * $divisor <= $number; $divisor++) {
        if ($number % $divisor === 0) {
            return false;
        }
    }

    return true;
}

/**
 * @return array{0: string, 1: string}
 */
function generateRound(): array
{
    $number = random_int(1, MAX_NUMBER);

    return [(string) $number, isPrime($number) ? 'yes' : 'no'];
}

function run(): void
{
    play(DESCRIPTION, generateRound(...));
}
