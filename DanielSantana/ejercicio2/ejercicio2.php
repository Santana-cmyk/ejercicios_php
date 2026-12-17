<?php
$enviado = ($_SERVER["REQUEST_METHOD"] ?? "") === "POST";
$operacion = filter_var($datos["operacion"] ?? "", FILTER_VALIDATE_INT);
$numero = filter_var($datos["numero"] ?? "", FILTER_VALIDATE_INT);
$seleccion = filter_var($datos["seleccion"] ?? "", FILTER_VALIDATE_INT);
$error = "";
if ($numero < 0 && $numero > 20) {
    $error = "El numero debe ser postivo y menor o igual a 20";
} else {
    switch ($seleccion) {
        case "sumaPares":
            $resultado = sumaPares($numero);
            break;
        case "primo":
            $resultado = esPrimo($numero);
            break;
        case "potencia":
            $resultado = 0;
            break;
        default:
            $error = "Selecciona una operación válida.";
    }
}



function esPrimo(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    for ($divisor = 2; $divisor <= intdiv($n, $divisor); $divisor++) {
        if ($n % $divisor === 0) {
            return false;
        }
    }

    return true;
}

function sumaPares(int $n): int
{
    $solucion = 0;
    $suma = 0;
    for ($i = 1; $i <= $n; $i + 1) {
        if ($i % 2 == 0) {
            $solucion = $suma + $i;
        }
    }

    return $solucion;
}
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Resultados </h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
    </header>
    <main class="container py-4">
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <p class="alert alert-success mt-3">Resultado: <?= $resultado ?></p>
        <?php } ?>
        <a class="btn btn-secondary mt-3" href="ejercicio2.html">Volver al formulario</a>
    </main>
</body>

</html>