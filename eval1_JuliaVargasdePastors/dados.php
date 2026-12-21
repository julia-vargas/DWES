<?php

//Necesitaremos nuestras funciones para que el programa funciona correctamente
require 'dadosfunc.php';

//----------------- 0- VALIDACIÓN DE DATOS ------------------

//LO PRIMERO VALIDAR LOS CAMPOS, QUE EL NUMERO DE DADOS VALGA, Y QUE ESTÉN LOS 4 JUGADORES
try
{
    validar();
}
catch (Exception $e)
{
    die($e->getMessage() . ' <a href="dados.html">Volver</a>'); //si ha lanzado alguna excepción, que nos salga el mensaje que escribimos
}


//----------- 1- GENERAR JUGADORES, DADOS Y PUNTUACIONES ------------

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

//----------- 2- GENERAR BANCA, DADOS Y PUNTUACIONES ------------

//Ahora, aparte, metemos y simulamos la tirada de la banca
$nombres[4] = "BANCA";
$tiradas[4] = tirar($_POST['numdados']);
$puntos[4] = puntuarBanca($tiradas[4]); //Usa su propia función

//------------------ 3- GENERAMOS LOS GANADORES -------------------

// Una vez calculados los puntos, sacamos el/los ganadores
$ganadores = array_keys($puntos, max($puntos)); //Dentro de los puntos, del máximo, me quedo con


//----------- 4- GENERAR EL FICHERO APUESTAS.TXT ------------

// Fichero ordenado de mayor a menor
$orden = $puntos; //Clono el array en $orden
arsort($orden); //arsort los ordena de menor a mayor sin perder las asociaciones
$texto = '';
foreach ($orden as $i => $p) //por cada posición, miro sus puntos
{
    $texto .= $nombres[$i] . '#' . $p . '#' . implode('#', $tiradas[$i]) . "\n"; //Con implode meto # entre los valores
}
file_put_contents('apuestas.txt', $texto); //Metemos el parrafito entero
//NO HAGO APPEND porque en el enunciado no se acumulan los datos de una partida a otra

?>

<!------------- 5- GENERAR HTML PARA LA VISUALIZACIÓN DE LAS TIRADAS -------------->


<!--Ahora el html que generará el programa con la visualización de las tiradas -->

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Resultado Juego Dados</title>
    </head>

    <body>
        <h3>RESULTADO JUEGO DADOS</h3>
        <table border="1" cellpadding="5" cellspacing="5">
            <?php for ($i = 0; $i < 5; $i++): ?> <!--Recorremos todos los jugadores/banca-->
                <tr>
                    <td>
                        <?= $nombres[$i] ?>
                    </td> 
                    <?php foreach ($tiradas[$i] as $dado): ?> 
                        <td>
                            <img src="images/<?= $dado ?>.PNG" width="40"> <!-- los nombres de los .png son solo el numero del dado -->
                            <!-- Por cada fila encabezada con nombre, ponemos las imagenes de dados coirrespondientes al valor de la tirada -->
                        </td> 
                    <?php endforeach; ?>
                </tr>
            <?php endfor; ?> <!-- Debemos indicar cuándo acaba el for y foreach para que no salga un warning-->
        </table>

        <!--Mostramos los puntos totales-->
        <p>
            <?php for ($i = 0; $i < 5; $i++): ?>
                <?= $nombres[$i] ?> = <?= $puntos[$i] ?><br>
            <?php endfor; ?>
        </p>

        <!--Mostramos los ganadores y el total de ganadores-->
        <p>
            <?php foreach ($ganadores as $i):?>
                <b>Ganador:</b> <?=$nombres[$i]?>
            <?php endforeach; ?> <br>

            <b>Total jugadores ganadores:</b> <?=count($ganadores)?>
        </p>

    </body>
</html>
