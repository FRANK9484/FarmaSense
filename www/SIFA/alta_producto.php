<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: iniciarsesion.php");
    exit;
}
$usuario = $_SESSION['usuario'];
require 'conecta.php';

$mensaje = "";
$tipo_mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $precio = $conn->real_escape_string($_POST['precio']);
    $stock  = $conn->real_escape_string($_POST['stock']);
    $lote   = $conn->real_escape_string($_POST['lote']);
    $caducidad = $conn->real_escape_string($_POST['caducidad']);

    if (!empty($nombre) && !empty($precio) && !empty($stock) && !empty($lote) && !empty($caducidad)) {
        $sql = "INSERT INTO productos (nombre, precio, stock, lote, fecha_caducidad) 
                VALUES ('$nombre', '$precio', '$stock', '$lote', '$caducidad')";

        if ($conn->query($sql) === TRUE) {
            $mensaje = "¡Producto registrado con éxito!";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error: " . $conn->error;
            $tipo_mensaje = "error";
        }
    } else {
        $mensaje = "Por favor, llena todos los campos.";
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto - SIFA</title>
    
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>

    <nav id="inicio">
        <div class="nav-container">
            <a href="inicio.php">
                <img src="logo.png" alt="logo" class="nav-logo">
            </a>
            <ul class="nav-links">
                <li><a href="#">Usuario: <b><?= htmlspecialchars($usuario) ?></b></a></li>
            </ul>
        </div>
    </nav>

    <div class="main-container">
        
        <h2 class="page-title"><i class="fas fa-box"></i> Nuevo Producto</h2>

        <?php if (!empty($mensaje)): ?>
            <div class="alerta <?= $tipo_mensaje ?>">
                <?= $mensaje ?>
            </div>
        <?php endif; ?>

        <div class="orange-card">
            <form action="alta_producto.php" method="POST">
                
                <div class="form-group">
                    <label>Nombre del Medicamento:</label>
                    <input type="text" name="nombre" placeholder="Ej: Paracetamol 500mg" required>
                </div>

                <div class="form-group">
                    <label>Cantidad Inicial (Stock):</label>
                    <input type="number" name="stock" placeholder="0" required>
                </div>

                <div class="form-group">
                    <label>Número de Lote:</label>
                    <input type="text" name="lote" placeholder="Ej: LTP-9821" required>
                </div>

                <div class="form-group">
                    <label>Fecha de Caducidad:</label>
                    <input type="date" name="caducidad" required>
                </div>

                <div class="form-group">
                    <label>Precio ($):</label>
                    <input type="number" name="precio" step="0.50" placeholder="0.00" required>
                </div>

                <button type="submit" class="btn-submit">Guardar Producto</button>
            
            </form>
        </div>

        <a href="inicio.php" class="btn-volver">Cancelar y volver al Inicio</a>

    </div>

</body>
</html>