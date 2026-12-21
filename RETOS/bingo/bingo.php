<?php
// Constantes con las reglas del juego
const NUM_JUGADORES = 4;
const NUM_CARTONES = 3;
const NUM_BOLAS = 60;

// Columna del cartón: decenas (1-9, 10-19, ..., 50-60)
function columna($numero) {
    return min(intdiv($numero, 10), 6);
}

// Genera un cartón: 3 filas x 7 columnas, 5 números por fila (null = hueco)
function generarCarton() {
    // Elegir 15 números distintos, con un máximo de 3 por columna
    do {
        $numeros = range(1, NUM_BOLAS);
        shuffle($numeros);
        $numeros = array_slice($numeros, 0, 15);
        sort($numeros);
        $columnas = [];
        foreach ($numeros as $n) {
            $columnas[columna($n)][] = $n;
        }
    } while (max(array_map('count', $columnas)) > 3);

    $carton = array_fill(0, 3, array_fill(0, 7, null));
    $libres = [5, 5, 5];

    // Primero las columnas con más números, en las filas con más sitio libre
    uasort($columnas, fn($a, $b) => count($b) - count($a));
    foreach ($columnas as $col => $valores) {
        arsort($libres);
        $filas = array_slice(array_keys($libres), 0, count($valores));
        sort($filas);
        foreach ($filas as $i => $fila) {
            $carton[$fila][$col] = $valores[$i];
            $libres[$fila]--;
        }
    }
    return $carton;
}

// Reparte los cartones a todos los jugadores
function repartirCartones() {
    $jugadores = [];
    for ($j = 1; $j <= NUM_JUGADORES; $j++) {
        for ($c = 1; $c <= NUM_CARTONES; $c++) {
            $jugadores[$j][$c] = generarCarton();
        }
    }
    return $jugadores;
}

// Comprueba si han salido todos los números del cartón
function esBingo($carton, $extraidas) {
    $numeros = array_filter(array_merge(...$carton));
    return count(array_diff($numeros, $extraidas)) == 0;
}

// Saca bolas del bombo hasta que al menos un cartón canta Bingo
function jugar($jugadores) {
    $bombo = range(1, NUM_BOLAS);
    shuffle($bombo);
    $extraidas = [];
    $ganadores = [];

    while (empty($ganadores)) {
        $extraidas[] = array_pop($bombo);
        foreach ($jugadores as $j => $cartones) {
            foreach ($cartones as $c => $carton) {
                if (esBingo($carton, $extraidas)) {
                    $ganadores[] = ['jugador' => $j, 'carton' => $c];
                }
            }
        }
    }
    return [$extraidas, $ganadores];
}

// Muestra un cartón como tabla
function pintarCarton($carton) {
    echo '<table>';
    foreach ($carton as $fila) {
        echo '<tr>';
        foreach ($fila as $n) {
            echo $n === null ? '<td class="hueco"></td>' : "<td>$n</td>";
        }
        echo '</tr>';
    }
    echo '</table>';
}

$jugadores = repartirCartones();
[$extraidas, $ganadores] = jugar($jugadores);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bingo</title>
    <style>
        table { border-collapse: collapse; margin-bottom: 10px; }
        td { border: 1px solid black; width: 35px; height: 30px; text-align: center; }
        .hueco { background: #9dc3e6; }
    </style>
</head>
<body>
    <h1>Bingo</h1>

    <?php foreach ($jugadores as $j => $cartones): ?>
        <h2>Jugador <?= $j ?></h2>
        <?php foreach ($cartones as $c => $carton): ?>
            <p>Cartón <?= $c ?></p>
            <?php pintarCarton($carton); ?>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <h2>Bolas extraídas (<?= count($extraidas) ?>)</h2>
    <?php foreach ($extraidas as $n): ?>
        <img src="images/<?= $n ?>.PNG" alt="<?= $n ?>" width="50">
    <?php endforeach; ?>

    <h2>Ganador</h2>
    <?php foreach ($ganadores as $g): ?>
        <p>¡Bingo! Jugador <?= $g['jugador'] ?> con el cartón <?= $g['carton'] ?></p>
    <?php endforeach; ?>
</body>
</html>
