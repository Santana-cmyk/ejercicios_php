<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Palabras en orden inverso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Palabras en orden inverso</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="texto" class="form-label">Escribe una frase</label>
            <textarea id="texto" name="texto" class="form-control" required><?= htmlspecialchars(isset($_POST["texto"]) && is_string($_POST["texto"]) ? $_POST["texto"] : "", ENT_QUOTES, "UTF-8") ?></textarea>
            <button class="btn btn-primary mt-3">Invertir</button>
        </form>
        <?php
        $texto = "";
        $palabrasInvertidas = [];
        $enviado = $_SERVER["REQUEST_METHOD"] === "POST";
        if ($enviado && isset($_POST["texto"]) && is_string($_POST["texto"])) {
            $texto = trim($_POST["texto"]);
            $palabras = preg_split("/\s+/u", $texto, -1, PREG_SPLIT_NO_EMPTY);
            $palabrasInvertidas = array_reverse($palabras);
        }
        ?>
        <?php if ($enviado) { ?>
            <div class="alert alert-info mt-3"><?= htmlspecialchars(implode(" ", $palabrasInvertidas), ENT_QUOTES, "UTF-8") ?></div>
        <?php } ?>
    </main>
</body>
</html>
