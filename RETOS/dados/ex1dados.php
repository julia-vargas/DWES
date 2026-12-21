<?php
require 'funciones.php';

try {
    validar();
} catch (Exception $e) {
    die($e->getMessage() . ' <a href="ex1dados.html">Volver</a>');
}

// Tres arrays con el mismo índice (0 a 3) para cada jugador:
// su nombre, su tirada (array de dados) y sus puntos
$nombres = array();
$tiradas = array();
$puntos = array();
for ($i = 0; $i < 4; $i++) {
    $nombres[$i] = $_POST['jugador' . ($i + 1)];
    $tiradas[$i] = tirar($_POST['dados']);
    $puntos[$i] = puntuar($tiradas[$i]);
}

// Ganadores: los que tienen la puntuación máxima
$ganadores = array_keys($puntos, max($puntos));

// Fichero ordenado de mayor a menor: arsort ordena los puntos sin perder el índice
$orden = $puntos;
arsort($orden);
$texto = '';
foreach ($orden as $i => $p) {
    $texto .= $nombres[$i] . '#' . $p . '#' . implode('#', $tiradas[$i]) . "\n";
}
file_put_contents('apuestas.txt', $texto);

date_default_timezone_set('Europe/Madrid');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Juego Dados</title>
</head>
<body>
    <h3>RESULTADO JUEGO DADOS</h3>
    <p>Fecha: <?= date('d/m/Y H:i:s') ?></p>
    <table border="1">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <tr>
                <td><?= $nombres[$i] ?></td>
                <?php foreach ($tiradas[$i] as $dado): ?>
                    <td><img src="images/<?= $dado ?>.PNG" width="40"></td>
                <?php endforeach; ?>
            </tr>
        <?php endfor; ?>
    </table>
    <?php for ($i = 0; $i < 4; $i++): ?>
        <p><?= $nombres[$i] ?> = <?= $puntos[$i] ?></p>
    <?php endfor; ?>
    <?php foreach ($ganadores as $i): ?>
        <p><b>Ganador:</b> <?= $nombres[$i] ?></p>
    <?php endforeach; ?>
    <p><b>Total jugadores ganadores:</b> <?= count($ganadores) ?></p>
</body>
</html>
