<?php
$mensaje = '';
if (isset($_POST['registrar'])) {
    $campos = array('dni', 'nombre', 'apellido1', 'apellido2', 'fecha', 'alias', 'saldo');
    $datos = array();
    foreach ($campos as $campo) {
        $datos[$campo] = trim(strip_tags(str_replace('#', '', $_POST[$campo])));
    }
    // Jugadores ya registrados (una línea por jugador)
    $lineas = file_exists('jugadores.txt') ? file('jugadores.txt', FILE_IGNORE_NEW_LINES) : array();

    if (in_array('', $datos)) {
        $mensaje = 'Todos los campos son obligatorios';
    } elseif (date_diff(date_create($datos['fecha']), date_create())->y < 18) {
        $mensaje = 'No pueden jugar menores de edad';
    } elseif ($datos['saldo'] <= 10) {
        $mensaje = 'El saldo debe ser mayor de 10';
    } elseif (count($lineas) >= 4) {
        $mensaje = 'Ya hay 4 jugadores';
    } else {
        foreach ($lineas as $linea) {
            $j = explode('#', $linea);
            if ($j[0] == $datos['dni'] || $j[5] == $datos['alias']) {
                $mensaje = 'Ese DNI o alias ya existe';
            }
        }
        if ($mensaje == '') {
            file_put_contents('jugadores.txt', implode('#', $datos) . "\n", FILE_APPEND);
            $mensaje = 'Jugador registrado';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Ruleta LDV</title>
    <link rel="stylesheet" href="ruletareg.css">
</head>
<body>
    <h1>Ruleta LDV</h1>
    <h2>Nuevo jugador</h2>
    <p><?= $mensaje ?></p>
    <form method="post" action="ruletareg.php">
        <label>DNI <input type="text" name="dni"></label>
        <label>Nombre <input type="text" name="nombre"></label>
        <label>Primer apellido <input type="text" name="apellido1"></label>
        <label>Segundo apellido <input type="text" name="apellido2"></label>
        <label>Fecha de nacimiento <input type="date" name="fecha"></label>
        <label>Alias <input type="text" name="alias"></label>
        <label>Saldo inicial <input type="number" name="saldo" value="250"></label>
        <input type="submit" name="registrar" value="Registrar jugador">
        <input type="reset" value="Limpiar formulario">
    </form>
    <p><a href="ruletaldv.php">Ir a apuestas</a></p>
</body>
</html>
