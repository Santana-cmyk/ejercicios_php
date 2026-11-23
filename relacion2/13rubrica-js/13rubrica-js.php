<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 13. Calcula la nota ponderada de cuatro evaluaciones y valida las notas con JavaScript.
*/
$pesos = ["inicial" => 0.10, "primera" => 0.20, "segunda" => 0.30, "tercera" => 0.40];
$error = "";
$notaFinal = 0;

foreach ($pesos as $evaluacion => $peso) {
    $nota = $_POST[$evaluacion] ?? "";

    if (!is_numeric($nota) || $nota < 0 || $nota > 10) {
        $error = "Todas las notas deben estar entre 0 y 10.";
        break;
    }

    $notaFinal += $nota * $peso;
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rúbrica de calificaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Rúbrica de calificaciones</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="../index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <p class="alert alert-info">Nota final: <?= number_format($notaFinal, 2, ",", ".") ?>. <?= $notaFinal >= 5 ? "Aprobado" : "Suspenso" ?>.</p>
        <?php } ?>
        <a class="btn btn-secondary mt-3" href="13rubrica-js.html">Volver al formulario</a>
    </main>
</body>

</html>