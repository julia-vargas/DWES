<?php
session_start();
if (!isset($_SESSION['apuestas'])) {
    $_SESSION['apuestas'] = array();
}

// Jugadores del fichero, indexados por alias
$jugadores = array();
if (file_exists('jugadores.txt')) {
    foreach (file('jugadores.txt', FILE_IGNORE_NEW_LINES) as $linea) {
        $datos = explode('#', $linea);
        $jugadores[$datos[5]] = $datos;
    }
}
$rojos = array(1, 3, 5, 7, 9, 12, 14, 16, 18, 19, 21, 23, 25, 27, 30, 32, 34, 36);
$mensaje = '';

// Guardar las apuestas de un jugador en la sesión
if (isset($_POST['apostar'])) {
    $alias = isset($_POST['alias']) ? $_POST['alias'] : '';
    $apuestas = isset($_POST['numeros']) ? $_POST['numeros'] : array();
    foreach (array('parimpar', 'faltapasa', 'color') as $grupo) {
        if (isset($_POST[$grupo])) {
            $apuestas[] = $_POST[$grupo];
        }
    }
    if (!isset($jugadores[$alias]) || count($apuestas) == 0) {
        $mensaje = 'Elige un jugador y al menos una apuesta';
    } elseif ($jugadores[$alias][6] <= 10) {
        $mensaje = 'Con 10 euros o menos no se puede jugar';
    } elseif (count($apuestas) > $jugadores[$alias][6]) {
        $mensaje = 'No tienes saldo para tantas apuestas';
    } else {
        $_SESSION['apuestas'][$alias] = $apuestas;
    }
}

// Girar la ruleta y calcular premios
$bola = null;
$premios = array();
$apuestasRonda = $_SESSION['apuestas'];
if (isset($_POST['jugar']) && count($apuestasRonda) > 0) {
    $bola = rand(0, 36);
    // El 0 no es par, impar, falta, pasa, rojo ni negro
    $ganadoras = array((string) $bola);
    if ($bola != 0) {
        $ganadoras[] = $bola % 2 == 0 ? 'Par' : 'Impar';
        $ganadoras[] = $bola <= 18 ? 'Falta' : 'Pasa';
        $ganadoras[] = in_array($bola, $rojos) ? 'Rojo' : 'Negro';
    }
    foreach ($apuestasRonda as $alias => $apuestas) {
        $premios[$alias] = 0;
        foreach ($apuestas as $apuesta) {
            if (in_array($apuesta, $ganadoras)) {
                $premios[$alias] += is_numeric($apuesta) ? 36 : 2;
            }
        }
    }
    // Actualizar los saldos en el fichero
    $texto = '';
    foreach ($jugadores as $alias => $datos) {
        if (isset($premios[$alias])) {
            $datos[6] = $datos[6] - count($apuestasRonda[$alias]) + $premios[$alias];
        }
        $texto .= implode('#', $datos) . "\n";
    }
    file_put_contents('jugadores.txt', $texto);
    // Las apuestas se borran para la siguiente ronda
    $_SESSION['apuestas'] = array();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ruleta LDV</title>
    <link rel="stylesheet" href="ruletaldv.css">
</head>
<body>
    <h1>Ruleta LDV</h1>
    <p><?= $mensaje ?></p>

    <form method="post" action="ruletaldv.php">
        <p>Jugador:
            <select name="alias">
                <?php foreach ($jugadores as $alias => $datos): ?>
                    <option><?= $alias ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <h2>1. Apuesta a números</h2>
        <?php for ($n = 0; $n <= 36; $n++): ?>
            <label><input type="checkbox" name="numeros[]" value="<?= $n ?>"><?= $n ?></label>
        <?php endfor; ?>
        <h2>2. Apuestas exteriores</h2>
        <p>
            <label><input type="radio" name="parimpar" value="Par">Par</label>
            <label><input type="radio" name="parimpar" value="Impar">Impar</label>
        </p>
        <p>
            <label><input type="radio" name="faltapasa" value="Falta">Falta (1-18)</label>
            <label><input type="radio" name="faltapasa" value="Pasa">Pasa (19-36)</label>
        </p>
        <p>
            <label><input type="radio" name="color" value="Rojo">Rojo</label>
            <label><input type="radio" name="color" value="Negro">Negro</label>
        </p>
        <input type="submit" name="apostar" value="Enviar apuestas">
        <input type="reset" value="Limpiar selección">
    </form>

    <h2>Jugadores y apuestas realizadas</h2>
    <table>
        <tr><th>Alias</th><th>Saldo</th><th>Apuestas</th></tr>
        <?php foreach ($apuestasRonda as $alias => $apuestas): ?>
            <tr>
                <td><?= $alias ?></td>
                <td><?= $jugadores[$alias][6] - count($apuestas) ?>€</td>
                <td>[<?= implode('-', $apuestas) ?>]</td>
            </tr>
        <?php endforeach; ?>
    </table>
    <form method="post" action="ruletaldv.php">
        <input type="submit" name="jugar" value="Jugar - Girar ruleta">
    </form>

    <?php if ($bola !== null): ?>
        <h2>BOLA: <?= implode(' ', $ganadoras) ?></h2>
        <h2>Resultados</h2>
        <table>
            <tr><th>Alias</th><th>Saldo</th></tr>
            <?php foreach ($premios as $alias => $premio): ?>
                <tr>
                    <td><?= $alias ?></td>
                    <td>+<?= $premio ?>€=<?= $jugadores[$alias][6] - count($apuestasRonda[$alias]) + $premio ?>€</td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    <p><a href="ruletareg.php">Registrar jugador</a></p>
</body>
</html>
