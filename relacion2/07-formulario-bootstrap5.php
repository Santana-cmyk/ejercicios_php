<!--
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 7. Crea un formulario en PHP para introducir dos números con Bootstrap.
-->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de dos números</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Formulario de dos números</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 2</a>
    </header>

    <main class="container py-4">
        <form method="get">
            <label for="numero1" class="form-label mt-2">Número 1</label>
            <input type="number" class="form-control" id="numero1" name="numero1" required>
            <label for="numero2" class="form-label mt-2">Número 2</label>
            <input type="number" class="form-control" id="numero2" name="numero2" required>
            <button type="submit" class="btn btn-primary mt-3">Enviar</button>
        </form>
    </main>
</body>

</html>
