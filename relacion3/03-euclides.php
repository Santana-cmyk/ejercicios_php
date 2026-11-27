<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Algoritmo de Euclides</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">División y MCD de Euclides</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="dividendo" class="form-label">Dividendo</label>
            <input id="dividendo" name="dividendo" type="number" min="0" max="10000" class="form-control mb-3" required>
            <label for="divisor" class="form-label">Divisor</label>
            <input id="divisor" name="divisor" type="number" min="1" max="10000" class="form-control" required>
            <button class="btn btn-primary mt-3">Calcular</button>
        </form>
        <?php
        function divisionEuclides($dividendo, $divisor)
        {
            $cociente = 0;
            $resto = $dividendo;
            while ($resto >= $divisor) {
                $resto -= $divisor;
                $cociente++;
            }
            return ["cociente" => $cociente, "resto" => $resto];
        }

        function divisionEuclidesRecursiva($dividendo, $divisor)
        {
            if ($dividendo < $divisor) {
                return ["cociente" => 0, "resto" => $dividendo];
            }
            $resultado = divisionEuclidesRecursiva($dividendo - $divisor, $divisor);
            $resultado["cociente"]++;
            return $resultado;
        }

        function mcdEuclides($numero1, $numero2)
        {
            while ($numero2 != 0) {
                $resto = $numero1 % $numero2;
                $numero1 = $numero2;
                $numero2 = $resto;
            }
            return $numero1;
        }

        function mcdEuclidesRecursivo($numero1, $numero2)
        {
            if ($numero2 == 0) {
                return $numero1;
            }
            return mcdEuclidesRecursivo($numero2, $numero1 % $numero2);
        }

        $dividendo = filter_input(INPUT_POST, "dividendo", FILTER_VALIDATE_INT);
        $divisor = filter_input(INPUT_POST, "divisor", FILTER_VALIDATE_INT);
        ?>
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php if ($dividendo === null || $dividendo === false || $divisor === null || $divisor === false || $dividendo < 0 || $dividendo > 10000 || $divisor < 1 || $divisor > 10000) { ?>
                <div class="alert alert-danger mt-3">Introduce dos números válidos y un divisor mayor que cero.</div>
            <?php } else { ?>
                <?php $division = divisionEuclides($dividendo, $divisor); ?>
                <?php $divisionRecursiva = divisionEuclidesRecursiva($dividendo, $divisor); ?>
                <div class="alert alert-success mt-3">
                    División: <?= $division["cociente"] ?>, resto <?= $division["resto"] ?><br>
                    División recursiva: <?= $divisionRecursiva["cociente"] ?>, resto <?= $divisionRecursiva["resto"] ?><br>
                    MCD: <?= mcdEuclides($dividendo, $divisor) ?><br>
                    MCD recursivo: <?= mcdEuclidesRecursivo($dividendo, $divisor) ?>
                </div>
            <?php } ?>
        <?php } ?>
    </main>
</body>
</html>
