<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 18. Convierte un número natural de decimal a binario con un formulario Bootstrap.
*/
$numero = filter_var($_POST["numero"] ?? "", FILTER_VALIDATE_INT);
$error = "";
$binario = "0";

if ($numero === false || $numero < 0) {
    $error = "Introduce un número entero igual o mayor que cero.";
} elseif ($numero > 0) {
    $binario = "";
    for ($cociente = $numero; $cociente > 0; $cociente = intdiv($cociente, 2)) {
        $binario = ($cociente % 2) . $binario;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Decimal a binario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Decimal a binario</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="../index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <p class="alert alert-success"><?= $numero ?> en binario es <?= $binario ?>.</p>
        <?php } ?>
        <a class="btn btn-secondary mt-3" href="18-binario.html">Volver al formulario</a>
    </main>
</body>
</html>
