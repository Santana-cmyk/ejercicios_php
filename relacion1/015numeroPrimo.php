<!--
  Nombre: Daniel Santana Bueno
  Curso: 2ºDAW
  Ejercicio: 15 - ¿Es primo?
  Descripción: Haz un programa php que te diga si un número entero y positivo es primo
               o no
 
-->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¿Tu número es primo?</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">¿El número es primo?</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 1</a>
    </header>
    <main class="container py-4">

        <?php
        $n = 97;
        $esPrimo = true;   // se supone primo hasta que se demuestre lo contrario

        echo "<p>Valor en la variable: $n</p>";

        if ($n < 2) {
            // 0, 1 y los negativos no son primos
            $esPrimo = false;
        } else {
            $raiz = sqrt($n);
            for ($i = 2; $i <= $raiz; $i++) {
                if ($n % $i == 0) {   // % devuelve el resto de la división
                    $esPrimo = false;
                    break;            // ya no hace falta seguir buscando
                }
            }
        }

        // El resultado se muestra una sola vez, al final
        if ($esPrimo) {
            echo "<p>$n es primo</p>";
        } else {
            echo "<p>$n no es primo</p>";
        }
        ?>
    </main>
</body>

</html>