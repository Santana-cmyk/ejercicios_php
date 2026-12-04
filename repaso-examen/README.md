# Repaso de PHP para el examen

Si estás oxidado, empieza por escribir una calculadora pequeña y probarla con `0`. Después escribe un factorial o un MCD de memoria. El objetivo es recuperar soltura escribiendo y comprobando código.

## Plan de 90 minutos

| Tiempo | Qué hacer | Material |
| --- | --- | --- |
| 15 min | Repasar operadores, bucles y casos límite. Predecir salidas a mano. | [Chuleta](chuleta.md) |
| 20 min | Escribir un algoritmo y seguir una petición POST desde el formulario hasta el resultado. | [Ejemplos](ejemplos.php) · [Calculadora](calculadora.php) |
| 40 min | Resolver el simulacro sin consultar el solucionario. | [Simulacro](simulacro.md) |
| 15 min | Corregir y rehacer el fallo que más puntos te haya costado. | [Solucionario](soluciones.md) |

Si solo tienes 30 minutos, haz los bloques B y C del simulacro y corrígelos. Mañana, escribe de memoria la secuencia **leer → validar → calcular → mostrar** y repasa los casos de `0`, campo ausente, divisor cero y array vacío.

## Cómo probar el código

Desde la raíz del repo, con PHP 8.0 o posterior:

```bash
php repaso-examen/ejemplos.php
php -S 127.0.0.1:8000
```

Abre [la calculadora local](http://127.0.0.1:8000/repaso-examen/calculadora.php). Los ejemplos de texto con `mb_*` en la chuleta requieren la extensión `mbstring`.

| Tema | Ejercicio del repo para volver a practicar |
| --- | --- |
| Fundamentos y algoritmos | [Relación 1](../relacion1/index.html) |
| Calculadora y validación | [Relación 2](../relacion2/index.html) |
| Funciones, textos y arrays | [Relación 3](../relacion3/index.html) |
| Ficheros y formulario multipart | [Práctica del muro](../practica/muro.php) |
