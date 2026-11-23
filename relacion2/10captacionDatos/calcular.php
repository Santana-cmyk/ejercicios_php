<!--
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: Calcula y muestra la nota ponderada con los datos recibidos del formulario.
-->
<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Resultado de la rúbrica</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet" />
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Rúbrica de calificaciones</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver al formulario</a>
    </header>

    <main class="container py-4">
        <?php
        $enviado = ($_SERVER["REQUEST_METHOD"] ?? "") === "POST";
        $error = "";
        if ($enviado) {
            $rubrica = [
                "inicial" => 0.10,
                "primera" => 0.20,
                "segunda" => 0.30,
                "tercera" => 0.40
            ];

            $notaFinal = 0;
            foreach ($rubrica as $evaluacion => $peso) {
                $nota = $_POST[$evaluacion] ?? "";
                if (!is_numeric($nota) || $nota < 0 || $nota > 10) {
                    $error = "Todas las notas deben estar entre 0 y 10.";
                    break;
                }
                $notaFinal += $nota * $peso;
            }
        }
        ?>
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger"><?= $error ?></p>
        <?php } elseif ($enviado) { ?>
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Resultado</h2>
                    <p>Nota final: <?= number_format($notaFinal, 2, ",", ".") ?></p>
                    <?php if ($notaFinal >= 5) { ?>
                        <div class="alert alert-success" role="alert">¡Has aprobado!</div>
                    <?php } else { ?>
                        <div class="alert alert-danger" role="alert">Has suspendido.</div>
                    <?php } ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="alert alert-info" role="alert">
                Accede desde el formulario para calcular la nota.
            </div>
        <?php } ?>
    </main>
</body>

</html>
