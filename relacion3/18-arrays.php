<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Funciones avanzadas de arrays</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4">
        <a href="index.html">Volver a la relación 3</a>
        <h1 class="mt-3">Funciones avanzadas de arrays</h1>
        <?php
        function esNumeroPrimoArray($numero)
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

        $pares = array_values(array_filter(range(1, 20), fn($numero) => $numero % 2 == 0));
        $multiplosDeTres = array_values(array_filter(range(1, 40), fn($numero) => $numero % 3 == 0));
        $combinados = array_merge($pares, $multiplosDeTres);
        $unicos = array_values(array_unique($combinados));
        $soloPares = array_values(array_diff($pares, $multiplosDeTres));
        $comunes = array_values(array_intersect($pares, $multiplosDeTres));
        $cuadrados = array_map(fn($numero) => $numero * $numero, $pares);
        $modificados = $multiplosDeTres;
        array_walk($modificados, function (&$numero) {
            $numero *= 2;
        });
        $frecuencias = array_count_values($combinados);
        $primerPar = reset($pares);
        $ultimoPar = end($pares);
        $busqueda = array_search(12, $multiplosDeTres, true);
        $alReves = array_reverse($pares);
        $trozo = array_slice($multiplosDeTres, 0, 4);
        $copiaOrdenada = $pares;
        rsort($copiaOrdenada);
        $copiaAsociativa = ["a" => 1, "b" => 2];
        $invertida = array_flip($copiaAsociativa);
        $datosCompactos = compact("pares", "multiplosDeTres");
        $primero = current($pares);
        $azar = $pares;
        shuffle($azar);
        $ultimoQuitado = array_pop($azar);
        array_push($azar, 100);
        $trozoModificado = $multiplosDeTres;
        array_splice($trozoModificado, 1, 2, [99]);
        $hayCinco = in_array(5, $multiplosDeTres, true);
        $hayMultiploDeCinco = array_any($combinados, fn($numero) => $numero % 5 == 0);
        $primerRepetido = array_find($multiplosDeTres, fn($numero) => $numero >= 10 && intdiv($numero, 10) == $numero % 10);
        ?>
        <div class="alert alert-primary">Pares: <?= implode(", ", $pares) ?><br>Múltiplos de tres: <?= implode(", ", $multiplosDeTres) ?></div>
        <div class="alert alert-success">Cantidad de pares: <?= count($pares) ?><br>Hay múltiplos de 5: <?= $hayMultiploDeCinco ? "Sí" : "No" ?><br>Primos del array: <?= implode(", ", array_filter($combinados, "esNumeroPrimoArray")) ?><br>Primer número con dos cifras iguales: <?= $primerRepetido ?></div>
        <div class="alert alert-info">Números comunes: <?= implode(", ", $comunes) ?><br>Solo pares: <?= implode(", ", $soloPares) ?><br>Cuadrados de pares: <?= implode(", ", $cuadrados) ?><br>Array walk, múltiplos de tres por dos: <?= implode(", ", $modificados) ?></div>
        <div class="alert alert-warning">Pares únicos: <?= implode(", ", $unicos) ?><br>Frecuencia del 6: <?= $frecuencias[6] ?? 0 ?><br>Primero y último par: <?= $primerPar ?>, <?= $ultimoPar ?><br>Búsqueda del 12: <?= $busqueda === false ? "No está" : $busqueda ?><br>Array al revés: <?= implode(", ", $alReves) ?><br>Trozo: <?= implode(", ", $trozo) ?></div>
        <div class="alert alert-secondary">Pares ordenados al revés: <?= implode(", ", $copiaOrdenada) ?><br>Array mezclado: <?= implode(", ", $azar) ?><br>Valor retirado: <?= $ultimoQuitado ?><br>array_splice: <?= implode(", ", $trozoModificado) ?><br>array_flip: <?= htmlspecialchars(json_encode($invertida), ENT_QUOTES, "UTF-8") ?><br>array_combine: <?= htmlspecialchars(json_encode(array_combine(["primero", "segundo"], [1, 2])), ENT_QUOTES, "UTF-8") ?><br>array_find: <?= $numerosDosDigitosIguales[0] ?><br>compact: <?= count($datosCompactos) ?> arrays</div>
    </main>
</body>
</html>
