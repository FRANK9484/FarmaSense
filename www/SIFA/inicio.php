<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: iniciarsesion.php");
    exit;
}
$usuario = $_SESSION['usuario'];

require 'conecta.php'; 

$total_productos = 0;
$ventas_hoy = 0;
$por_agotarse = 0;

$sql_total = "SELECT COUNT(*) as total FROM productos";
$resultado = $conn->query($sql_total);
if ($resultado) {
    $fila = $resultado->fetch_assoc();
    $total_productos = $fila['total'];
}

$sql_ventas = "SELECT SUM(total) as venta_dia FROM ventas WHERE DATE(fecha) = CURDATE()";
$resultado = $conn->query($sql_ventas);
if ($resultado) {
    $fila = $resultado->fetch_assoc();
    $ventas_hoy = $fila['venta_dia'] ?? 0;
}

$sql_agotarse = "SELECT COUNT(*) as alerta FROM productos WHERE stock <= 5";
$resultado = $conn->query($sql_agotarse);
if ($resultado) {
    $fila = $resultado->fetch_assoc();
    $por_agotarse = $fila['alerta'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - SIFA</title>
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
                <li><a href="#" style="cursor: default;">Bienvenido, <b><?= htmlspecialchars($usuario) ?></b></a></li>
                <li><a href="cerrarsesion.php" class="logout-link" style="color: #dc3545;">Cerrar sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="slider">
        <div class="slides">
            <div class="slide"><img src="anuncio1.png" alt="Imagen 1"></div>
            <div class="slide"><img src="anuncio2.png" alt="Imagen 2"></div>
            <div class="slide"><img src="anuncio3.png" alt="Imagen 3"></div>
            <div class="slide"><img src="anuncio4.png" alt="Imagen 4"></div>
        </div>
    </div>

    <div class="dashboard-container">
        
        <h2 class="section-title">Resumen del Inventario</h2>
        
        <div class="stats-row">
            <div class="stat-card">
                <i class="fas fa-cubes"></i>
                <h3><?= $total_productos ?></h3>
                <p>Productos Totales</p>
            </div>
            <div class="stat-card" style="border-left-color: #28a745;">
                <i class="fas fa-dollar-sign"></i>
                <h3>$<?= number_format($ventas_hoy, 2); ?></h3>
                <p>Ventas del Día</p>
            </div>
            <div class="stat-card" style="border-left-color: #dc3545;">
                <i class="fas fa-exclamation-circle"></i>
                <h3><?= $por_agotarse ?></h3>
                <p>Por Agotarse</p>
            </div>
        </div>

        <h2 class="section-title">Operaciones</h2>

        <div class="cards-grid">
            <a href="alta_producto.php" class="card card-alta">
                <i class="fas fa-box-open"></i>
                <h3>Dar de Alta</h3>
                <p>Ingresar nueva mercancía</p>
            </a>

            <a href="baja_producto.php" class="card card-baja">
                <i class="fas fa-shopping-cart"></i>
                <h3>Venta / Salida</h3>
                <p>Registrar salida de productos</p>
            </a>

            <a href="inventario.php" class="card card-inv">
                <i class="fas fa-search"></i>
                <h3>Consultar</h3>
                <p>Buscar y ver stock actual</p>
            </a>
        </div>

    </div>

</body>
</html>