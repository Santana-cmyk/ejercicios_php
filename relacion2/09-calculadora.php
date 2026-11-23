<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 9. Procesa y muestra el resultado de la calculadora en el mismo documento.
*/
$enviado = ($_SERVER["REQUEST_METHOD"] ?? "") === "POST";
$datos = $_POST;
$numero1 = filter_var($datos["numero1"] ?? "", FILTER_VALIDATE_INT);
$numero2 = filter_var($datos["numero2"] ?? "", FILTER_VALIDATE_INT);
$operacion = $datos["operacion"] ?? "";
$error = "";

if ($numero1 === false || $numero2 === false) {
    $error = "Introduce dos números enteros.";
} elseif (($operacion === "division" || $operacion === "modulo") && $numero2 === 0) {
    $error = "El segundo número no puede ser cero para esta operación.";
} else {
    $resultado = match ($operacion) {
        "suma" => $numero1 + $numero2,
        "resta" => $numero1 - $numero2,
        "multiplicacion" => $numero1 * $numero2,
        "division" => $numero1 / $numero2,
        "modulo" => $numero1 % $numero2,
        default => null
    };
    if ($resultado === null) {
        $error = "Selecciona una operación válida.";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora en la misma página</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Calculadora en la misma página</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <form action="" method="post">
            <div class="mb-3">
                <label for="numero1" class="form-label">Primer número</label>
                <input type="number" class="form-control" id="numero1" name="numero1" step="1" required>
            </div>
            <div class="mb-3">
                <label for="numero2" class="form-label">Segundo número</label>
                <input type="number" class="form-control" id="numero2" name="numero2" step="1" required>
            </div>
            <div class="mb-3">
                <label for="operacion" class="form-label">Operación</label>
                <select class="form-select" name="operacion" id="operacion" required>
                    <option value="" selected disabled>Selecciona operación</option>
                    <option value="suma">+</option>
                    <option value="resta">−</option>
                    <option value="multiplicacion">×</option>
                    <option value="division">÷</option>
                    <option value="modulo">%</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>
        <?php if ($enviado) { ?>
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <p class="alert alert-success mt-3">Resultado: <?= $resultado ?></p>
        <?php } ?>
        <?php } ?>
    </main>
</body>
</html>
