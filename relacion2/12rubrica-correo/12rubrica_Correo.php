<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 12. Pide el nombre, el correo y las notas de cuatro evaluaciones. Valida el formulario con HTML y calcula la nota ponderada.
*/
$rubrica = [
    "inicial" => 0.10,
    "primera" => 0.20,
    "segunda" => 0.30,
    "tercera" => 0.40
];

$enviado = ($_SERVER["REQUEST_METHOD"] ?? "") === "POST";
$nombre = "";
$correo = "";
$notas = [];
$errores = [];
$notaFinal = 0;

if ($enviado) {
    if (isset($_POST["nombre"]) && is_string($_POST["nombre"])) {
        $nombre = trim($_POST["nombre"]);
    }
    if (isset($_POST["correo"]) && is_string($_POST["correo"])) {
        $correo = trim($_POST["correo"]);
    }

    if ($nombre === "") {
        $errores[] = "Introduce el nombre.";
    }

    if (filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
        $errores[] = "Introduce un correo electrónico válido.";
    }

    foreach ($rubrica as $evaluacion => $peso) {
        $valor = $_POST[$evaluacion] ?? "";

        if (!is_numeric($valor) || $valor < 0 || $valor > 10) {
            $errores[] = "La nota de " . ucfirst($evaluacion) . " debe estar entre 0 y 10.";
        } else {
            $notas[$evaluacion] = $valor;
            $notaFinal += $valor * $peso;
        }
    }
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rúbrica de calificaciones</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Rúbrica de calificaciones</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="../index.html">Volver a la relación 2</a>
    </header>

    <main class="container py-4">
        <div class="card">
            <div class="card-body">
                <a class="btn btn-secondary" href="12rubrica-correo.html">Volver al formulario</a>

                <?php if ($enviado && $errores !== []) { ?>
                    <div class="alert alert-danger mt-3" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errores as $error) { ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php } elseif ($enviado) { ?>
                    <div class="card mt-4">
                        <div class="card-body">
                            <h3 class="h5 card-title">Resultado de <?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?></h3>
                            <p>
                                Correo:
                                <a href="mailto:<?= htmlspecialchars($correo, ENT_QUOTES, "UTF-8") ?>">
                                    <?= htmlspecialchars($correo, ENT_QUOTES, "UTF-8") ?>
                                </a>
                            </p>
                            <ul class="list-group list-group-flush mb-3">
                                <?php foreach ($rubrica as $evaluacion => $peso) { ?>
                                    <li class="list-group-item">
                                        <span><?= ucfirst($evaluacion) ?> (<?= $peso * 100 ?> %)</span>
                                        <strong><?= number_format($notas[$evaluacion], 2, ",", ".") ?></strong>
                                    </li>
                                <?php } ?>
                                <li class="list-group-item list-group-item-primary">
                                    <strong>Nota final</strong>
                                    <strong><?= number_format($notaFinal, 2, ",", ".") ?></strong>
                                </li>
                            </ul>
                            <?php if ($notaFinal >= 5) { ?>
                                <div class="alert alert-success mb-0" role="status">Ha aprobado.</div>
                            <?php } else { ?>
                                <div class="alert alert-danger mb-0" role="status">Ha suspendido.</div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </main>
</body>

</html>
