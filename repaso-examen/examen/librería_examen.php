<?php

function distanciaHamming(string $stringA, string $stringB, bool $caseSensitive = true): int
{
    // Separamos por caracteres UTF-8 para que una letra con tilde cuente una vez.
    $letrasA = preg_split('//u', $stringA, -1, PREG_SPLIT_NO_EMPTY);
    $letrasB = preg_split('//u', $stringB, -1, PREG_SPLIT_NO_EMPTY);

    if ($letrasA === false || $letrasB === false || count($letrasA) !== count($letrasB)) {
        return -1;
    }

    $distancia = 0;
    $longitud = count($letrasA);

    for ($i = 0; $i < $longitud; $i++) {
        $iguales = $letrasA[$i] === $letrasB[$i];

        if (!$caseSensitive && !$iguales) {
            // Escapamos la letra para compararla literalmente, ignorando mayúsculas.
            $patron = '/^' . preg_quote($letrasA[$i], '/') . '$/iuD';
            $iguales = preg_match($patron, $letrasB[$i]) === 1;
        }

        if (!$iguales) {
            $distancia++;
        }
    }

    return $distancia;
}
