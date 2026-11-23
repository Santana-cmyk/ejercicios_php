<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 17. Valida dos números naturales y permite mostrar el cociente, el resto o ambos mediante casillas de verificación.
*/
$dividendo = filter_var($_POST["dividendo"] ?? "", FILTER_VALIDATE_INT);
$divisor = filter_var($_POST["divisor"] ?? "", FILTER_VALIDATE_INT);
$mostrarCociente = ($_POST["cociente"] ?? "") === "1";
$mostrarResto = ($_POST["resto"] ?? "") === "1";
$error = "";

if ($dividendo === false || $dividendo < 0 || $divisor === false || $divisor < 1) {
    $error = "Introduce un dividendo entero no negativo y un divisor entero positivo.";
} elseif (!$mostrarCociente && !$mostrarResto) {
    $error = "Marca el cociente, el resto o ambos.";
} else {
    $cociente = intdiv($dividendo, $divisor);
    $resto = $dividendo % $divisor;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>División euclídea</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">División euclídea</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="../index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <p>División de <?= $dividendo ?> entre <?= $divisor ?>.</p>
            <ul class="list-group">
                <?php if ($mostrarCociente) { ?>
                    <li class="list-group-item">Cociente: <?= $cociente ?></li>
                <?php } ?>
                <?php if ($mostrarResto) { ?>
                    <li class="list-group-item">Resto: <?= $resto ?></li>
                <?php } ?>
            </ul>
        <?php } ?>
        <a class="btn btn-secondary mt-3" href="17-division.html">Volver al formulario</a>
    </main>
</body>
</html>
