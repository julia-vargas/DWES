<?php
require 'Pokerldv_fun.php';

$nombres = array($_POST['nombre1'], $_POST['nombre2'], $_POST['nombre3'], $_POST['nombre4']);
$bote = $_POST['bote'];
if (in_array('', $nombres) || !is_numeric($bote) || $bote <= 0) {
    die('Faltan nombres o el bote no es correcto. <a href="pokerldv.html">Volver</a>');
}

// Las 32 cartas (nombres de las imágenes)
$baraja = array('1C1', '1C2', '1D', '1D2', '1P1', '1P2', '1T1', '1T2',
    'JC1', 'JC2', 'JD1', 'JD2', 'JP1', 'JP2', 'JT1', 'JT2',
    'QC1', 'QC2', 'QD1', 'QD2', 'QP1', 'QP2', 'QT1', 'QT2',
    'KC1', 'KC2', 'KD1', 'KD2', 'KP1', 'KP2', 'KT1', 'KT2');
shuffle($baraja);

// Repartir 4 cartas a cada jugador
$nombresJugadas = array('Nada', 'Pareja', 'Doble pareja', 'Trio', 'Poker');
$cartas = array();
$jugadas = array();
for ($i = 0; $i < 4; $i++) {
    for ($c = 0; $c < 4; $c++) {
        $cartas[$i][] = array_pop($baraja);
    }
    $jugadas[$i] = jugada($cartas[$i]);
}

// Ganadores: los que tienen la mejor jugada
$mejor = max($jugadas);
$ganadores = array();
for ($i = 0; $i < 4; $i++) {
    if ($mejor > 0 && $jugadas[$i] == $mejor) {
        $ganadores[] = $nombres[$i];
    }
}

// Parte del bote según la jugada: nada y pareja no tienen premio
$porcentajes = array(0, 0, 0.5, 0.7, 1);
$premio = 0;
if (count($ganadores) > 0) {
    $premio = $bote * $porcentajes[$mejor] / count($ganadores);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Casino IES Leonardo Da Vinci</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body>
    <h1 class="text-center">POKER LEONARDO</h1>
    <div class="container">
        <table class="table">
            <tr><th>Jugador</th><th>Cartas</th><th>Jugada</th></tr>
            <?php for ($i = 0; $i < 4; $i++): ?>
                <tr>
                    <td><?= $nombres[$i] ?></td>
                    <td>
                        <?php foreach ($cartas[$i] as $carta): ?>
                            <img src="images/<?= $carta ?>.PNG" width="60">
                        <?php endforeach; ?>
                    </td>
                    <td><?= $nombresJugadas[$jugadas[$i]] ?></td>
                </tr>
            <?php endfor; ?>
        </table>

        <?php if (count($ganadores) > 0): ?>
            <p>Ganador/es: <?= implode(', ', $ganadores) ?></p>
            <p>Premio para cada ganador: <?= round($premio, 2) ?> €</p>
        <?php else: ?>
            <p>No hay ganador.</p>
        <?php endif; ?>
        <a href="pokerldv.html">Volver</a>
    </div>
</body>
</html>
