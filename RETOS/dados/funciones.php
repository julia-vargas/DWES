<?php
// Lanza una excepción si falta algún jugador o el número de dados no es de 1 a 10
function validar() {
    for ($i = 1; $i <= 4; $i++) {
        if (empty($_POST["jugador$i"])) {
            throw new Exception("Falta el jugador $i");
        }
    }
    if (!ctype_digit($_POST['dados']) || $_POST['dados'] < 1 || $_POST['dados'] > 10) {
        throw new Exception("El numero de dados debe estar entre 1 y 10");
    }
}

// Devuelve un array con el resultado de cada dado
function tirar($numDados) {
    $tirada = array();
    for ($i = 0; $i < $numDados; $i++) {
        $tirada[] = rand(1, 6);
    }
    return $tirada;
}

// Suma de los dados, o 100 si hay al menos 2 y todos son iguales
function puntuar($tirada) {
    if (count($tirada) >= 2 && count(array_unique($tirada)) == 1) {
        return 100;
    }
    return array_sum($tirada);
}
