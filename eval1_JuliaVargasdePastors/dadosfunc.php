<?php

// Lanza una excepción si FALTA algún jugador o el num de dados NO es del 2 aL 10
function validar() {
    for ($i = 1; $i <= 4; $i++) {
        if (empty($_POST["jugador$i"])) //Si está vacío el campo de jugador
        {
            throw new Exception("Falta el jugador $i"); //Manda una excepción quejándose
        }
    }
    if (!ctype_digit($_POST['dados']) || $_POST['dados'] < 2 || $_POST['dados'] > 10) //Si dados NO es un número, es menor de dos o es mayor de 10
    {
        throw new Exception("El numero de dados debe estar entre 1 y 10"); //Lanza otra excepción
    }
}

// Devuelve un array con el resultado de cada dado
function tirar($numDados)
{
    $tirada = array();
    for ($i = 0; $i < $numDados; $i++) //tantas veces como dados haya
    {
        $tirada[] = rand(1, 6); //Con el random saco el valor del dado
    }
    return $tirada;
}

?>