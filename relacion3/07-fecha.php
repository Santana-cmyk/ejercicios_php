<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fecha y hora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Fecha y hora</h1>
        <?php
        date_default_timezone_set("Europe/Madrid");

        function nombreDia($numero)
        {
            $dias = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];
            return $dias[$numero];
        }

        function nombreMes($numero)
        {
            $meses = ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
            return $meses[$numero - 1];
        }

        $ahora = new DateTime();
        $dentroDeUnaSemana = clone $ahora;
        $dentroDeUnaSemana->modify("+7 days");
        $diferencia = $ahora->diff($dentroDeUnaSemana);
        ?>
        <div class="alert alert-info">
            Fecha: <?= $ahora->format("d/m/Y") ?><br>
            Hora: <?= $ahora->format("H:i:s") ?><br>
            Día: <?= nombreDia((int) $ahora->format("w")) ?><br>
            Mes: <?= nombreMes((int) $ahora->format("n")) ?><br>
            Día del año: <?= $ahora->format("z") ?><br>
            Semana del año: <?= $ahora->format("W") ?><br>
            Fecha dentro de siete días: <?= $dentroDeUnaSemana->format("d/m/Y") ?><br>
            Diferencia: <?= $diferencia->days ?> días
        </div>
    </main>
</body>
</html>
