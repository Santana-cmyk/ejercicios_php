<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Funciones flecha y match</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Funciones flecha y match</h1>
        <p>Las funciones flecha expresan una función corta en una sola expresión.</p>
        <p>Longitud de circunferencia de radio 2: <?= number_format($circunferencia(2), 2, ",", ".") ?></p>
        <p>Área del círculo de radio 2: <?= number_format($circulo(2), 2, ",", ".") ?></p>
        <p>Volumen de la esfera de radio 2: <?= number_format($esfera(2), 2, ",", ".") ?></p>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="opcion" class="form-label">Elige una opción</label>
            <select id="opcion" name="opcion" class="form-select">
                <option value="">Ninguna</option>
                <option value="primero">Primero</option>
                <option value="segundo">Segundo</option>
            </select>
            <button class="btn btn-primary mt-3">Comparar</button>
        </form>
        <?php
        $circunferencia = fn($radio) => 2 * pi() * $radio;
        $circulo = fn($radio) => pi() * $radio * $radio;
        $esfera = fn($radio) => 4 / 3 * pi() * $radio * $radio * $radio;
        $opcion = isset($_POST["opcion"]) && is_string($_POST["opcion"]) ? $_POST["opcion"] : "";
        $mensajeSwitch = "";
        $mensajeMatch = "";

        switch ($opcion) {
            case "primero":
                $mensajeSwitch = "Has elegido el primer caso.";
                break;
            case "segundo":
                $mensajeSwitch = "Has elegido el segundo caso.";
                break;
            default:
                $mensajeSwitch = "No has elegido una opción.";
        }

        $mensajeMatch = match ($opcion) {
            "primero" => "Has elegido el primer caso.",
            "segundo" => "Has elegido el segundo caso.",
            default => "No has elegido una opción."
        };
        ?>
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <div class="alert alert-info mt-3">switch: <?= htmlspecialchars($mensajeSwitch, ENT_QUOTES, "UTF-8") ?><br>match: <?= htmlspecialchars($mensajeMatch, ENT_QUOTES, "UTF-8") ?></div>
        <?php } ?>
    </main>
</body>
</html>
