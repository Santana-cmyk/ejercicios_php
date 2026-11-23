<?php
/*
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 15. Valida el número con JavaScript y calcula y muestra los pasos del factorial en la misma página.
*/
$enviado = ($_SERVER["REQUEST_METHOD"] ?? "") === "POST";
$numero = filter_var($_POST["numero"] ?? "", FILTER_VALIDATE_INT);
$error = "";
$factorial = 1;
$pasos = [];

if ($enviado) {
    if ($numero === false || $numero < 0 || $numero > 20) {
        $error = "Introduce un número entero entre 0 y 20.";
    } else {
        for ($factor = 1; $factor <= $numero; $factor++) {
            $anterior = $factorial;
            $factorial *= $factor;
            $pasos[] = "$anterior × $factor = $factorial";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Factorial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Factorial</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <form action="" method="post" novalidate>
            <div class="mb-3">
                <label for="numero" class="form-label">Número natural (hasta 20)</label>
                <input type="number" class="form-control" id="numero" name="numero" min="0" max="20" required>
            </div>
            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>
        <p id="error" class="alert alert-danger mt-3 d-none" role="alert"></p>
        <script>
            const formulario = document.querySelector("form");
            const error = document.getElementById("error");

            formulario.addEventListener("submit", function (evento) {
                error.classList.add("d-none");

                const texto = document.getElementById("numero").value.trim();
                const numero = Number(texto);

                if (texto === "" || !Number.isSafeInteger(numero) || numero < 0 || numero > 20) {
                    evento.preventDefault();
                    error.textContent = "Introduce un número entero entre 0 y 20.";
                    error.classList.remove("d-none");
                }
            });
        </script>
        <?php if ($enviado) { ?>
        <?php if ($error !== "") { ?>
            <p class="alert alert-danger mt-3"><?= $error ?></p>
        <?php } else { ?>
            <ol class="mt-3">
                <?php foreach ($pasos as $paso) { ?>
                    <li><?= $paso ?></li>
                <?php } ?>
            </ol>
            <p class="alert alert-success"><?= $numero ?>! = <?= $factorial ?></p>
        <?php } ?>
        <?php } ?>
    </main>
</body>
</html>
