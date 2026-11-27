<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factorial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Factorial iterativo y recursivo</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="numero" class="form-label">Número entre 0 y 12</label>
            <input id="numero" name="numero" type="number" min="0" max="12" class="form-control" required>
            <button class="btn btn-primary mt-3">Calcular</button>
        </form>
        <?php
        function factorialIterativo($numero)
        {
            $resultado = 1;
            for ($i = 2; $i <= $numero; $i++) {
                $resultado *= $i;
            }
            return $resultado;
        }

        function factorialRecursivo($numero)
        {
            if ($numero <= 1) {
                return 1;
            }
            return $numero * factorialRecursivo($numero - 1);
        }

        $numero = filter_input(INPUT_POST, "numero", FILTER_VALIDATE_INT);
        ?>
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php if ($numero === null || $numero === false || $numero < 0 || $numero > 12) { ?>
                <div class="alert alert-danger mt-3">Introduce un número entre 0 y 12.</div>
            <?php } else { ?>
                <div class="alert alert-success mt-3">Iterativo: <?= factorialIterativo($numero) ?><br>Recursivo: <?= factorialRecursivo($numero) ?></div>
            <?php } ?>
        <?php } ?>
    </main>
</body>
</html>
