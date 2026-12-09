<?php

namespace BrainGames\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use function BrainGames\Games\Calc\calculate;
use function BrainGames\Games\Gcd\gcd;
use function BrainGames\Games\Prime\isPrime;

/**
 * Сквозные тесты: бот запускает настоящие исполняемые файлы из bin/,
 * читает вопросы из консоли и отвечает на них.
 */
class CliGamesTest extends TestCase
{
    private const TIMEOUT_SECONDS = 5;

    /** @var resource */
    private $process;

    /** @var resource[] */
    private array $pipes = [];

    private string $buffer = '';

    private function start(string $game): void
    {
        $command = [PHP_BINARY, dirname(__DIR__) . "/bin/{$game}"];
        $process = proc_open($command, [['pipe', 'r'], ['pipe', 'w'], ['pipe', 'w']], $this->pipes);
        if ($process === false) {
            throw new RuntimeException("Cannot start {$game}");
        }
        $this->process = $process;
        $this->buffer = '';
        stream_set_blocking($this->pipes[1], false);
    }

    /**
     * Читает вывод, пока в нём не появится $needle; возвращает всё прочитанное до него включительно.
     */
    private function readUntil(string $needle): string
    {
        $deadline = microtime(true) + self::TIMEOUT_SECONDS;
        while (!str_contains($this->buffer, $needle)) {
            $left = $deadline - microtime(true);
            if ($left <= 0) {
                $this->fail("Timeout waiting for \"{$needle}\". Output so far:\n{$this->buffer}");
            }
            $read = [$this->pipes[1]];
            $write = null;
            $except = null;
            if (stream_select($read, $write, $except, 0, 100000) > 0) {
                $chunk = fread($this->pipes[1], 8192);
                if ($chunk === '' && feof($this->pipes[1])) {
                    $this->fail("Process ended before \"{$needle}\". Output:\n{$this->buffer}");
                }
                $this->buffer .= $chunk;
            }
        }
        $position = strpos($this->buffer, $needle) + strlen($needle);
        $consumed = substr($this->buffer, 0, $position);
        $this->buffer = substr($this->buffer, $position);

        return $consumed;
    }

    private function send(string $text): void
    {
        fwrite($this->pipes[0], $text . "\n");
        fflush($this->pipes[0]);
    }

    private function finish(): string
    {
        fclose($this->pipes[0]);
        stream_set_blocking($this->pipes[1], true);
        $rest = $this->buffer . stream_get_contents($this->pipes[1]);
        fclose($this->pipes[1]);
        fclose($this->pipes[2]);
        $exitCode = proc_close($this->process);
        $this->assertSame(0, $exitCode, "Game exited with code {$exitCode}");

        return $rest;
    }

    private function introduce(string $name): string
    {
        $this->readUntil('May I have your name? ');
        $this->send($name);

        return $this->readUntil("Hello, {$name}!\n");
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: callable(string): string}>
     */
    public static function gamesProvider(): array
    {
        return [
            'even' => ['brain-even', 'Answer "yes" if the number is even, otherwise answer "no".',
                fn(string $q): string => (int) $q % 2 === 0 ? 'yes' : 'no'],
            'calc' => ['brain-calc', 'What is the result of the expression?',
                function (string $q): string {
                    [$left, $operator, $right] = explode(' ', $q);
                    return (string) calculate((int) $left, (int) $right, $operator);
                }],
            'gcd' => ['brain-gcd', 'Find the greatest common divisor of given numbers.',
                function (string $q): string {
                    [$a, $b] = explode(' ', $q);
                    return (string) gcd((int) $a, (int) $b);
                }],
            'progression' => ['brain-progression', 'What number is missing in the progression?',
                fn(string $q): string => self::solveProgression($q)],
            'prime' => ['brain-prime', 'Answer "yes" if given number is prime. Otherwise answer "no".',
                fn(string $q): string => isPrime((int) $q) ? 'yes' : 'no'],
        ];
    }

    private static function solveProgression(string $question): string
    {
        $items = explode(' ', $question);
        $hidden = array_search('..', $items, true);
        $known = array_filter($items, fn(string $item): bool => $item !== '..');
        $indexes = array_keys($known);
        [$i, $j] = [$indexes[0], $indexes[1]];
        $step = intdiv((int) $items[$j] - (int) $items[$i], $j - $i);

        return (string) ((int) $items[$i] + ($hidden - $i) * $step);
    }

    public function testBrainGamesGreets(): void
    {
        $this->start('brain-games');
        $greeting = $this->readUntil('May I have your name? ');
        $this->assertStringContainsString('Welcome to the Brain Games!', $greeting);
        $this->send('Sam');
        $this->assertSame("Hello, Sam!\n", $this->finish());
    }

    #[DataProvider('gamesProvider')]
    public function testBotWinsGame(string $game, string $description, callable $solve): void
    {
        $this->start($game);
        $this->introduce('Bot');
        $this->readUntil($description . "\n");

        for ($round = 0; $round < 3; $round++) {
            $prompt = $this->readUntil('Your answer: ');
            $this->assertSame(1, preg_match('/Question: (.+)\n/', $prompt, $matches), $prompt);
            $this->send($solve($matches[1]));
            $this->readUntil("Correct!\n");
        }

        $this->assertSame("Congratulations, Bot!\n", $this->finish());
    }

    #[DataProvider('gamesProvider')]
    public function testWrongAnswerEndsGame(string $game, string $description, callable $solve): void
    {
        $this->start($game);
        $this->introduce('Sam');
        $prompt = $this->readUntil('Your answer: ');
        preg_match('/Question: (.+)\n/', $prompt, $matches);
        $correct = $solve($matches[1]);

        $this->send('wrong%s');

        $this->assertSame(
            "'wrong%s' is wrong answer ;(. Correct answer was '{$correct}'.\nLet's try again, Sam!\n",
            $this->finish()
        );
    }
}
