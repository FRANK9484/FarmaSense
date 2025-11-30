<?php
session_start();
require 'conecta.php'; 

$mensaje = "";
$tipo_mensaje = "";
$nombre = "";
$apellido = "";
$email = "";
$telefono = "";
$password = "";
$confirmar = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['accion']) && $_POST['accion'] === "registrar") {
    
    $nombre = ucwords(strtolower(trim($_POST['nombre'])));
    $apellido = ucwords(strtolower(trim($_POST['apellido'])));
    
    $email = $_POST['email'];
    $telefono = trim($_POST['telefono']);
    $password = $_POST['contraseña'];
    $confirmar = $_POST['confirmarcontraseña'];

    if ($password !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
        $tipo_mensaje = "error";
        $password = "";
        $confirmar = "";
    } else {
        $verificar = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $verificar->bind_param("s", $email);
        $verificar->execute();
        $verificar->store_result();

        if ($verificar->num_rows > 0) {
            $mensaje = "Este correo ya está registrado.";
            $tipo_mensaje = "error";
            $password = "";
            $confirmar = "";
        } else {
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, apellido, email, telefono, contrasena) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nombre, $apellido, $email, $telefono, $password);

            if ($stmt->execute()) {
                $_SESSION['usuario'] = $nombre . " " . $apellido;
                echo "<script>alert('¡Cuenta creada con éxito!'); window.location.href='inicio.php';</script>";
                exit;
            } else {
                $mensaje = "Error al registrar: " . $stmt->error;
                $tipo_mensaje = "error";
            }
            $stmt->close();
        }
        $verificar->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - SIFA</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f6f9;
            padding: 20px;
        }

        nav { display: none; }
        .main-container { width: 100%; max-width: 500px; margin: 0; }
        .page-title { text-align: center; margin-bottom: 20px; font-size: 1.8rem; color: #333; }
        .links-login { text-align: center; margin-top: 20px; }
        .links-login a { color: #4a90e2; text-decoration: none; font-weight: bold; }
        
        .password-wrapper {
            position: relative;
        }
        .password-wrapper i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            cursor: pointer;
            z-index: 10;
        }
    </style>
</head>
<body>

    <div class="main-container">
        
        <h2 class="page-title">Crear Nueva Cuenta</h2>

        <?php if (!empty($mensaje)): ?>
            <div class="alerta <?= $tipo_mensaje ?>">
                <?= $mensaje ?>
            </div>
        <?php endif; ?>

        <div class="blue-card">
            <form action="crearcuenta.php" method="POST">
                
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" value="<?= htmlspecialchars($nombre) ?>" placeholder="Tu Nombre" required style="text-transform: capitalize;">
                </div>

                <div class="form-group">
                    <label>Apellido:</label>
                    <input type="text" name="apellido" value="<?= htmlspecialchars($apellido) ?>" placeholder="Tu Apellido" required style="text-transform: capitalize;">
                </div>

                <div class="form-group">
                    <label>Correo Electrónico:</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="ejemplo@correo.com" required>
                </div>

                <div class="form-group">
                    <label>Teléfono:</label>
                    <input type="tel" name="telefono" value="<?= htmlspecialchars($telefono) ?>" placeholder="5512345678" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>

                <div class="form-group">
                    <label>Contraseña:</label>
                    <div class="password-wrapper">
                        <input type="password" name="contraseña" id="pass1" value="<?= htmlspecialchars($password) ?>" placeholder="Crea una contraseña" required>
                        <i class="fas fa-eye" onclick="togglePassword('pass1', this)"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label>Confirmar Contraseña:</label>
                    <div class="password-wrapper">
                        <input type="password" name="confirmarcontraseña" id="pass2" value="<?= htmlspecialchars($confirmar) ?>" placeholder="Repite la contraseña" required>
                        <i class="fas fa-eye" onclick="togglePassword('pass2', this)"></i>
                    </div>
                </div>

                <input type="hidden" name="accion" value="registrar">

                <button type="submit" class="btn-submit">Crear cuenta</button>
            
            </form>
        </div>

        <div class="links-login">
            <a href="iniciarsesion.php">¿Ya tienes cuenta? Iniciar Sesión</a>
            <br><br>
            <a href="index.html">← Volver al inicio</a>
        </div>

    </div>

    <script>
        function togglePassword(inputId, icon) {
            var input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>

</body>
</html>