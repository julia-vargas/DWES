
<?php

//Primero haremos una función para comprobar que TODOS los campos obligatorios tengan valor
function comprobarObligatorios  ($datos)
{
    return
        !empty($datos['nombre']) &&
        !empty($datos['email']) &&
        !empty($datos['sexo']);
}

// Función para limpiar los datos recibidos
function limpiar($dato) {
    return htmlspecialchars(stripslashes(trim($dato))); //quitamos caracteres raros, comillas y espacios a los lados
}

function guardar($datos)
{
    $linea = $datos['nombre'] . ";" . $datos['email'] . ";" . $datos['sexo'] . "/n";
    file_put_contents("datos.txt", $linea, FILE_APPEND);
    //Abro/creo el fichero datos.txt (como fopen() fwrite() y fclose())
    //1 destino - indico la ruta
    //2 contenido - la linea que voy a meter, el texto
    //3 append - para que no borre lo que ya había escrito

}

function mostrarTabla($datos) {
    echo "<h2>Datos Alumnos</h2>";
    echo "<p><strong>✔ Datos guardados correctamente</strong></p>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Nombre</th><td>" . $datos['nombre'] . "</td></tr>";
    echo "<tr><th>Apellido1</th><td>" . $datos['apellido1'] . "</td></tr>";
    echo "<tr><th>Apellido2</th><td>" . $datos['apellido2'] . "</td></tr>";
    echo "<tr><th>Email</th><td>" . $datos['email'] . "</td></tr>";
    echo "<tr><th>Sexo</th><td>" . $datos['sexo'] . "</td></tr>";
    echo "</table>";
} 

// Flujo principal del programa
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    
    $alumno = [
        'nombre'    => limpiar($_POST['nombre'] ?? ''),
        'apellido1' => limpiar($_POST['apellido1'] ?? ''),
        'apellido2' => limpiar($_POST['apellido2'] ?? ''),
        'email'     => limpiar($_POST['email'] ?? ''),
        'sexo'      => limpiar($_POST['sexo'] ?? '')
    ];

    if (comprobarObligatorios($alumno)) {
        guardar($alumno);
        mostrarTabla($alumno);
    } else {
        echo "<p style='color:red;'>Error: Faltan campos obligatorios por rellenar.</p>";
        echo "<a href='datos.html'>Volver al formulario</a>";
    }
}

?>
