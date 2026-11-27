<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Una opción de texto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Elige solo una opción</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>" onsubmit="return comprobarOpcion()">
            <label for="texto" class="form-label">Texto</label>
            <input id="texto" name="texto" class="form-control" required>
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" name="opciones[]" value="mayusculas" id="mayusculas">
                <label class="form-check-label" for="mayusculas">Mayúsculas</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="opciones[]" value="minusculas" id="minusculas">
                <label class="form-check-label" for="minusculas">Minúsculas</label>
            </div>
            <button class="btn btn-primary mt-3">Mostrar</button>
        </form>
        <?php
        $texto = "";
        $opciones = [];
        $enviado = $_SERVER["REQUEST_METHOD"] === "POST";
        if ($enviado) {
            $texto = isset($_POST["texto"]) && is_string($_POST["texto"]) ? trim($_POST["texto"]) : "";
            $opciones = isset($_POST["opciones"]) && is_array($_POST["opciones"]) ? $_POST["opciones"] : [];
        }
        $opcion = count($opciones) === 1 && isset($opciones[0]) && is_string($opciones[0]) ? $opciones[0] : "";
        ?>
        <div id="aviso" class="alert alert-warning mt-3 d-none">Marca exactamente una opción.</div>
        <?php if ($enviado) { ?>
            <?php if ($texto === "" || !in_array($opcion, ["mayusculas", "minusculas"], true)) { ?>
                <div class="alert alert-danger mt-3">Introduce el texto y selecciona una sola opción.</div>
            <?php } else { ?>
                <div class="alert alert-success mt-3"><?= htmlspecialchars($opcion === "mayusculas" ? strtoupper($texto) : strtolower($texto), ENT_QUOTES, "UTF-8") ?></div>
            <?php } ?>
        <?php } ?>
    </main>
    <script>
        function comprobarOpcion() {
            var elegidas = document.querySelectorAll('input[name="opciones[]"]:checked').length;
            document.getElementById("aviso").classList.toggle("d-none", elegidas === 1);
            return elegidas === 1;
        }
    </script>
</body>
</html>
