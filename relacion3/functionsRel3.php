<?php
function intercambiar(&$valor1, &$valor2)
{
    $temporal = $valor1;
    $valor1 = $valor2;
    $valor2 = $temporal;
}

function invertirArray(&$datos)
{
    $izquierda = 0;
    $derecha = count($datos) - 1;

    while ($izquierda < $derecha) {
        intercambiar($datos[$izquierda], $datos[$derecha]);
        $izquierda++;
        $derecha--;
    }
}
?>
