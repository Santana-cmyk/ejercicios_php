<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ordenación por burbuja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Ordenación por burbuja</h1>
        <?php
        function ordenarBurbuja(&$datos)
        {
            $cantidad = count($datos);
            for ($i = 0; $i < $cantidad - 1; $i++) {
                for ($j = 0; $j < $cantidad - $i - 1; $j++) {
                    if ($datos[$j] > $datos[$j + 1]) {
                        $temporal = $datos[$j];
                        $datos[$j] = $datos[$j + 1];
                        $datos[$j + 1] = $temporal;
                    }
                }
            }
        }

        $nombres = ["Pérez", "García", "López", "Márquez", "Álvarez", "Domínguez", "Ruíz", "Díaz"];
        $numeros = [8, 3, 10, 1, 6, 2];
        ordenarBurbuja($nombres);
        ordenarBurbuja($numeros);
        ?>
        <div class="alert alert-info">Nombres: <?= htmlspecialchars(implode(", ", $nombres), ENT_QUOTES, "UTF-8") ?></div>
        <div class="alert alert-success">Números: <?= htmlspecialchars(implode(", ", $numeros), ENT_QUOTES, "UTF-8") ?></div>
    </main>
</body>
</html>
