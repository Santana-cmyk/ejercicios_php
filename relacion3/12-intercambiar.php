<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Intercambiar e invertir arrays</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Intercambiar e invertir arrays</h1>
        <?php
        require_once "functionsRel3.php";
        $datos = ["rojo", "verde", "azul", "amarillo", "blanco"];
        invertirArray($datos);
        ?>
        <p>Array invertido: <?= htmlspecialchars(implode(", ", $datos), ENT_QUOTES, "UTF-8") ?></p>
        <p>Funciones guardadas en functionsRel3.php.</p>
    </main>
</body>
</html>
