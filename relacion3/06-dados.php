<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulación de dados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Simulación de dados</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="tiradas" class="form-label">Número de tiradas (1 a 1.000.000)</label>
            <input id="tiradas" name="tiradas" type="number" min="1" max="1000000" class="form-control" required>
            <button class="btn btn-primary mt-3">Lanzar dados</button>
        </form>
        <?php
        $tiradas = filter_input(INPUT_POST, "tiradas", FILTER_VALIDATE_INT);
        $resultados = [];

        if ($tiradas !== null && $tiradas !== false && $tiradas >= 1 && $tiradas <= 1000000) {
            $resultados = [
                "normal" => [0, 0, 0, 0, 0, 0],
                "trucado" => [0, 0, 0, 0, 0, 0]
            ];

            for ($i = 0; $i < $tiradas; $i++) {
                $resultadoNormal = mt_rand(1, 6);
                $resultados["normal"][$resultadoNormal - 1]++;

                $valorTrucado = mt_rand(1, 8);
                if ($valorTrucado <= 5) {
                    $resultadoTrucado = $valorTrucado;
                } else {
                    $resultadoTrucado = 6;
                }
                $resultados["trucado"][$resultadoTrucado - 1]++;
            }
        }
        ?>
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php if ($tiradas === null || $tiradas === false || $tiradas < 1 || $tiradas > 1000000) { ?>
                <div class="alert alert-danger mt-3">Introduce una cantidad válida de tiradas.</div>
            <?php } else { ?>
                <div class="row mt-4">
                    <?php foreach (["normal" => "Dado equiprobable", "trucado" => "Dado trucado"] as $tipo => $titulo) { ?>
                        <div class="col-md-6">
                            <h2 class="h4"><?= $titulo ?></h2>
                            <table class="table table-bordered">
                                <thead><tr><th>Resultado</th><th>Frecuencia</th><th>Porcentaje</th></tr></thead>
                                <tbody>
                                    <?php foreach ($resultados[$tipo] as $cara => $frecuencia) { ?>
                                        <tr>
                                            <td><?= $cara + 1 ?></td>
                                            <td><?= $frecuencia ?></td>
                                            <td><?= number_format($frecuencia * 100 / $tiradas, 2, ",", ".") ?> %</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        <?php } ?>
    </main>
</body>
</html>
