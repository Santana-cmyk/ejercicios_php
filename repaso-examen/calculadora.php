<?php
declare(strict_types=1);

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$operaciones = [
    'sumar' => 'Sumar',
    'restar' => 'Restar',
    'multiplicar' => 'Multiplicar',
    'dividir' => 'Dividir',
    'resto' => 'Resto',
];
$textoA = '';
$textoB = '';
$op = 'sumar';
$error = '';
$resultado = null;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $textoA = is_string($_POST['a'] ?? null) ? trim($_POST['a']) : '';
    $textoB = is_string($_POST['b'] ?? null) ? trim($_POST['b']) : '';
    $op = is_string($_POST['op'] ?? null) ? $_POST['op'] : '';
    $rango = ['options' => ['min_range' => -10000, 'max_range' => 10000]];
    $a = filter_var($textoA, FILTER_VALIDATE_INT, $rango);
    $b = filter_var($textoB, FILTER_VALIDATE_INT, $rango);

    if ($a === false || $b === false) {
        $error = 'Escribe dos enteros entre −10000 y 10000.';
    } elseif (!isset($operaciones[$op])) {
        $error = 'Elige una operación válida.';
    } elseif (($op === 'dividir' || $op === 'resto') && $b === 0) {
        $error = 'El divisor debe ser distinto de cero.';
    } else {
        $resultado = match ($op) {
            'sumar' => $a + $b,
            'restar' => $a - $b,
            'multiplicar' => $a * $b,
            'dividir' => $a / $b,
            'resto' => $a % $b,
        };
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora de repaso</title>
</head>
<body>
    <main>
        <h1>Calculadora de repaso</h1>
        <form method="post">
            <label>
                Primer entero
                <input name="a" type="number" step="1" min="-10000" max="10000"
                       value="<?= escapar($textoA) ?>" required>
            </label>
            <label>
                Segundo entero
                <input name="b" type="number" step="1" min="-10000" max="10000"
                       value="<?= escapar($textoB) ?>" required>
            </label>
            <label>
                Operación
                <select name="op">
                    <?php foreach ($operaciones as $clave => $etiqueta): ?>
                        <option value="<?= escapar($clave) ?>" <?= $op === $clave ? 'selected' : '' ?>>
                            <?= escapar($etiqueta) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit">Calcular</button>
        </form>

        <?php if ($error !== ''): ?>
            <p role="alert"><?= escapar($error) ?></p>
        <?php elseif ($resultado !== null): ?>
            <p>Resultado: <?= escapar((string) $resultado) ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
