<?php

require_once __DIR__ . '/librería_examen.php';

$cadena1 = '';
$cadena2 = '';
$error = '';
$conMayusculas = null;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Comprobamos los campos antes de pasarlos a la función.
    $entrada1 = $_POST['cadena1'] ?? '';
    $entrada2 = $_POST['cadena2'] ?? '';
    $cadena1 = is_string($entrada1) ? $entrada1 : '';
    $cadena2 = is_string($entrada2) ? $entrada2 : '';

    if ($cadena1 === '' || $cadena2 === '') {
        $error = 'Introduce las dos cadenas.';
    } else {
        $sinMayusculas = distanciaHamming($cadena1, $cadena2, false);
        $conMayusculas = distanciaHamming($cadena1, $cadena2);

        if ($sinMayusculas === -1 || $conMayusculas === -1) {
            $error = 'Las cadenas deben ser texto válido y tener la misma longitud.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Distancia Hamming</title>
</head>
<body>
    <h1>Distancia Hamming</h1>
    <form method="post">
        <p>Introduce dos cadenas para calcular su distancia Hamming.</p>
        <?php // Escapamos al mostrar los campos para que se interpreten como texto. ?>
        <div>
            <label for="cadena1">Cadena 1:</label>
            <input type="text" id="cadena1" name="cadena1"
                   value="<?= htmlspecialchars($cadena1, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
        </div>
        <div>
            <label for="cadena2">Cadena 2:</label>
            <input type="text" id="cadena2" name="cadena2"
                   value="<?= htmlspecialchars($cadena2, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
        </div>
        <div>
            <button type="submit">Enviar</button>
        </div>
    </form>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($conMayusculas !== null): ?>
        <p>Sin distinguir mayúsculas: <?= $sinMayusculas ?></p>
        <p>Distinguiendo mayúsculas: <?= $conMayusculas ?></p>
    <?php endif; ?>
</body>
</html>
