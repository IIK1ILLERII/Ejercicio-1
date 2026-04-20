<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $anio = $_POST['anio'];
    $color = $_POST['color'];
    $precio = $_POST['precio'];
    
    $sql = "UPDATE vehiculos SET 
            marca = '$marca',
            modelo = '$modelo',
            año = $anio,
            color = '$color',
            precio = $precio
            WHERE id = $id";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: lista_vehiculos.php?mensaje=updated");
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
}
?>