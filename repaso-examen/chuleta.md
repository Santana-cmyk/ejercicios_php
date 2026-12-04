# Chuleta de PHP

## Relación 1 · De los datos al resultado

| Si te piden… | Escribe o piensa en… |
| --- | --- |
| Cociente y resto de 17 entre 5 | `intdiv(17, 5)` da 3, `17 % 5` da 2 y `17 / 5` da 3.4. Comprueba el divisor primero. |
| Potencia, asignación, concatenación | `2 ** 3` → 8, `$total += $precio`, `'Hola ' . $nombre`. |
| Comparar valor y tipo | `'5' == 5` es verdadero, `'5' === 5` es falso. `=` asigna. Usa paréntesis al mezclar operaciones y comparaciones. |
| Combinar condiciones | `&&` exige ambas, `||` exige alguna, `!` invierte. Por ejemplo, `$nota >= 0 && $nota <= 10`. |
| Mostrar o devolver | `echo` muestra. `return` devuelve al llamador. `var_dump` permite ver valor y tipo. `printf('%.2f', $nota)` muestra dos decimales. |
| Elegir camino | `if/elseif/else` para rangos. En `switch`, recuerda `break`. En PHP 8, `match` devuelve un valor, compara estrictamente y admite `default`. |
| Recorrer datos | `for` si tienes índice, `while` si paras por condición, `foreach ($datos as $clave => $valor)` para colecciones. |
| Guardar datos | `$lista = [2, 4]`, `$nota = ['Ana' => 8]`, `$lista[] = 6`. Usa `$nota['Ana'] ?? 0` si la clave es opcional. |

| Problema | Patrón | Prueba decisiva |
| --- | --- | --- |
| Media o rúbrica | Suma y divide por cantidad si hay datos. Para ponderar, suma `nota * peso` con pesos que sumen 1. | Si todas las notas son 8, el resultado ponderado debe ser 8. |
| Triángulo | Lados positivos y cada par suma más que el tercero. Clasifica por igualdad tras validar. | 1, 2, 3 es inválido. |
| Ecuación cuadrática | Si `a === 0` con enteros, trata el caso lineal. Si también `b === 0`, hay infinitas soluciones cuando `c === 0` y ninguna en el otro caso. Para la cuadrática, usa `d = b² − 4ac`. Según el signo, hay cero, una o dos raíces reales. | 1, −3, 2 tiene raíces 1 y 2. |
| Suma y factorial | Acumuladores iniciales 0 para sumar y 1 para multiplicar. `0! = 1`. Rechaza negativos en factorial. | Suma de 1 a 5 = 15, `5! = 120`. |
| Primo y divisores | Para primalidad, rechaza `n < 2` y prueba divisores hasta `sqrt(n)`, incluido. Para listar, recorre de 1 a n o recoge parejas sin duplicar la raíz. | 1 no es primo, 2 sí, 49 no. |
| División y MCD | Para naturales con divisor positivo, `a = b*q + r` y `0 <= r < b`. En Euclides reemplaza `(a,b)` por `(b,a%b)` hasta que b sea 0. | MCD(48,18) = 6, MCD(7,0) = 7. |
| Conversión de base | Divide sucesivamente por la base, guarda los restos y léelos en orden inverso. Trata el cero aparte. Para decimal a base 2, 8 o 16 también existen `decbin`, `decoct` y `dechex`. | 13 → 1101 en binario, 17 → 21 en octal, 31 → 1f en hexadecimal. |

## Relación 2 · Formularios

