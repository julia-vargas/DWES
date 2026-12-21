
<?php

function volver_binario($num)
{
    $resultado = decbin($num);
    return $resultado;
}

function volver_octal($num)
{
    $resultado = decoct($num);
    return $resultado;
}

function volver_hexadecimal($num)
{
    $resultado = dechex($num);
    return $resultado;
}


?>
