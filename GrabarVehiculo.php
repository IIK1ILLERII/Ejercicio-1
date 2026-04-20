<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $anio = $_POST['anio'];
    $color = $_POST['color'];
    $precio = $_POST['precio'];
    
    $sql = "INSERT INTO vehiculos (marca, modelo, año, color, precio) 
            VALUES ('$marca', '$modelo', $anio, '$color', $precio)";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: lista_vehiculos.php?mensaje=success");
    } else {
        echo "Error: " . $sql . "<br>" . $conexion->error;
    }
}
?>