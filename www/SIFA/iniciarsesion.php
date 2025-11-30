<?php
session_start();
require 'conecta.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND contrasena = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['usuario'] = $row['nombre']; 
        header("Location: inicio.php");
        exit;
    } else {
        $mensaje = "Correo o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - SIFA</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        * { box-sizing: border-box; }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f6f9;
            padding-top: 0;
            margin: 0;
        }

        nav { display: none; }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border-top: 5px solid #2ebd64;
        }

        .login-logo { width: 150px; margin-bottom: 20px; }
        .login-title { color: #333; margin-bottom: 30px; font-size: 1.5rem; text-transform: uppercase; letter-spacing: 1px; }

        .input-group { 
            margin-bottom: 20px; 
            position: relative; 
            width: 100%;
        }
        
        .input-group input {
            width: 100%;
            border-radius: 50px !important; 
            padding: 15px 50px 15px 50px !important; 
            border: 1px solid #ddd !important;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s;
            background-color: #fff;
            height: 50px !important; 
            line-height: normal;
        }

        .input-group input:focus { 
            border-color: #2ebd64 !important;
            box-shadow: 0 0 5px rgba(46, 189, 100, 0.2); 
        }

        .icono-izquierda { 
            position: absolute; 
            left: 20px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: #999; 
            font-size: 18px;
            pointer-events: none; 
            z-index: 5;
        }

        .icono-ojo {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            cursor: pointer;
            font-size: 18px;
            z-index: 10;
        }
        .icono-ojo:hover { color: #333; }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #2ebd64;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
            height: 50px;
        }
        .btn-login:hover { background: #25a053; }

        .links-login { margin-top: 20px; font-size: 0.9rem; }
        .links-login a { color: #666; text-decoration: none; }
        .links-login a:hover { color: #2ebd64; }
        
        .error-msg { color: red; margin-bottom: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>

    <div class="login-card">
        <img src="logo.png" alt="SIFA Logo" class="login-logo">
        <h2 class="login-title">Bienvenido</h2>

        <?php if(!empty($mensaje)): ?>
            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> <?= $mensaje ?></p>
        <?php endif; ?>

        <form action="iniciarsesion.php" method="POST">
            
            <div class="input-group">
                <i class="fas fa-envelope icono-izquierda"></i>
                <input type="email" name="email" placeholder="Correo Electrónico" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock icono-izquierda"></i>
                <input type="password" name="password" id="loginPass" placeholder="Contraseña" required>
                <i class="fas fa-eye icono-ojo" onclick="toggleLoginPassword()"></i>
            </div>

            <button type="submit" class="btn-login">INGRESAR</button>

        </form>

        <div class="links-login">
            <a href="index.html">← Volver al inicio</a>
            <br><br>
            <a href="crearcuenta.php">¿No tienes cuenta? Regístrate</a>
        </div>
    </div>

    <script>
        function toggleLoginPassword() {
            var input = document.getElementById("loginPass");
            var icon = document.querySelector(".icono-ojo");
            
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