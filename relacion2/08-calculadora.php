<!--
  Nombre: Daniel Santana Bueno
  Curso: 2º DAW
  Descripción: 8. Aplica estilos Bootstrap a la calculadora y valida los campos del formulario con HTML.
-->
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulario de la calculadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header class="p-3 bg-light">
        <h1 class="h3 mb-0">Formulario de la calculadora</h1>
        <h2 class="h5 mb-0">Daniel Santana Bueno</h2>
        <a href="index.html">Volver a la relación 2</a>
    </header>
    <main class="container py-4">
        <form action="10-calculadora/10-calcular.php" method="post">
            <div class="mb-3">
                <label for="numero1" class="form-label">Primer número</label>
                <input type="number" class="form-control" id="numero1" name="numero1" step="1" required>
            </div>
            <div class="mb-3">
                <label for="numero2" class="form-label">Segundo número</label>
                <input type="number" class="form-control" id="numero2" name="numero2" step="1" required>
            </div>
            <div class="mb-3">
                <label for="operacion" class="form-label">Operación</label>
                <select class="form-select" name="operacion" id="operacion" required>
                    <option value="" selected disabled>Selecciona operación</option>
                    <option value="suma">+</option>
                    <option value="resta">−</option>
                    <option value="multiplicacion">×</option>
                    <option value="division">÷</option>
                    <option value="modulo">%</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>
    </main>
</body>
</html>
