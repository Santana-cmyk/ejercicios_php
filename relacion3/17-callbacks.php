<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Funciones callback para arrays</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Funciones callback para arrays</h1>
        <?php
        if (!function_exists("array_all")) {
            function array_all($datos, $funcion)
            {
                foreach ($datos as $dato) {
                    if (!$funcion($dato)) {
                        return false;
                    }
                }
                return true;
            }
        }

        if (!function_exists("array_any")) {
            function array_any($datos, $funcion)
            {
                foreach ($datos as $dato) {
                    if ($funcion($dato)) {
                        return true;
                    }
                }
                return false;
            }
        }

        if (!function_exists("array_find")) {
            function array_find($datos, $funcion)
            {
                foreach ($datos as $dato) {
                    if ($funcion($dato)) {
                        return $dato;
                    }
                }
                return false;
            }
        }

        function esNumeroPrimo($numero)
        {
            if ($numero < 2) {
                return false;
            }
            for ($i = 2; $i * $i <= $numero; $i++) {
                if ($numero % $i == 0) {
                    return false;
                }
            }
            return true;
        }

        $numeros = range(1, 100);
        $todosPositivos = array_all($numeros, fn($numero) => $numero > 0);
        $hayMultiploDeCinco = array_any($numeros, fn($numero) => $numero % 5 == 0);
        $primos = array_filter($numeros, "esNumeroPrimo");
        $repetidos = array_find($numeros, fn($numero) => $numero >= 11 && (int) ($numero / 10) == $numero % 10);
        $alCuadrado = array_map(fn($numero) => $numero * $numero, $numeros);
        $modificados = $numeros;
        array_walk($modificados, function (&$numero) {
            $numero *= 2;
        });
        ?>
        <div class="alert alert-success">array_all: <?= $todosPositivos ? "Todos son positivos" : "Hay algún valor negativo" ?></div>
        <div class="alert alert-primary">array_any: <?= $hayMultiploDeCinco ? "Hay múltiplos de 5" : "No hay múltiplos de 5" ?></div>
        <div class="alert alert-info">array_filter, números primos: <?= implode(", ", $primos) ?></div>
        <div class="alert alert-warning">array_find, primer número con dos cifras iguales: <?= $repetidos === false ? "No encontrado" : $repetidos ?></div>
        <div class="alert alert-secondary">array_map, primeros cuadrados: <?= implode(", ", array_slice($alCuadrado, 0, 10)) ?></div>
        <div class="alert alert-danger">array_walk, primeros dobles: <?= implode(", ", array_slice($modificados, 0, 10)) ?></div>
    </main>
</body>
</html>
