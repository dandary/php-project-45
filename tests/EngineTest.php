<?php

namespace BrainGames\Tests;

use PHPUnit\Framework\TestCase;

use function BrainGames\Engine\play;

/**
 * Движок проверяется без консоли: ввод и вывод подменяются функциями.
 */
class EngineTest extends TestCase
{
    /** @var string[] */
    private array $output = [];

    /**
     * @param string[] $answers ответы игрока, первый — имя
     * @param array<int, array{0: string, 1: string}> $rounds
     */
    private function playWith(array $answers, array $rounds, int &$roundsGenerated = 0): bool
    {
        $this->output = [];
        $ask = function (string $question) use (&$answers): string {
            $this->output[] = $question;
            return array_shift($answers);
        };
        $say = function (string $message): void {
            $this->output[] = $message;
        };
        $generate = function () use (&$rounds, &$roundsGenerated): array {
            $roundsGenerated++;
            return array_shift($rounds);
        };

        return play('Rules', $generate, $ask, $say);
    }

    public function testWinAfterThreeCorrectAnswers(): void
    {
        $won = $this->playWith(['Sam', 'yes', 'no', 'yes'], [['2', 'yes'], ['3', 'no'], ['4', 'yes']]);

        $this->assertTrue($won);
        $this->assertSame([
            'Welcome to the Brain Games!',
            'May I have your name? ',
            'Hello, Sam!',
            'Rules',
            'Question: 2', 'Your answer: ', 'Correct!',
            'Question: 3', 'Your answer: ', 'Correct!',
            'Question: 4', 'Your answer: ', 'Correct!',
            'Congratulations, Sam!',
        ], $this->output);
    }

    public function testGameStopsOnFirstWrongAnswer(): void
    {
        $generated = 0;
        $won = $this->playWith(['Sam', 'yes', 'no'], [['2', 'yes'], ['5', 'yes'], ['6', 'yes']], $generated);

        $this->assertFalse($won);
        $this->assertSame(2, $generated);
        $this->assertSame([
            "'no' is wrong answer ;(. Correct answer was 'yes'.",
            "Let's try again, Sam!",
        ], array_slice($this->output, -2));
        $this->assertNotContains('Congratulations, Sam!', $this->output);
    }

    public function testAnswerIsComparedExactly(): void
    {
        $this->assertFalse($this->playWith(['Sam', 'Yes'], [['2', 'yes']]));
    }
}
