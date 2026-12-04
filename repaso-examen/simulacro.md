# Simulacro · 40 minutos · 10 puntos

Escribe primero el código y anota los resultados esperados. Si te atascas más de tres minutos, pasa a la siguiente pregunta. Usa PHP 8.

## A · Trazado · 6 minutos · 2 puntos

1. **1 punto.** Calcula la salida de `intdiv(17, 5)`, `17 % 5`, `'0' === 0` y `'PHP' . 8`.
2. **1 punto.** Con `[5, 0, 7, 2]`, filtra los pares con una función flecha. Escribe las claves y los valores que devuelve `array_filter`. ¿Cómo obtienes índices consecutivos?

## B · Algoritmos · 10 minutos · 3 puntos

3. **2 puntos.** Escribe `mcd(int $a, int $b): int` para enteros no negativos, con Euclides. Traza cada par de valores para (48,18) y da el resultado de (9,0).
4. **1 punto.** Escribe el factorial recursivo para entradas de 0 a 12. Indica el caso base y el resultado para 0 y 4.

## C · Formulario y rúbrica · 16 minutos · 4 puntos

5. Crea una página PHP con un formulario POST que pida nombre, correo, nota de teoría y nota práctica. Cada nota admite decimales entre 0 y 10. Teoría pesa 40 % y práctica 60 %. Se aprueba con 5 o más. Muestra el nombre y la nota con dos decimales.

   - **1 punto.** Campos con `name` y procesamiento solo en POST.
   - **1 punto.** Comprueba campos escalares, nombre no vacío, correo válido y rango de notas.
   - **1 punto.** Ponderación y calificación correctas.
   - **1 punto.** Escapa la salida HTML y distingue entre una nota cero y una inválida.

   Prueba teoría 0 y práctica 10, teoría 5 y práctica 5, nota 11, correo inválido y un campo ausente.

## D · Texto · 8 minutos · 1 punto

6. Escribe una función que invierta el orden de las palabras de `"  PHP   con café  "`. Devuelve `"café con PHP"` y devuelve una cadena vacía para un texto sin palabras.

## Ejercicios extra

- Implementa una conversión por restos a octal y hexadecimal. Comprueba 0, 17 en octal y 31 en hexadecimal.
- Valida y clasifica los triángulos (1,2,3), (3,3,3), (3,3,4) y (3,4,5).
- Escribe una burbuja que ordene `[4, 1, 3, 1]` y anota el resultado de cada pasada.
- Interpreta dos casillas `opciones[]` para transformar texto a mayúsculas y minúsculas. Prueba ninguna, una y ambas.
- Usa un array asociativo de platos por categoría. Escoge uno por categoría con `array_rand` y trata el caso de categoría vacía.
- Explica qué diferencia hay entre añadir una línea a un fichero y recibir un fichero con un formulario.
