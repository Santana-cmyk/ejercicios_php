<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 14. Valida con JavaScript una nota entera entre 1 y 10 y muestra su calificación y una barra de progreso.
*/
$nota = filter_var($_POST["nota"] ?? "", FILTER_VALIDATE_INT);
$error = "";
$calificacion = "";

if ($nota === false || $nota < 1 || $nota > 10) {
    $error = "Introduce una nota entera entre 1 y 10.";
} else {
    switch ($nota) {
        case 10:
        case 9:
            $calificacion = "Sobresaliente";
            break;
        case 8:
        case 7:
            $calificacion = "Notable";
            break;
        case 6:
            $calificacion = "Bien";
            break;
        case 5:
            $calificacion = "Suficiente";
            break;
        default:
            $calificacion = "Suspenso";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calificación con barra de progreso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Calificación con barra de progreso</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="../index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <p>Nota: <?= $nota ?> de 10. <?= $calificacion ?>.</p>
            <div class="progress" role="progressbar" aria-label="Nota" aria-valuenow="<?= $nota ?>" aria-valuemin="0" aria-valuemax="10">
                <div class="progress-bar" style="width: <?= $nota * 10 ?>%"><?= $nota * 10 ?> %</div>
            </div>
        <?php } ?>
        <a class="btn btn-secondary mt-3" href="14-calificacion.html">Volver al formulario</a>
    </main>
</body>
</html>
