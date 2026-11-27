<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Funciones anónimas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Circunferencia, círculo y esfera</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="radio" class="form-label">Radio positivo</label>
            <input id="radio" name="radio" type="number" min="0.01" step="any" class="form-control" required>
            <button class="btn btn-primary mt-3">Calcular</button>
        </form>
        <?php
        $radio = filter_input(INPUT_POST, "radio", FILTER_VALIDATE_FLOAT);
        $circunferencia = function ($radio) {
            return 2 * pi() * $radio;
        };
        $circulo = function ($radio) {
            return pi() * $radio * $radio;
        };
        $esfera = function ($radio) {
            return 4 / 3 * pi() * $radio * $radio * $radio;
        };
        ?>
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php if ($radio === null || $radio === false || $radio <= 0) { ?>
                <div class="alert alert-danger mt-3">Introduce un radio mayor que cero.</div>
            <?php } else { ?>
                <div class="alert alert-success mt-3">
                    Longitud: <?= number_format($circunferencia($radio), 2, ",", ".") ?><br>
                    Área: <?= number_format($circulo($radio), 2, ",", ".") ?><br>
                    Volumen: <?= number_format($esfera($radio), 2, ",", ".") ?>
                </div>
            <?php } ?>
        <?php } ?>
    </main>
</body>
</html>
