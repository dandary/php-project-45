<?php

namespace BrainGames\Engine;

use function BrainGames\Cli\ask;
use function BrainGames\Cli\greet;
use function BrainGames\Cli\say;

const ROUNDS_COUNT = 3;

/**
 * Общий цикл всех игр: приветствие, правила, три раунда, итог.
 *
 * @param callable(): array{0: string, 1: string} $generateRound возвращает [вопрос, правильный ответ]
 * @param callable(string): string|null $ask ввод (подменяется в тестах)
 * @param callable(string): void|null $say вывод (подменяется в тестах)
 * @return bool победил ли игрок
 */
function play(string $description, callable $generateRound, ?callable $ask = null, ?callable $say = null): bool
{
    $ask ??= ask(...);
    $say ??= say(...);

    $name = greet($ask, $say);
    $say($description);

    for ($round = 1; $round <= ROUNDS_COUNT; $round++) {
        [$question, $correctAnswer] = $generateRound();
        $say("Question: {$question}");
        $answer = $ask('Your answer: ');

        if ($answer !== $correctAnswer) {
            $say("'{$answer}' is wrong answer ;(. Correct answer was '{$correctAnswer}'.");
            $say("Let's try again, {$name}!");
            return false;
        }

        $say('Correct!');
    }

    $say("Congratulations, {$name}!");
    return true;
}
