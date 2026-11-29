<?php
session_start();
require 'config/conexion.php';

if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($nombre) < 3) {
        $error = "El nombre debe tener al menos 3 caracteres.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Ingresa un correo electrónico válido.";
    } elseif (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        $stmtCheck = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmtCheck->execute([$email]);
        if ($stmtCheck->fetch()) {
            $error = "Este correo ya está registrado.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmtInsert = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            if ($stmtInsert->execute([$nombre, $email, $hash])) {
                header("Location: login.php?registrado=1");
                exit;
            } else {
                $error = "No se pudo completar el registro.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevTrack | Registro de Usuario</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="justify-content: center; align-items: center;">
    <div class="panel" style="width: 400px;">
        <div class="panel-header">
            <h3>DevTrack | Crear Cuenta</h3>
            <span class="demo-tag">REGISTRO</span>
        </div>
        <div class="panel-body">
            <?php if ($error): ?>
                <div style="background: #ffebe6; color: #bf2600; padding: 10px; margin-bottom: 15px; border: 1px solid #ff5630; font-size: 0.85rem;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="registro.php">
                <div class="form-group">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required placeholder="Ej: Ana López">
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="usuario@devtrack.com">
                </div>
                <div class="form-group">
                    <label for="password">Contraseña (mínimo 6 caracteres)</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-primary full-width">Registrar Usuario</button>
            </form>
            <div style="margin-top: 15px; text-align: center; font-size: 0.85rem; color: #5e6c84;">
                ¿Ya tienes cuenta? <a href="login.php" style="color: #0052cc; font-weight: bold; text-decoration: none;">Inicia sesión</a>
            </div>
        </div>
    </div>
</body>
</html>
