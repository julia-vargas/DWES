<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALTA_EMPLEADOS</title>
</head>
<body>
    <form name='Alta_Empleados' action="<?php echo $_SERVER['PHP_SELF']; ?>" method='post'>

    <h2>FORMULARIO ALTA EMPLEADOS</h2>

    DNI: <br>
    <input type='text' name='dni' value=''> <br>

    Nombre: <br>
    <input type='text' name='nombre' value=''> <br>

    Primer Apellido: <br>
    <input type='text' name='ape1' value=''> <br>

    Segundo Apellido: <br>
    <input type='text' name='ape2' value=''> <br>

    Fecha de nacimiento: <br>
    <input type='date' name='fecha_nac' value=''> <br>

    Salario: <br>
    <input type='number' name='salario' value=''> <br><br>

    <input type="submit" value="enviar">
    <input type="reset" value="borrar">

    <?php

    if ($_SERVER['REQUEST_METHOD']=='POST') //Si lo meto dentro del if ya no se carga esta parte nada mas abrir la página
    {
        
        //Metemos todo en variables
        $dni = $_POST['dni'];
        $nombre = $_POST['nombre'];
        $ape1 = $_POST['ape1'];
        $ape2 = $_POST['ape2'];
        $fecha_nac = $_POST['fecha_nac'];
        $salario = $_POST['salario'];



    }
    ?>

    </form>
</body>
</html>