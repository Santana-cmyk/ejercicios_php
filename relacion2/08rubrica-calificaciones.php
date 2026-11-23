<!--
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: Calcula y muestra una nota ponderada a partir de cuatro notas de ejemplo.
-->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rúbrica de calificaciones</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet" />
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Rúbrica de calificaciones</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 2</a>
    </header>
    <?php
    $rubrica = [
        "inicial" => 0.10,
        "primera" => 0.20,
        "segunda" => 0.30,
        "tercera" => 0.40
    ];

    $notasAna = [
        "inicial" => 6,
        "primera" => 8,
        "segunda" => 7,
        "tercera" => 10
    ];

    $notaFinal = 0;
    ?>

    <main class="container py-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Calificaciones</h4>
                <p class="card-text">Notas de Ana</p>
                <?php
                foreach ($rubrica as $evaluacion => $peso) {
                    $nota = $notasAna[$evaluacion];
                    $notaFinal += $nota * $peso;
                    echo "<p>Evaluación $evaluacion: nota $nota (peso " . ($peso * 100) . " %)</p>";
                }

                echo "<p>La nota final de Ana es: $notaFinal</p>";


                if ($notaFinal >= 5) {
                    echo '<div class="alert alert-success">
                            ¡Ana ha aprobado!
                         </div>';
                } else {
                    echo '<div class="alert alert-danger">
                            Ana ha suspendido
                         </div>';
                }
                ?>
            </div>
        </div>


        <div class="card">

        </div>
    </main>

</body>

</html>