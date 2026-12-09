<?php

namespace BrainGames\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

use function BrainGames\Games\Calc\calculate;
use function BrainGames\Games\Gcd\gcd;
use function BrainGames\Games\Progression\buildProgression;
use function BrainGames\Games\Prime\isPrime;
use function BrainGames\Games\Even\isEven;

/**
 * Проверка логики игр: чистые функции и корректность сгенерированных раундов.
 */
class GamesTest extends TestCase
{
    private const SAMPLES = 200;

    public function testIsEven(): void
    {
        $this->assertTrue(isEven(0));
        $this->assertTrue(isEven(42));
        $this->assertFalse(isEven(7));
        $this->assertTrue(isEven(-4));
    }

    public function testEvenRoundsAreConsistent(): void
    {
        for ($i = 0; $i < self::SAMPLES; $i++) {
            [$question, $answer] = \BrainGames\Games\Even\generateRound();
            $this->assertMatchesRegularExpression('/^\d+$/', $question);
            $this->assertSame((int) $question % 2 === 0 ? 'yes' : 'no', $answer);
        }
    }

    public function testCalculate(): void
    {
        $this->assertSame(14, calculate(4, 10, '+'));
        $this->assertSame(-6, calculate(4, 10, '-'));
        $this->assertSame(40, calculate(4, 10, '*'));
    }

    public function testCalculateRejectsUnknownOperator(): void
    {
        $this->expectException(InvalidArgumentException::class);
        calculate(1, 2, '/');
    }

    public function testCalcRoundsAreConsistent(): void
    {
        for ($i = 0; $i < self::SAMPLES; $i++) {
            [$question, $answer] = \BrainGames\Games\Calc\generateRound();
            $this->assertMatchesRegularExpression('/^\d+ [+\-*] \d+$/', $question);
            [$left, $operator, $right] = explode(' ', $question);
            $this->assertSame((string) calculate((int) $left, (int) $right, $operator), $answer);
        }
    }

    public function testGcd(): void
    {
        $this->assertSame(25, gcd(25, 50));
        $this->assertSame(1, gcd(17, 13));
        $this->assertSame(6, gcd(54, 24));
        $this->assertSame(7, gcd(7, 0));
        $this->assertSame(4, gcd(-8, 12));
    }

    public function testGcdRoundsAreConsistent(): void
    {
        for ($i = 0; $i < self::SAMPLES; $i++) {
            [$question, $answer] = \BrainGames\Games\Gcd\generateRound();
            [$a, $b] = array_map('intval', explode(' ', $question));
            $this->assertSame(0, $a % (int) $answer);
            $this->assertSame(0, $b % (int) $answer);
        }
    }

    public function testBuildProgression(): void
    {
        $this->assertSame([5, 7, 9, 11, 13], buildProgression(5, 2, 5));
        $this->assertSame([3], buildProgression(3, 10, 1));
    }

    public function testBuildProgressionRejectsEmptyLength(): void
    {
        $this->expectException(InvalidArgumentException::class);
        buildProgression(1, 1, 0);
    }

    public function testProgressionRoundsHaveOneGapAndRestoreCorrectly(): void
    {
        for ($i = 0; $i < self::SAMPLES; $i++) {
            [$question, $answer] = \BrainGames\Games\Progression\generateRound();
            $items = explode(' ', $question);

            $this->assertGreaterThanOrEqual(5, count($items));
            $this->assertLessThanOrEqual(10, count($items));
            $this->assertSame(1, count(array_keys($items, '..', true)));

            $restored = array_map('intval', str_replace('..', $answer, $items));
            $step = $restored[1] - $restored[0];
            $this->assertGreaterThan(0, $step);
            $this->assertSame(buildProgression($restored[0], $step, count($restored)), $restored);
        }
    }

    public function testIsPrime(): void
    {
        $primes = [2, 3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47, 53, 59, 61, 67, 71, 73, 79, 83, 89, 97];
        $found = array_values(array_filter(range(-5, 100), fn(int $n): bool => isPrime($n)));
        $this->assertSame($primes, $found);
    }

    public function testPrimeRoundsAreConsistent(): void
    {
        for ($i = 0; $i < self::SAMPLES; $i++) {
            [$question, $answer] = \BrainGames\Games\Prime\generateRound();
            $this->assertSame(isPrime((int) $question) ? 'yes' : 'no', $answer);
        }
    }
}
