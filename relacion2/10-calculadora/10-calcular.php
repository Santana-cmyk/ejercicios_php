<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 10. Separa el formulario HTML de la calculadora del cálculo y la presentación del resultado en PHP.
*/
$datos = $_POST;
$numero1 = filter_var($datos["numero1"] ?? "", FILTER_VALIDATE_INT);
$numero2 = filter_var($datos["numero2"] ?? "", FILTER_VALIDATE_INT);
$operacion = $datos["operacion"] ?? "";
$error = "";

if ($numero1 === false || $numero2 === false) {
    $error = "Introduce dos números enteros.";
} elseif (($operacion === "division" || $operacion === "modulo") && $numero2 === 0) {
    $error = "El segundo número no puede ser cero para esta operación.";
} else {
    switch ($operacion) {
        case "suma":
            $resultado = $numero1 + $numero2;
            break;
        case "resta":
            $resultado = $numero1 - $numero2;
            break;
        case "multiplicacion":
            $resultado = $numero1 * $numero2;
            break;
        case "division":
            $resultado = $numero1 / $numero2;
            break;
        case "modulo":
            $resultado = $numero1 % $numero2;
            break;
        default:
            $error = "Selecciona una operación válida.";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultado de la calculadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Resultado de la calculadora</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="../index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <p class="alert alert-success mt-3">Resultado: <?= $resultado ?></p>
        <?php } ?>
        <a class="btn btn-secondary mt-3" href="10-calculadora.html">Volver al formulario</a>
    </main>
</body>
</html>
