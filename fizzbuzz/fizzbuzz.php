<?php

$min = 1;
$max = $argv[1] ?? 30;

validateInput($max);
fizzBuzz($min, $max);

function validateInput(int|string $max): void
{
    if (!is_numeric($max)) {
        throw new InvalidArgumentException('Invalid input, please provide an integer.');
    }
}

function fizzBuzz(int $min, int|string $max): void
{
    $current = $min;
    while ($current <= $max) {
        echo evaluate($current);
        echo "\n";
        $current++;
    }
}

function evaluate(int $number): string
{
    return match (true) {
        $number % 15 === 0 => 'FizzBuzz',
        $number % 3 === 0 => 'Fizz',
        $number % 5 === 0 => 'Buzz',
        default => (string)$number,
    };
}
