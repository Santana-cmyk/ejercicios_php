<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menús sugeridos con platos más probables</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Menús sugeridos con platos más probables</h1>
        <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
            <label for="cantidad" class="form-label">Cantidad de menús (1 a 20)</label>
            <input id="cantidad" name="cantidad" type="number" min="1" max="20" class="form-control" required>
            <button class="btn btn-primary mt-3">Generar menús</button>
        </form>
        <?php
        $menu = [
            "entrante" => ["Ensalada César", "Hummus", "Boquerones al natural"],
            "primero" => ["Gazpachuelo", "Salmorejo", "Ajo Blanco"],
            "segundo" => ["Fritura Malagueña", "Conejo al ajillo", "Pisto con huevo"],
            "postre" => ["Helado 3 sabores", "Flan", "Tarta de Queso"]
        ];
        $imagenes = [
            "Gazpachuelo" => "img/gazpachuelo.svg",
            "Salmorejo" => "img/salmorejo.svg",
            "Ajo Blanco" => "img/ajo-blanco.svg"
        ];
        $cantidad = filter_input(INPUT_POST, "cantidad", FILTER_VALIDATE_INT);
        $menus = [];
        if ($cantidad !== null && $cantidad !== false && $cantidad >= 1 && $cantidad <= 20) {
            for ($i = 0; $i < $cantidad; $i++) {
                $sugerencia = [];
                foreach ($menu as $tipo => $platos) {
                    $opciones = $platos;
                    $opciones[] = $platos[2];
                    $sugerencia[$tipo] = $opciones[array_rand($opciones)];
                }
                $menus[] = $sugerencia;
            }
        }
        ?>
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php if ($cantidad === null || $cantidad === false || $cantidad < 1 || $cantidad > 20) { ?>
                <div class="alert alert-danger mt-3">Introduce una cantidad entre 1 y 20.</div>
            <?php } else { ?>
                <div class="row mt-3">
                    <?php foreach ($menus as $indice => $sugerencia) { ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <?php if (isset($imagenes[$sugerencia["primero"]])) { ?>
                                    <img src="<?= htmlspecialchars($imagenes[$sugerencia["primero"]], ENT_QUOTES, "UTF-8") ?>" class="card-img-top" alt="<?= htmlspecialchars($sugerencia["primero"], ENT_QUOTES, "UTF-8") ?>">
                                <?php } ?>
                                <div class="card-body">
                                    <h2 class="h5">Menú <?= $indice + 1 ?></h2>
                                    <?php foreach ($sugerencia as $tipo => $plato) { ?>
                                        <p class="mb-1"><strong><?= ucfirst($tipo) ?>:</strong> <?= htmlspecialchars($plato, ENT_QUOTES, "UTF-8") ?></p>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        <?php } ?>
    </main>
</body>
</html>
