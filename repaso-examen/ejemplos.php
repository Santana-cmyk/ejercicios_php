<?php
declare(strict_types=1);

function esPrimo(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    for ($divisor = 2; $divisor <= intdiv($n, $divisor); $divisor++) {
        if ($n % $divisor === 0) {
            return false;
        }
    }

    return true;
}

function factorial(int $n): int
{
    // 12! cabe incluso en un entero de 32 bits.
    if ($n < 0 || $n > 12) {
        throw new InvalidArgumentException('Introduce un entero entre 0 y 12.');
    }

    return $n <= 1 ? 1 : $n * factorial($n - 1);
}

function mcd(int $a, int $b): int
{
    while ($b !== 0) {
        [$a, $b] = [$b, $a % $b];
    }

    return $a;
}

function aBinario(int $n): string
{
    if ($n < 0) {
        throw new InvalidArgumentException('Introduce un natural.');
    }

    $restos = '';
    do {
        $restos .= (string) ($n % 2);
        $n = intdiv($n, 2);
    } while ($n > 0);

    return strrev($restos);
}

$primos = array_values(array_filter(range(0, 12), 'esPrimo'));
$cuadrados = array_map(fn(int $n): int => $n ** 2, $primos);

echo 'Primos de 0 a 12: ', implode(', ', $primos), PHP_EOL;
echo 'Sus cuadrados: ', implode(', ', $cuadrados), PHP_EOL;
printf("0! = %d, 5! = %d\n", factorial(0), factorial(5));
printf("MCD(48, 18) = %d, MCD(7, 0) = %d\n", mcd(48, 18), mcd(7, 0));
printf("0 → %s, 13 → %s en binario\n", aBinario(0), aBinario(13));
