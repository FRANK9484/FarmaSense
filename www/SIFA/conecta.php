<?php
$db_servidor = "localhost";
$db_usuario = "root";
$db_contrasena = "";
$db_nombre = "sifa";

$conn = new mysqli($db_servidor, $db_usuario, $db_contrasena, $db_nombre);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>