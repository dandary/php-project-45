<?php

namespace BrainGames\Cli;

use function cli\line;
use function cli\prompt;

/**
 * Спрашивает текст у пользователя. Маркер '' — вопрос выводится как есть.
 */
function ask(string $question): string
{
    return prompt($question, false, '');
}

/**
 * Выводит строку. Формат '%s' нужен, чтобы символ «%» во вводе пользователя
 * не воспринимался как спецификатор sprintf.
 */
function say(string $message): void
{
    line('%s', $message);
}

function greet(?callable $ask = null, ?callable $say = null): string
{
    $ask ??= ask(...);
    $say ??= say(...);

    $say('Welcome to the Brain Games!');
    $name = $ask('May I have your name? ');
    $say("Hello, {$name}!");

    return $name;
}
