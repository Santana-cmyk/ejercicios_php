<!-- Nombre: Daniel Santana Bueno
  Curso: 2ºDAW
  Ejercicio: 02 - Factorial integrando funciones
  Descripción: Retoma el ejercicio del cálculo del factorial, y conviértelo en una función.
                Haz otra versión de esta función, pero esta vez utiliza recursividad

-->


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factorial en PHP</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous" />
</head>

<body class="p-3">

    <header class="navbar justify-content-between">
        <h2 class="nav-item  mb-0">Daniel Santana Bueno</h2>
        <h2 class="nav-item  mb-0">Relación 3</h2>
        <a class="nav-link" href="index.html">Volver a la relación 3</a>
    </header>


    <main>
        <div class="row justify-content-center">
            <form class="col-md-4" method="post">
                <label for="numero" class="form-label">Número</label>
                <input type="number" class="form-control" name="numero" id="numero" min="0" required />
                <button
                    type="submit"
                    class="btn btn-primary mt-3">
                    Calcular factorial
                </button>

            </form>
        </div>
    </main>


    <?php

    function factorial(int $n)
    {
        if ($n >= 0) {

            $factorial = 1;

            // Se multiplica 1 · 2 · 3 · ... · n acumulando el resultado
            for ($i = 1; $i <= $n; $i++) {
                $factorial = $factorial * $i;
            }
            return $factorial;
        }
    }

    function factorialRecursivo(int $n)
    {
        if ($n == 0) {
            return 1;
        }

        return $n * factorialRecursivo($n - 1);
    }
    

    if (isset($_POST['numero'])) {
        $numero = (int) $_POST['numero'];

        if ($numero < 0) {
            echo '<p class="text-danger text-center">No se admiten números negativos.</p>';
        } else {
            echo '<div class="text-center">';
            echo '<p>Factorial: ' . factorial($numero) . '</p>';
            echo '<p>Factorial con recursividad: ' . factorialRecursivo($numero) . '</p>';
            echo '</div>';
        }
    }
    
    ?>
</body>

</html>