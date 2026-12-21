<?php

// Lanza una excepción si FALTA algún jugador o el num de dados NO es del 2 aL 10
function validar() {
    for ($i = 1; $i <= 4; $i++) //un for para mirar jugador por jugador
        {
        if (empty($_POST["jug$i"])) //Si está vacío el campo de jugadorX
        {
            throw new Exception("Falta el jugador $i"); //Manda una excepción quejándose
        }
    }
    if (empty($_POST["numdados"])) //Añadimos también que salte excepción si numero dados está vacío, ya que haciendo pruebas no sale nada
    {
        throw new Exception("Falta el número de dados"); 
    }
    elseif (!ctype_digit($_POST['numdados']) || $_POST['numdados'] < 2 || $_POST['numdados'] > 10) //Si dados NO es un número, es menor de dos o es mayor de 10
    {
        throw new Exception("El numero de dados debe estar entre 2 y 10, y ser un número"); //Lanza otra excepción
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

// Suma de los dados, y si todos se repiten, multiplica la suma por la cantidad de repeticiones
function puntuarJugadores($tirada)
{
    if (count(array_unique($tirada)) == 1) //Si, al eliminar valores duplicados, solo nos queda 1, quiere decir que están todos repetidos
    {
        return array_sum($tirada)*count($tirada); //que devuelva la suma multiplicada por la cantidad de dados
    }
    return array_sum($tirada); //Si no, quiere decir que no hay repetidos, por lo que devolvemos la suma
}

// Suma de los dados, y si todos se repiten, devuelve 100 directamente
function puntuarBanca($tirada)
{
    if (count(array_unique($tirada)) == 1)
    {
        return 100; //devuelve 100 directamente
    }
    return array_sum($tirada); 
}

?>