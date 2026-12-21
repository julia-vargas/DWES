<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fichero1</title>
</head>
<body>
    <form name='Binario' action="<?php echo $_SERVER['PHP_SELF']; ?>" method='post'>

    <h1>DATOS DEL ALUMNO</h1>

    Nombre:<br>
    <input type='text' name='nombre' maxlength= "40" required> * Obligatorio
    <br><br>

    Apellido 1:<br>
    <input type='text' name='ape1' maxlength= "41" required> * Obligatorio
    <br><br>

    Apellido 2:<br>
    <input type='text' name='ape2' maxlength= "42" required> * Obligatorio
    <br><br>

    Fecha de nacimiento:<br>
    <input type='date' name='fecha' required> * Obligatorio
    <br><br>

    Localidad:<br>
    <input type='text' name='localidad' maxlength= "27" required> * Obligatorio
    <br><br>

    <input type='submit' value='Guardar alumno'>
    <input type='reset' value='Limpiar'>


<?php

    // Función para limpiar los datos recibidos
    function limpiar($dato)
    {
        return htmlspecialchars(stripslashes(trim($dato)));
        //quitamos caracteres raros, comillas y espacios a los lados
    }

    function guardar($datos)
    {
        $linea = $datos['nombre'] . $datos['ape1'] . $datos['ape2'] . $datos['fecha'] . $datos['localidad'] . "\n";
        file_put_contents("alumnos1.txt", $linea, FILE_APPEND);
    }

    

    if ($_SERVER['REQUEST_METHOD']=='POST') //Si lo meto dentro del if ya no se carga esta parte nada mas abrir la página
    {
        $alumno =
        [
            'nombre'    => str_pad(limpiar($_POST['nombre']), 40, " "),
            'ape1'      => str_pad(limpiar($_POST['ape1']), 40, " "),
            'ape2'      => str_pad(limpiar($_POST['ape2']), 41, " "),
            'fecha'     => str_pad($_POST['fecha'], 10, " "),
            'localidad' => str_pad(limpiar($_POST['localidad']), 26, " ")
        ];

        guardar($alumno);






    }

    ?>



    </form> 

</body>
</html>