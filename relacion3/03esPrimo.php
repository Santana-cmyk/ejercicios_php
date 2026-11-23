<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
  <title>Comprobar número primo</title>
  <!-- Required meta tags -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap CSS v5.3.8 -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous" />
</head>

<body class="p-3">
  <header class="navbar justify-content-between">
    <h2 class="nav-item h5 mb-0">Daniel Santana Bueno</h2>
    <h2 class="nav-item h5 mb-0">Relación 3</h2>
    <a class="nav-link" href="index.html">Volver a la relación 3</a>
  </header>
  <main class="container py-4">
    <h1 class="h3">¿Su número es primo?</h1>

    <form class="mb-3" action="03esPrimo.php" method="post">
      <input
        type="number"
        class="form-control"
        name="numero"
        id="numero"
        aria-describedby="helpId"
        min="1"
        required
        placeholder="Ingrese el número" />

      <button
        type="submit"
        class="btn btn-primary mt-3">
        Comprobar si es primo
      </button>

    </form>

    <?php
    function esPrimo($num)
    {
      if ($num <= 1) {
        return false;
      }

      for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
          return false;
        }
      }

      return true;
    }

    if (isset($_POST['numero'])) {
      $numero = $_POST['numero'];

      if ($numero <= 1) {
        echo '<div class="alert alert-danger">No se admiten números menores o iguales a 1.</div>';
      } elseif (esPrimo($numero)) {
        echo '<div class="alert alert-success">' . $numero . ' es un número primo.</div>';

        echo '<p>Numeros primos hasta el numero introducido</p><br>';
        for ($i = 1; $i <= $numero; $i++) {
          if (esPrimo($i)) {
            echo $i , " ";
          }
        }
      } else {
        echo '<div class="alert alert-danger">' . $numero . ' no es un número primo.</div>';
      }
    }


    ?>

  </main>
  <footer class="text-center p-3">
    <p>Relacion 3</p>
  </footer>
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>

</html>