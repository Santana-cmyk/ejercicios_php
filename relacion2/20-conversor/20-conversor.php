<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 20. Pide elegir la base de forma explícita y valida que la opción elegida sea binario, octal o hexadecimal.
*/
$numero = filter_var($_POST["numero"] ?? "", FILTER_VALIDATE_INT);
$base = $_POST["base"] ?? "";
$error = "";

if ($numero === false || $numero < 0) {
    $error = "Introduce un número entero igual o mayor que cero.";
} elseif ($base !== "2" && $base !== "8" && $base !== "16") {
    $error = "Selecciona una base válida.";
} else {
    $resultado = match ($base) {
        "2" => decbin($numero),
        "8" => decoct($numero),
        "16" => strtoupper(dechex($numero))
    };
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conversor de bases</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Conversor de bases</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="../index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <p class="alert alert-success"><?= $numero ?> en base <?= $base ?> es <?= $resultado ?>.</p>
        <?php } ?>
        <a class="btn btn-secondary mt-3" href="20-conversor.html">Volver al formulario</a>
    </main>
</body>
</html>
