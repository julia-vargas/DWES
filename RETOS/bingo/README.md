# Reto 2.1 - Bingo

## Análisis

### Estructuras de datos
- Cartón: array de 3 filas x 7 columnas (número o null si es hueco).
- Jugadores: array [jugador][cartón] => cartón.
- Bombo: array con los números del 1 al 60, desordenado.
- Extraídas: array con las bolas que han salido.
- Ganadores: array de pares jugador/cartón.

### Funciones
| Función | Objetivo |
|---|---|
| columna | Columna del cartón que corresponde a un número |
| generarCarton | Crear un cartón de 15 números, 5 por línea |
| repartirCartones | Dar 3 cartones a cada uno de los 4 jugadores |
| jugar | Sacar bolas hasta que haya Bingo |
| esBingo | Comprobar si un cartón está completo |
| pintarCarton | Mostrar un cartón en HTML |

Secuencia: repartir cartones, sacar bolas comprobando Bingo y mostrar el resultado.

## Pruebas

| Prueba | Resultado esperado | Resultado obtenido |
|---|---|---|
| 5000 cartones: 15 números distintos | Siempre | Correcto |
| 5000 cartones: 5 números por línea | Siempre | Correcto |
| 5000 cartones: cada número en su columna | Siempre | Correcto |
| 500 partidas: ninguna bola repetida | Siempre | Correcto |
| 500 partidas: hay al menos un ganador | Siempre | Correcto |
| 500 partidas: nadie tenía Bingo antes de la última bola | Siempre | Correcto |

## Despliegue
Copiar `bingo.php` y la carpeta `images` al servidor web, o ejecutar `php -S localhost:8000` y abrir `http://localhost:8000/bingo.php`.
