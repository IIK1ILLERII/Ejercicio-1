<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $sql = "DELETE FROM vehiculos WHERE id = $id";
    
    if ($conexion->query($sql) === TRUE) {
        header("Location: lista_vehiculos.php?mensaje=deleted");
    } else {
        echo "Error al eliminar: " . $conexion->error;
    }
} else {
    header("Location: lista_vehiculos.php");
}
?>