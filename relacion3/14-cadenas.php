<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Funciones de cadenas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Funciones de cadenas</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="texto" class="form-label">Escribe una frase</label>
            <textarea id="texto" name="texto" class="form-control" required><?= htmlspecialchars(isset($_POST["texto"]) && is_string($_POST["texto"]) ? $_POST["texto"] : "", ENT_QUOTES, "UTF-8") ?></textarea>
            <button class="btn btn-primary mt-3">Analizar</button>
        </form>
        <?php
        function invertirTexto($texto)
        {
            $letras = preg_split("//u", $texto, -1, PREG_SPLIT_NO_EMPTY);
            return implode("", array_reverse($letras));
        }

        $texto = "";
        $enviado = $_SERVER["REQUEST_METHOD"] === "POST";
        if ($enviado && isset($_POST["texto"]) && is_string($_POST["texto"])) {
            $texto = trim($_POST["texto"]);
        }
        $textoNormalizado = function_exists("mb_strtolower") ? mb_strtolower($texto, "UTF-8") : strtolower($texto);
        $limpio = preg_replace("/[^\p{L}\p{N}]/u", "", $textoNormalizado);
        $limpioAlReves = invertirTexto($limpio);
        $textoAlReves = invertirTexto($texto);
        $palabras = preg_split("/\s+/u", $texto, -1, PREG_SPLIT_NO_EMPTY);
        $palabrasAlReves = implode(" ", array_reverse($palabras));
        preg_match_all("/./us", $texto, $caracteres);
        ?>
        <?php if ($enviado) { ?>
            <div class="alert alert-primary mt-4">Texto al revés: <?= htmlspecialchars($textoAlReves, ENT_QUOTES, "UTF-8") ?>. <?= $limpio === $limpioAlReves ? "Es palíndromo." : "No es palíndromo." ?></div>
            <div class="alert alert-secondary">Palabras al revés: <?= htmlspecialchars($palabrasAlReves, ENT_QUOTES, "UTF-8") ?></div>
            <div class="alert alert-success">Mayúsculas: <?= htmlspecialchars(strtoupper($texto), ENT_QUOTES, "UTF-8") ?><br>Minúsculas: <?= htmlspecialchars(strtolower($texto), ENT_QUOTES, "UTF-8") ?></div>
            <div class="alert alert-info">Caracteres con espacios: <?= count($caracteres[0]) ?><br>Palabras: <?= count($palabras) ?></div>
            <div class="alert alert-warning">crypt: <?= htmlspecialchars(crypt($texto, "relacion3"), ENT_QUOTES, "UTF-8") ?><br>md5: <?= md5($texto) ?><br>sha1: <?= sha1($texto) ?></div>
        <?php } ?>
    </main>
</body>
</html>
