<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 16. Valida un entero positivo y elige mediante botones de opción si quieres comprobar si es primo o mostrar sus divisores.
*/
$numero = filter_var($_POST["numero"] ?? "", FILTER_VALIDATE_INT);
$operacion = $_POST["operacion"] ?? "";
$error = "";
$divisores = [];

if ($numero === false || $numero < 1 || $numero > 1000000000) {
    $error = "Introduce un entero entre 1 y 1 000 000 000.";
} elseif ($operacion !== "primo" && $operacion !== "divisores") {
    $error = "Selecciona una operación.";
} else {
    for ($divisor = 1; $divisor * $divisor <= $numero; $divisor++) {
        if ($numero % $divisor === 0) {
            $divisores[] = $divisor;
            $otro = intdiv($numero, $divisor);
            if ($otro !== $divisor) {
                $divisores[] = $otro;
            }
        }
    }

    sort($divisores);
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Primos y divisores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Primos y divisores</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="../index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } elseif ($operacion === "divisores") { ?>
            <p class="alert alert-info">Divisores de <?= $numero ?>: <?= implode(", ", $divisores) ?>.</p>
        <?php } elseif (count($divisores) === 2) { ?>
            <p class="alert alert-info"><?= $numero ?> es primo.</p>
        <?php } else { ?>
            <p class="alert alert-info"><?= $numero ?> no es primo.</p>
        <?php } ?>
        <a class="btn btn-secondary mt-3" href="16-primos-divisores.html">Volver al formulario</a>
    </main>
</body>

</html>
