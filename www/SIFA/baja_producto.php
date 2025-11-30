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

$sql_lista = "SELECT id, nombre, precio, stock FROM productos WHERE stock > 0 ORDER BY nombre ASC";
$resultado_productos = $conn->query($sql_lista);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_producto = $_POST['id_producto'];
    $cantidad_venta = intval($_POST['cantidad']);

    if ($id_producto && $cantidad_venta > 0) {
        $sql_check = "SELECT nombre, stock, precio FROM productos WHERE id = $id_producto";
        $res = $conn->query($sql_check);
        $producto = $res->fetch_assoc();

        if ($producto) {
            $stock_actual = $producto['stock'];
            $precio = $producto['precio'];
            $nombre = $producto['nombre'];

            if ($stock_actual >= $cantidad_venta) {
                $nuevo_stock = $stock_actual - $cantidad_venta;
                $total_dinero = $precio * $cantidad_venta;

                $conn->query("UPDATE productos SET stock = $nuevo_stock WHERE id = $id_producto");

                $conn->query("INSERT INTO ventas (total, fecha) VALUES ('$total_dinero', NOW())");

                $mensaje = "¡Venta exitosa! Total: $$total_dinero. Quedan $nuevo_stock pzas.";
                $tipo_mensaje = "success";
                
                $resultado_productos = $conn->query($sql_lista); 
            } else {
                $mensaje = "Error: Solo tienes $stock_actual unidades de $nombre.";
                $tipo_mensaje = "error";
            }
        }
    } else {
        $mensaje = "Selecciona un producto y cantidad válida.";
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venta / Salida - SIFA</title>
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
        
        <h2 class="page-title"><i class="fas fa-shopping-cart"></i> Registrar Venta</h2>

        <?php if (!empty($mensaje)): ?>
            <div class="alerta <?= $tipo_mensaje ?>">
                <?= $mensaje ?>
            </div>
        <?php endif; ?>

        <div class="orange-card">
            <form action="baja_producto.php" method="POST">
                
                <div class="form-group">
                    <label>Seleccionar Producto:</label>
                    <select name="id_producto" required>
                        <option value="">-- Elige un medicamento --</option>
                        <?php 
                        if ($resultado_productos->num_rows > 0) {
                            while($row = $resultado_productos->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['nombre'] . " - $" . $row['precio'] . " (Stock: " . $row['stock'] . ")</option>";
                            }
                        } else {
                            echo "<option value=''>No hay productos disponibles</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Cantidad a Vender:</label>
                    <input type="number" name="cantidad" placeholder="1" min="1" required>
                </div>

                <button type="submit" class="btn-submit">Confirmar Venta</button>
            
            </form>
        </div>

        <a href="inicio.php" class="btn-volver">Cancelar y volver al Inicio</a>

    </div>

</body>
</html>