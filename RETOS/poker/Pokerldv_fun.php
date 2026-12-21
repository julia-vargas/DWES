<?php
// Devuelve la jugada de 4 cartas como número: 4 poker, 3 trio, 2 doble pareja, 1 pareja, 0 nada
function jugada($cartas) {
    $valores = array();
    foreach ($cartas as $carta) {
        $valores[] = $carta[0]; // la primera letra es el valor (1, J, Q, K)
    }
    $repetidas = array_count_values($valores);
    rsort($repetidas);
    if ($repetidas[0] == 4) {
        return 4;
    } elseif ($repetidas[0] == 3) {
        return 3;
    } elseif ($repetidas[0] == 2 && $repetidas[1] == 2) {
        return 2;
    } elseif ($repetidas[0] == 2) {
        return 1;
    }
    return 0;
}
