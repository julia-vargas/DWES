<?php

//Necesitaremos nuestras funciones para que el programa funciona correctamente
require 'funciones.php';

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
$tiradas = array();
$puntos = array();
for ($i = 0; $i < 4; $i++) //Con un for hacemos todo de una en un bucle para cada jugador
{
    $nombres[$i] = $_POST['jugador' . ($i + 1)]; //metemos en la lista de nombres el valor del array $_POST de jugador. La concatenación me permite poder hacerlo aprovechando el bucle
    $tiradas[$i] = tirar($_POST['dados']);
    $puntos[$i] = puntuar($tiradas[$i]);
}

// Ganadores: los que tienen la puntuación máxima
$ganadores = array_keys($puntos, max($puntos));



?>