<!--
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 5. Muestra las temperaturas de un array asociativo en una tabla y prueba componentes de Bootstrap.
-->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de temperaturas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Temperaturas de la semana</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 2</a>
    </header>

    <?php
    const TEMPERATURAS = [
        "Lunes"     => 25,
        "Martes"    => 30,
        "Miércoles" => 35,
        "Jueves"    => 40,
        "Viernes"   => 45,
        "Sábado"    => 50,
        "Domingo"   => 55
    ];
    ?>

    <main class="container py-4">
        

        <p>Temperatura del lunes: <?= TEMPERATURAS["Lunes"] ?> °C</p>

        <h2>Lista con viñetas</h2>

        <ul>
            <?php foreach (TEMPERATURAS as $dia => $temperatura): ?>
                <li><?= $dia ?>: <?= $temperatura ?> °C</li>
            <?php endforeach; ?>
        </ul>

        <h2>Lista numerada</h2>

        <ol>
            <?php foreach (TEMPERATURAS as $dia => $temperatura): ?>
                <li><?= $dia ?>: <?= $temperatura ?> °C</li>
            <?php endforeach; ?>
        </ol>

        <h2>Tabla</h2>

        <table class="table-bordered  rounded-2">
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Temperatura (°C)</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach (TEMPERATURAS as $dia => $temperatura): ?>
                    <tr>
                        <td><?= $dia ?></td>
                        <td><?= $temperatura ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>


        <h2>Componentes de prueba</h2>
        <button class="btn bg-warning">Aviso</button>
        <button class="btn bg-danger">Peligro</button>
        <button class="spinner-border"></button>
        <div class="list-group mt-4 ">
            <button type="button" class="list-group-item list-group-item-action active">
                Lista de opciones
            </button>
            <button type="button" class="list-group-item list-group-item-action">Primera opción</button>
            <button type="button" class="list-group-item list-group-item-action">Segunda opción</button>
            <button type="button" class="list-group-item list-group-item-action">Tercera opción</button>
            <button type="button" class="list-group-item list-group-item-action" disabled>Opción deshabilitada</button>
        </div>

        <nav aria-label="Paginación de ejemplo" class="mt-4">
            <ul class="pagination">
                <li class="page-item">
                    <a class="page-link" href="#" aria-label="Anterior">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <li class="page-item"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#" aria-label="Siguiente">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>



    </main>

</body>

</html>
