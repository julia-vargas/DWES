<?php
// Valida los campos del formulario
function validar() {
    for ($i = 1; $i <= 4; $i++) {
        if (empty($_POST["jugador$i"])) {
            throw new Exception("Falta el nombre del jugador $i");
        }
    }
    if (empty($_POST['cartas']) || $_POST['cartas'] < 1 || $_POST['cartas'] > 10) {
        throw new Exception("Las cartas deben estar entre 1 y 10");
    }
    if (empty($_POST['apuesta']) || $_POST['apuesta'] <= 0) {
        throw new Exception("La apuesta debe ser mayor que 0");
    }
}

// Baraja: array con las 40 cartas (valor + palo), igual que el nombre de las imágenes
function crearBaraja() {
    $baraja = array();
    foreach (array('C', 'D', 'P', 'T') as $palo) {
        foreach (array('1', '2', '3', '4', '5', '6', '7', 'J', 'Q', 'K') as $valor) {
            $baraja[] = $valor . $palo;
        }
    }
    shuffle($baraja);
    return $baraja;
}

// Las figuras valen 0.5 y el resto su número
function puntuar($cartas) {
    $puntos = 0;
    foreach ($cartas as $carta) {
        if ($carta[0] == 'J' || $carta[0] == 'Q' || $carta[0] == 'K') {
            $puntos += 0.5;
        } else {
            $puntos += (int) $carta[0];
        }
    }
    return $puntos;
}

// Primera letra de cada palabra del nombre
function iniciales($nombre) {
    $iniciales = '';
    foreach (explode(' ', $nombre) as $palabra) {
        $iniciales .= mb_substr($palabra, 0, 1);
    }
    return $iniciales;
}
