<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Ejercicio 1 - Daniel Santana Bueno</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <header>

    </header>
    <main>
        <?php
        $precios = [
            'Procesador' => 240.50,
            'Placa Base' => 135.00,
            'Memoria RAM' => 85.90,
            'Tarjeta Gráfica' => 450.00,
            'Disco SSD' => 75.00
        ];
        $stock = [
            'Procesador' => 4,
            'Placa Base' => 0,
            'Memoria RAM' => 12,
            'Tarjeta Gráfica' => 2,
            'Disco SSD' => 9
        ];
        ?>


        <table class="table-bordered  rounded-2">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio </th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($precios as $componente => $precio): ?>

                    <tr>
                        <td><?= $componente ?></td>
                        <td><?= $precio ?></td>
                        <?php foreach ($stock as $componentes => $stocks): ?>

                            <td><?= $stocks ?></td>
                        <?php endforeach; ?>

                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>

    </main>


</body>

</html>