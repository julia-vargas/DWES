<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ej3_am.php</title>
</head>
<body>
    <?php
        $matriz = array(
            array(2, 4, 6, 9, 7),
            array(8, 10, 12, 1, 12),
            array(14, 16, 88, 3, 15)
        );

        echo "<h3>Por filas:</h3>";
        foreach ($matriz as $fila => $valor_array) {
            foreach ($valor_array as $col => $valor) {
                echo "(" . ($fila + 1) . "," . ($col + 1) . ") = " . $valor;
                
                if (!($fila == 2 && $col == 4)) {
                    echo " - ";
                }
            }
        }

        echo "<br><br>";

        echo "<h3>Por columnas:</h3>";
        for ($col = 0; $col < 5; $col++) {
            for ($fila = 0; $fila < 3; $fila++) {
                echo "(" . ($fila + 1) . "," . ($col + 1) . ") = " . $matriz[$fila][$col];
                
                if (!($fila == 2 && $col == 4)) {
                    echo " - ";
                }
            }
        }
    ?>
</body>
</html>