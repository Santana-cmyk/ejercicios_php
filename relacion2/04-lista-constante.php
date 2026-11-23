<!--
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 4. Muestra los días de la semana de un array constante en una lista numerada con Bootstrap.
-->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista constante de días de la semana</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>

<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Días de la semana</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        

        <?php
        define("DIAS_SEMANA", [
            "Lunes",
            "Martes",
            "Miércoles",
            "Jueves",
            "Viernes",
            "Sábado",
            "Domingo"
        ]);
        ?>

        <p class="mt-3">El primer día es: <?= DIAS_SEMANA[0] ?></p>

        <p>
            <?php
            foreach (DIAS_SEMANA as $dia) {
                echo $dia . " ";
            }
            ?>
        </p>

        <h2 class="h4">Lista numerada</h2>
        <ol class="list-group list-group-numbered">
            <?php foreach (DIAS_SEMANA as $dia): ?>
                <li class="list-group-item"><?= $dia ?></li>
            <?php endforeach; ?>
        </ol>
    </main>
</body>

</html>