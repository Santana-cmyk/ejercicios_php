<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Opciones de texto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Mayúsculas y minúsculas</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>" onsubmit="return comprobarOpciones()">
            <label for="texto" class="form-label">Texto</label>
            <input id="texto" name="texto" class="form-control" required>
            <div class="form-check mt-3">
                <input class="form-check-input" type="checkbox" name="opciones[]" value="mayusculas" id="mayusculas">
                <label class="form-check-label" for="mayusculas">Mostrar en mayúsculas</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="opciones[]" value="minusculas" id="minusculas">
                <label class="form-check-label" for="minusculas">Mostrar en minúsculas</label>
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
        ?>
        <div id="aviso" class="alert alert-warning mt-3 d-none">Elige al menos una opción.</div>
        <?php if ($enviado) { ?>
            <?php if ($texto === "" || count(array_intersect($opciones, ["mayusculas", "minusculas"])) === 0) { ?>
                <div class="alert alert-danger mt-3">Introduce un texto y elige una opción.</div>
            <?php } else { ?>
                <?php if (in_array("mayusculas", $opciones, true)) { ?><div class="alert alert-success"><?= htmlspecialchars(strtoupper($texto), ENT_QUOTES, "UTF-8") ?></div><?php } ?>
                <?php if (in_array("minusculas", $opciones, true)) { ?><div class="alert alert-info"><?= htmlspecialchars(strtolower($texto), ENT_QUOTES, "UTF-8") ?></div><?php } ?>
            <?php } ?>
        <?php } ?>
    </main>
    <script>
        function comprobarOpciones() {
            var elegidas = document.querySelectorAll('input[name="opciones[]"]:checked').length;
            document.getElementById("aviso").classList.toggle("d-none", elegidas > 0);
            return elegidas > 0;
        }
    </script>
</body>
</html>
