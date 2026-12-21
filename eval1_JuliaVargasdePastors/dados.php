<?php

//Necesitaremos nuestras funciones para que el programa funciona correctamente
require 'dadosfunc.php';

//LO PRIMERO VALIDAR LOS CAMPOS, QUE EL NUMERO DE DADOS VALGA, Y QUE ESTÉN LOS 4 JUGADORES
try
{
    validar();
}
catch (Exception $e)
{
    die($e->getMessage() . ' <a href="dados.html">Volver</a>'); //si ha lanzado alguna excepción, que nos salga el mensaje que escribimos
}

//Una vez todo en orden, creamos las variables y metemos los datos
$nombres = array();
$tiradas = array(); // -> Guardaremos los arrays de las tiradas de dados
$puntos = array();
for ($i = 0; $i < 4; $i++) //Con un for hacemos todo de una en un bucle para cada jugador
{
    $nombres[$i] = $_POST['jug' . ($i + 1)]; //metemos en la lista de nombres el valor del array $_POST de jugador. La concatenación me permite poder hacerlo aprovechando el bucle
    $tiradas[$i] = tirar($_POST['numdados']); //Cogemos el num de dados y se lo pasamos a la función tirar (simulamos todas las tiradas)
    $puntos[$i] = puntuarJugadores($tiradas[$i]); //calculamos sus puntos
}

//Ahora, aparte, metemos y simulamos la tirada de la banca
$nombres[4] = "BANCA";
$tiradas[4] = tirar($_POST['numdados']);
$puntos[4] = puntuarBanca($tiradas[4]); //Usa su propia función


// Una vez calculados los puntos, sacamos el/los ganadores
$ganadores = array_keys($puntos, max($puntos)); //Dentro de los puntos, del máximo, MIRAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAR LUEGO**** A VER SI VA

// Fichero ordenado de mayor a menor
$orden = $puntos; //Clono el array en $orden
arsort($orden); //arsort los ordena de menor a mayor sin perder las asociaciones
$texto = '';
foreach ($orden as $i => $p) //por cada posición, miro sus puntos
{
    $texto .= $nombres[$i] . '#' . $p . '#' . implode('#', $tiradas[$i]) . "\n"; //Con implode meto # entre los valores
}
file_put_contents('apuestas.txt', $texto); //Metemos el parrafito entero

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
