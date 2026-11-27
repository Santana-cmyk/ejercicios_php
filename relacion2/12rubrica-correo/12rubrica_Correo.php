<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultado de la rúbrica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3">Resultado de la rúbrica</h1>
        <a href="12rubrica-correo.html">Volver al formulario</a>
        <a href="../index.html" class="ms-3">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <?php
        $rubrica = [
            "inicial" => 0.10,
            "primera" => 0.20,
            "segunda" => 0.30,
            "tercera" => 0.40
        ];
        $enviado = ($_SERVER["REQUEST_METHOD"] ?? "") === "POST";
        $nombre = "";
        $correo = "";
        $tipoDocumento = "";
        $documento = "";
        $soporte = "";
        $notas = [];
        $errores = [];
        $notaFinal = 0;

        function documentoValido($tipo, $documento)
        {
            $letras = "TRWAGMYFPDXBNJZSQVHLCKE";
            $documento = strtoupper(preg_replace("/\s+/", "", $documento));

            if ($tipo === "dni") {
                return preg_match("/^\d{8}[A-Z]$/", $documento) === 1
                    && $letras[(int) substr($documento, 0, 8) % 23] === $documento[8];
            }

            if ($tipo === "nie" || $tipo === "tie") {
                if (preg_match("/^[XYZ]\d{7}[A-Z]$/", $documento) !== 1) {
                    return false;
                }
                $nie = strtr($documento[0], ["X" => "0", "Y" => "1", "Z" => "2"]) . substr($documento, 1);
                return $letras[(int) substr($nie, 0, 8) % 23] === $nie[8];
            }

            return false;
        }

        if ($enviado) {
            $nombre = isset($_POST["nombre"]) && is_string($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
            $correo = isset($_POST["correo"]) && is_string($_POST["correo"]) ? trim($_POST["correo"]) : "";
            $tipoDocumento = isset($_POST["tipoDocumento"]) && is_string($_POST["tipoDocumento"]) ? $_POST["tipoDocumento"] : "";
            $documento = isset($_POST["documento"]) && is_string($_POST["documento"]) ? trim($_POST["documento"]) : "";
            $soporte = isset($_POST["soporte"]) && is_string($_POST["soporte"]) ? strtoupper(trim($_POST["soporte"])) : "";

            if ($nombre === "" || preg_match("/^[\p{L}\s'-]+$/u", $nombre) !== 1) {
                $errores[] = "Introduce un nombre válido.";
            }
            if (filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
                $errores[] = "Introduce un correo electrónico válido.";
            }
            if (!documentoValido($tipoDocumento, $documento)) {
                $errores[] = "El número de DNI o NIE no es válido.";
            }
            if ($tipoDocumento === "tie" && preg_match("/^E\d{8}$/", $soporte) !== 1) {
                $errores[] = "El número de soporte TIE debe empezar por E y tener ocho cifras.";
            }
            if (!in_array($tipoDocumento, ["dni", "nie", "tie"], true)) {
                $errores[] = "Selecciona un tipo de documento.";
            }

            foreach ($rubrica as $evaluacion => $peso) {
                $valor = isset($_POST[$evaluacion]) && is_string($_POST[$evaluacion]) ? filter_var($_POST[$evaluacion], FILTER_VALIDATE_FLOAT) : false;
                if ($valor === false || $valor < 0 || $valor > 10) {
                    $errores[] = "La nota de " . ucfirst($evaluacion) . " debe estar entre 0 y 10.";
                } else {
                    $notas[$evaluacion] = $valor;
                    $notaFinal += $valor * $peso;
                }
            }
        }
        ?>
        <?php if ($enviado && count($errores) > 0) { ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errores as $error) { ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } elseif ($enviado) { ?>
            <div class="card">
                <div class="card-body">
                    <h2 class="h5">Resultado de <?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?></h2>
                    <p>Correo: <?= htmlspecialchars($correo, ENT_QUOTES, "UTF-8") ?></p>
                    <p>Documento: <?= htmlspecialchars(strtoupper($documento), ENT_QUOTES, "UTF-8") ?> (<?= htmlspecialchars(strtoupper($tipoDocumento), ENT_QUOTES, "UTF-8") ?>)</p>
                    <?php if ($tipoDocumento === "tie") { ?><p>Número de soporte: <?= htmlspecialchars($soporte, ENT_QUOTES, "UTF-8") ?></p><?php } ?>
                    <ul class="list-group mb-3">
                        <?php foreach ($rubrica as $evaluacion => $peso) { ?>
                            <li class="list-group-item"><?= ucfirst($evaluacion) ?>: <?= number_format($notas[$evaluacion], 2, ",", ".") ?></li>
                        <?php } ?>
                        <li class="list-group-item list-group-item-primary"><strong>Nota final: <?= number_format($notaFinal, 2, ",", ".") ?></strong></li>
                    </ul>
                    <div class="alert <?= $notaFinal >= 5 ? "alert-success" : "alert-danger" ?>"><?= $notaFinal >= 5 ? "Ha aprobado." : "Ha suspendido." ?></div>
                </div>
            </div>
        <?php } ?>
    </main>
</body>
</html>
