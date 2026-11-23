<!--
  Nombre: Daniel Santana Bueno
  Curso: 2ºDAW
  Ejercicio: 18 - Máximo común divisor (MCD) con Euclides
  Descripción: Haz un programa en PHP que calcule el máximo común divisor de dos
                números naturales utilizando el algoritmo de Euclides
-->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MCD con Euclides</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">MCD con Euclides</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 1</a>
    </header>
    <main class="container py-4">
        <?php
        $a = 48;
        $b = 18;

        echo "<p>Valor de a: $a</p>";
        echo "<p>Valor de b: $b</p>";

        // Se trabaja con copias para no perder los valores originales
        $x = $a;
        $y = $b;

        while ($y != 0) {
            $resto = $x % $y;   // resto de la división
            $x = $y;            // el divisor pasa a ser el dividendo
            $y = $resto;        // el resto pasa a ser el divisor
        }

        // Al terminar, $x contiene el MCD
        echo "<p>El MCD de $a y $b es: $x</p>";
        ?>
    </main>
</body>

</html>