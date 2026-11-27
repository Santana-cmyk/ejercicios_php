<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Palabra más larga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Palabra más larga</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="texto" class="form-label">Escribe una frase</label>
            <textarea id="texto" name="texto" class="form-control" required><?= htmlspecialchars(isset($_POST["texto"]) && is_string($_POST["texto"]) ? $_POST["texto"] : "", ENT_QUOTES, "UTF-8") ?></textarea>
            <button class="btn btn-primary mt-3">Buscar</button>
        </form>
        <?php
        $texto = "";
        $palabraLarga = "";
        $enviado = $_SERVER["REQUEST_METHOD"] === "POST";
        if ($enviado && isset($_POST["texto"]) && is_string($_POST["texto"])) {
            $texto = trim($_POST["texto"]);
            $palabras = preg_split("/\s+/u", $texto, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($palabras as $palabra) {
                preg_match_all("/./us", $palabra, $letras);
                preg_match_all("/./us", $palabraLarga, $letrasLargas);
                if (count($letras[0]) > count($letrasLargas[0])) {
                    $palabraLarga = $palabra;
                }
            }
        }
        ?>
        <?php if ($enviado) { ?>
            <div class="alert alert-info mt-3"><?= $palabraLarga === "" ? "No has escrito palabras." : "La palabra más larga es: " . htmlspecialchars($palabraLarga, ENT_QUOTES, "UTF-8") ?></div>
        <?php } ?>
    </main>
</body>
</html>
