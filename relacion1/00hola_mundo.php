<!-- 
 Nombre: Daniel Santana Bueno
 Curso: 2ºDAW
Ejercicio: 0 - Hola mundo (versión mínima)
Descripción: Haz un programa en PHP que muestre el mensaje “Hello world” de
            diferentes formas:
            como texto plano html
            como un encabezado de nivel 2 html
            como un párrafo con estilo: color, tipografía, alineación, etc.
            con un salto de línea entre hello y world
            añádele la información sobre la instalación php (phpversion() y phpinfo()
            investiga en la siguiente dirección como mostrar la fecha y la hora del
            sistema en el momento de la ejecución:
-->
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hola mundo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Hola mundo</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 1</a>
    </header>
    <main class="container py-4">
        <p>Hola mundo</p>
        <p><?= phpversion() ?></p>
        <div class="table-responsive">
            <?php
            ob_start();
            phpinfo();
            $informacion = ob_get_clean();
            echo preg_replace('/^.*?<body[^>]*>|<\/body>.*$/is', '', $informacion);
            ?>
        </div>
    </main>
</body>
</html>
