# Solucionario

## A · Trazado

1. `3`, `2`, `false`, `"PHP8"`. Si pruebas el booleano en pantalla, usa `var_dump` para verlo.
2. `array_filter([5, 0, 7, 2], fn($n) => $n % 2 === 0)` devuelve `[1 => 0, 3 => 2]`. `array_values` devuelve `[0, 2]`. El cero es par.

## B · Algoritmos

El código completo está en [ejemplos.php](ejemplos.php).

3. (48,18) → (18,12) → (12,6) → (6,0). Devuelve 6. Para (9,0), el bucle no se ejecuta y devuelve 9.
4. Si `$n <= 1` tras validar el rango, devuelve 1. Para el resto, devuelve `$n * factorial($n - 1)`. Se obtiene `0! = 1` y `4! = 24`.

## C · Rúbrica en una página

```php
<?php
function campo(string $clave): string
{
    $valor = $_POST[$clave] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

$error = '';
$resultado = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $nombre = campo('nombre');
    $correo = filter_var(campo('correo'), FILTER_VALIDATE_EMAIL);
    $teoria = filter_var(campo('teoria'), FILTER_VALIDATE_FLOAT);
    $practica = filter_var(campo('practica'), FILTER_VALIDATE_FLOAT);

    if ($nombre === '' || $correo === false) {
        $error = 'Escribe un nombre y un correo válido.';
    } elseif ($teoria === false || $practica === false
        || $teoria < 0 || $teoria > 10 || $practica < 0 || $practica > 10) {
        $error = 'Cada nota debe estar entre 0 y 10.';
    } else {
        $media = ($teoria * 4 + $practica * 6) / 10;
        $estado = $media >= 5 ? 'Aprobado' : 'Suspenso';
        $resultado = sprintf('%s · %.2f · %s', $nombre, $media, $estado);
    }
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Rúbrica</title></head>
<body>
<form method="post">
    <label>Nombre <input name="nombre" required></label>
    <label>Correo <input name="correo" type="email" required></label>
    <label>Teoría <input name="teoria" type="number" step="any" min="0" max="10" required></label>
    <label>Práctica <input name="practica" type="number" step="any" min="0" max="10" required></label>
    <button>Calcular</button>
</form>
<?php if ($error !== '' || $resultado !== ''): ?>
    <p><?= htmlspecialchars($error !== '' ? $error : $resultado, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
</body>
</html>
```

| Entrada con nombre y correo válidos, salvo indicación | Resultado |
| --- | --- |
| Teoría 0, práctica 10 | 6.00 · Aprobado |
| Teoría 5, práctica 5 | 5.00 · Aprobado |
| Teoría 0, práctica 0 | 0.00 · Suspenso |
| Teoría 11 | Error de rango |
| Correo inválido | Error de nombre o correo |
| Práctica ausente | Error de rango |

## D · Texto

```php
function invertirPalabras(string $texto): string
{
    $palabras = preg_split('/\s+/u', trim($texto), -1, PREG_SPLIT_NO_EMPTY);
    return implode(' ', array_reverse($palabras === false ? [] : $palabras));
}
```

El separador consume grupos de espacios y el indicador `PREG_SPLIT_NO_EMPTY` quita los fragmentos vacíos. Inviertes las posiciones de las palabras y conservas cada palabra intacta.

## Pistas para corregir los extras

- Para base 8 o 16 usa `'0123456789abcdef'[$resto]` para convertir cada resto en un dígito. Las salidas son `0`, `21` y `1f`.
- (1,2,3) es inválido, (3,3,3) equilátero, (3,3,4) isósceles y (3,4,5) escaleno.
- Burbuja deja el mayor al final en la primera pasada. Los resultados por pasada son `[1, 3, 1, 4]`, `[1, 1, 3, 4]` y `[1, 1, 3, 4]`. La última pasada no hace intercambios.
- El formulario envía las casillas seleccionadas como array cuando el nombre termina en `[]`. Usa un array vacío si no llega la clave.
- En el menú, recorre las categorías con `foreach`. Para cada lista no vacía, usa `$platos[array_rand($platos)]`. Para una lista vacía, muestra «Sin opciones».
- Añadir una línea escribe texto que ya tienes. Una subida recibe un archivo temporal en el servidor que debes validar y mover.
