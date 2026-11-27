<?php
function esPrimo($numero)
{
    if ($numero < 2) {
        return false;
    }

    for ($i = 2; $i * $i <= $numero; $i++) {
        if ($numero % $i == 0) {
            return false;
        }
    }

    return true;
}

function factorialIterativo($numero)
{
    $resultado = 1;

    for ($i = 2; $i <= $numero; $i++) {
        $resultado *= $i;
    }

    return $resultado;
}

function factorialRecursivo($numero)
{
    if ($numero <= 1) {
        return 1;
    }

    return $numero * factorialRecursivo($numero - 1);
}

function divisionEuclides($dividendo, $divisor)
{
    $cociente = 0;
    $resto = $dividendo;

    while ($resto >= $divisor) {
        $resto -= $divisor;
        $cociente++;
    }

    return ["cociente" => $cociente, "resto" => $resto];
}

function divisionEuclidesRecursiva($dividendo, $divisor)
{
    if ($dividendo < $divisor) {
        return ["cociente" => 0, "resto" => $dividendo];
    }

    $resultado = divisionEuclidesRecursiva($dividendo - $divisor, $divisor);
    $resultado["cociente"]++;

    return $resultado;
}

function mcdEuclides($numero1, $numero2)
{
    while ($numero2 != 0) {
        $resto = $numero1 % $numero2;
        $numero1 = $numero2;
        $numero2 = $resto;
    }

    return $numero1;
}

function mcdEuclidesRecursivo($numero1, $numero2)
{
    if ($numero2 == 0) {
        return $numero1;
    }

    return mcdEuclidesRecursivo($numero2, $numero1 % $numero2);
}
?>