1. El `name` del campo es la clave que recibe PHP. GET manda parámetros en la URL y sirve para operaciones de consulta. POST envía los campos en el cuerpo de la petición. `$_SERVER['REQUEST_METHOD']` indica el método.
2. Lee el dato, comprueba el tipo y valida el rango. Para un entero escalar, `filter_var($valor, FILTER_VALIDATE_INT)` devuelve un entero o `false`. Comprueba con `=== false` para aceptar 0. Para decimales usa `FILTER_VALIDATE_FLOAT` y para correo, `FILTER_VALIDATE_EMAIL`. Combina con las reglas del ejercicio.
3. `required`, `min`, `max` y JavaScript ayudan en el navegador. Repite las comprobaciones en PHP. Valida operaciones y bases contra los valores que aceptas y trata el divisor cero antes de calcular.
4. Un radio o select simple entrega un valor. Las casillas con `name="opciones[]"` entregan un array cuando hay alguna marcada. Usa `$_POST['opciones'] ?? []`, confirma que sea array y valida cada opción.
5. Escapa texto al insertarlo en HTML con `htmlspecialchars($texto, ENT_QUOTES, 'UTF-8')`. Validar decide si el dato cumple las reglas. Escapar controla cómo se muestra.

## Relación 3 · Funciones, texto y colecciones

| Caso | Patrón |
| --- | --- |
| Extraer código reutilizable | `function doble(int $n): int { return $n * 2; }`. Carga funciones de otro archivo con `require_once __DIR__ . '/archivo.php';`. |
| Cambiar una variable del llamador | Pon `&` en la declaración del parámetro. Para intercambiar dos valores, guarda uno en una temporal. |
| Recursión | Escribe el caso base primero y reduce el problema en cada llamada. Factorial pasa de n a n−1. Euclides pasa de b a un resto menor. |
| Burbuja | Compara vecinos e intercambia si están fuera de orden. Ejemplo primera pasada sobre `[4, 1, 3]` → `[1, 4, 3]` → `[1, 3, 4]`. El mayor queda al final. |
| Separar, invertir o unir palabras | `preg_split('/\s+/u', trim($texto), -1, PREG_SPLIT_NO_EMPTY)`, `array_reverse`, `implode(' ', $palabras)`. Decide qué hacer si no hay palabras o si empatan en longitud. |
| Texto con tildes | `mb_strlen($texto, 'UTF-8')` para longitud y `mb_strtoupper($texto, 'UTF-8')` para mayúsculas. Para un palíndromo, normaliza el caso y quita espacios y signos antes de comparar con la inversión. |
| Anónima y flecha | `function ($n) use ($factor) { return $n * $factor; }` y `fn($n) => $n * $factor`. La flecha captura por valor automáticamente. |
| Filtrar, transformar, modificar | `array_filter` conserva elementos y sus claves. `array_values` los reindexa. `array_map` devuelve los valores transformados. `array_walk` puede modificar los elementos mediante un callback con referencia. |
| Buscar y comparar | `array_search($valor, $lista, true)` devuelve una clave o `false`, así que compara con `!== false`. Usa `array_unique` para duplicados, `array_intersect` para comunes, `array_diff` para diferencias y `array_count_values` para frecuencias. |
| Alguno, todos, primero | Practica con un `foreach` y salida temprana. En PHP 8.4 tienes `array_any`, `array_all` y `array_find`. La versión nativa de `array_find` devuelve `null` si no encuentra. El ejercicio del repo incluye su propia alternativa que devuelve `false`. |
| Elegir menú o tirar dados | `array_rand($platos)` devuelve una clave de un array no vacío. `random_int(1, 6)` devuelve un entero entre ambos extremos. Repetir un plato en la lista aumenta su probabilidad. |
| Mostrar fecha | `(new DateTime())->format('d/m/Y')`. Para ejercicios con día de la semana, `N` devuelve de 1 (lunes) a 7 (domingo). |

## Práctica · Ficheros

- `file_put_contents($ruta, $linea . PHP_EOL, FILE_APPEND | LOCK_EX)` añade una línea. Comprueba si devuelve `false`.
- `file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)` devuelve las líneas. Comprueba la lectura antes de invertirlas con `array_reverse`.
- Para un formulario con ficheros usa POST y `enctype="multipart/form-data"`. Revisa `$_FILES`, `UPLOAD_ERR_OK`, tamaño y tipo permitido en el servidor. Usa un nombre generado por el servidor, un destino fuera del directorio público y `move_uploaded_file`.
