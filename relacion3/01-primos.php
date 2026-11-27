<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Números primos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Números primos</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>" class="mb-3">
            <label for="numero" class="form-label">Introduce un número natural</label>
            <input id="numero" name="numero" type="number" min="1" class="form-control" required>
            <button class="btn btn-primary mt-3">Mostrar primos</button>
        </form>
        <?php
        function esPrimo($numero)
        {
            if ($numero < 2) {
                return false;
            }

            for ($i = 2; $i * $i <= $numero; $i++) {
                if ($numero % $i == 0) {
                    return false;
                }
            }

            return true;
        }

        $primos = [];
        $numero = filter_input(INPUT_POST, "numero", FILTER_VALIDATE_INT);
        if ($numero !== null && $numero !== false && $numero >= 1) {
            for ($i = 1; $i <= $numero; $i++) {
                if (esPrimo($i)) {
                    $primos[] = $i;
                }
            }
        }
        ?>
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php if ($numero === null || $numero === false || $numero < 1) { ?>
                <div class="alert alert-danger">Introduce un número natural válido.</div>
            <?php } else { ?>
                <div class="alert alert-success">Números primos: <?= htmlspecialchars(implode(", ", $primos), ENT_QUOTES, "UTF-8") ?></div>
            <?php } ?>
        <?php } ?>
    </main>
</body>

</html>