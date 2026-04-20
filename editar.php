<?php
include 'config.php';

$id = $_GET['id'];
$sql = "SELECT * FROM vehiculos WHERE id = $id";
$resultado = $conexion->query($sql);
$vehiculo = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Vehículo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #000000 0%, #000000 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2em;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #000000;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #000000 0%, #000000 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .btn-volver {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #000000;
            text-decoration: none;
        }
        .btn-volver:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Editar Vehículo</h2>
        <form action="modificar_vehiculo.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $vehiculo['id']; ?>">
            
            <div class="form-group">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" value="<?php echo $vehiculo['marca']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" value="<?php echo $vehiculo['modelo']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="anio">Año:</label>
                <input type="number" id="anio" name="anio" value="<?php echo $vehiculo['año']; ?>" min="1900" max="2024" required>
            </div>
            
            <div class="form-group">
                <label for="color">Color:</label>
                <select id="color" name="color" required>
                    <option value="Rojo" <?php if($vehiculo['color'] == 'Rojo') echo 'selected'; ?>>Rojo</option>
                    <option value="Azul" <?php if($vehiculo['color'] == 'Azul') echo 'selected'; ?>>Azul</option>
                    <option value="Negro" <?php if($vehiculo['color'] == 'Negro') echo 'selected'; ?>>Negro</option>
                    <option value="Blanco" <?php if($vehiculo['color'] == 'Blanco') echo 'selected'; ?>>Blanco</option>
                    <option value="Gris" <?php if($vehiculo['color'] == 'Gris') echo 'selected'; ?>>Gris</option>
                    <option value="Verde" <?php if($vehiculo['color'] == 'Verde') echo 'selected'; ?>>Verde</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="precio">Precio:</label>
                <input type="number" id="precio" name="precio" value="<?php echo $vehiculo['precio']; ?>" step="0.01" min="0" required>
            </div>
            
            <button type="submit">Actualizar Vehículo</button>
        </form>
        <a href="lista_vehiculos.php" class="btn-volver">← Cancelar y volver</a>
    </div>
</body>
</html>