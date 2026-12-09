# Brain Games — игры разума на PHP

[![Actions Status](https://github.com/dandary/php-project-45/actions/workflows/hexlet-check.yml/badge.svg)](https://github.com/dandary/php-project-45/actions)
[![CI](https://github.com/dandary/php-project-45/actions/workflows/ci.yml/badge.svg)](https://github.com/dandary/php-project-45/actions/workflows/ci.yml)

Набор из пяти консольных игр-головоломок. Чтобы победить, нужно правильно ответить на три вопроса подряд; первая ошибка завершает игру.

| Игра | Команда | Задание |
|---|---|---|
| Чётность | `make brain-even` | ответить, чётное ли число |
| Калькулятор | `make brain-calc` | посчитать выражение (`+`, `-`, `*`) |
| НОД | `make brain-gcd` | найти наибольший общий делитель двух чисел |
| Прогрессия | `make brain-progression` | найти пропущенное число арифметической прогрессии |
| Простое число | `make brain-prime` | ответить, простое ли число |

## Пример игры

```
$ make brain-progression
Welcome to the Brain Games!
May I have your name? Alevtina
Hello, Alevtina!
What number is missing in the progression?
Question: 5 7 9 11 .. 15 17
Your answer: 13
Correct!
Question: 2 12 22 .. 42 52
Your answer: 30
'30' is wrong answer ;(. Correct answer was '32'.
Let's try again, Alevtina!
```

## Установка и запуск

Нужны PHP 8.1+ и Composer.

```bash
git clone https://github.com/dandary/php-project-45.git
cd php-project-45
make install
make brain-calc
```

## Устройство

Общий цикл игры (приветствие, три раунда, проверка ответа, итог) вынесен в движок. Каждая игра описывает только правила и функцию генерации раунда, которая возвращает пару «вопрос, правильный ответ».

| Файл | Назначение |
|---|---|
| `src/Engine.php` | игровой цикл, общий для всех игр |
| `src/Cli.php` | приветствие, ввод и вывод через `wp-cli/php-cli-tools` |
| `src/Games/*.php` | логика игр: `isEven`, `calculate`, `gcd`, `buildProgression`, `isPrime` |
| `bin/*` | исполняемые файлы игр |

Движок получает функции ввода и вывода параметрами, поэтому его можно тестировать без консоли.

## Тестирование

```bash
make lint   # PHP_CodeSniffer, стандарт PSR-12
make test   # PHPUnit
```

- **Unit-тесты** (`tests/GamesTest.php`): чистые функции на граничных значениях (ноль, отрицательные числа, неизвестный оператор), а также по 200 случайных раундов каждой игры с проверкой, что ответ соответствует вопросу.
- **Тесты движка** (`tests/EngineTest.php`): победа после трёх верных ответов, остановка на первой ошибке, точное сравнение ответа (`Yes` ≠ `yes`).
- **Сквозные тесты** (`tests/CliGamesTest.php`): бот запускает настоящие исполняемые файлы, читает вопросы из консоли и выигрывает каждую игру. Отдельно проверяются неверный ответ и ввод с символом `%`, который мог бы сломать форматирование вывода.

CI в GitHub Actions на каждом коммите запускает линтер и тесты на PHP 8.2 и 8.3.

---

Учебный проект [Хекслета](https://ru.hexlet.io), автор — Алевтина Тимеева ([@dandary](https://github.com/dandary)).
