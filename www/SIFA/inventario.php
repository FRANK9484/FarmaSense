<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: iniciarsesion.php");
    exit;
}
$usuario = $_SESSION['usuario'];
require 'conecta.php';

$busqueda = "";
$where = "";

if (isset($_GET['q'])) {
    $busqueda = $conn->real_escape_string($_GET['q']);
    $where = "WHERE nombre LIKE '%$busqueda%' OR lote LIKE '%$busqueda%'";
}

$sql = "SELECT * FROM productos $where ORDER BY fecha_caducidad ASC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - SIFA</title>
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
        
        <div class="page-header">
            <h2 class="page-title"><i class="fas fa-list"></i> Inventario General</h2>
            
            <form action="inventario.php" method="GET" class="search-box">
                <input type="text" name="q" placeholder="Buscar por nombre o lote..." value="<?= htmlspecialchars($busqueda) ?>">
                <button type="submit"><i class="fas fa-search"></i> Buscar</button>
                <?php if($busqueda): ?>
                    <a href="inventario.php" style="padding: 10px; color: #666;">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Lote</th>
                        <th>Stock</th>
                        <th>Precio</th>
                        <th>Caducidad</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado->num_rows > 0): ?>
                        <?php 
                        $hoy = date('Y-m-d');
                        $alerta_fecha = date('Y-m-d', strtotime('+90 days'));

                        while($row = $resultado->fetch_assoc()): 
                            $fecha_cad = $row['fecha_caducidad'];
                            
                            if ($fecha_cad < $hoy) {
                                $clase = "badge-danger";
                                $texto = "CADUCADO";
                                $icono = "fa-times-circle";
                            } elseif ($fecha_cad <= $alerta_fecha) {
                                $clase = "badge-warning";
                                $texto = "POR CADUCAR";
                                $icono = "fa-exclamation-triangle";
                            } else {
                                $clase = "badge-success";
                                $texto = "OK";
                                $icono = "fa-check-circle";
                            }
                        ?>
                            <tr>
                                <td style="font-weight: bold; color: #333;"><?= $row['nombre'] ?></td>
                                <td><?= $row['lote'] ?></td>
                                
                                <td style="<?= $row['stock'] <= 5 ? 'color: red; font-weight: bold;' : '' ?>">
                                    <?= $row['stock'] ?> pzas
                                </td>
                                
                                <td>$<?= number_format($row['precio'], 2) ?></td>
                                <td><?= date("d/m/Y", strtotime($fecha_cad)) ?></td> <td>
                                    <span class="badge <?= $clase ?>">
                                        <i class="fas <?= $icono ?>"></i> <?= $texto ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #777;">
                                <i class="fas fa-box-open" style="font-size: 30px; margin-bottom: 10px; display:block;"></i>
                                No se encontraron productos.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <center>
            <a href="inicio.php" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al Inicio</a>
        </center>

    </div>

</body>
</html>