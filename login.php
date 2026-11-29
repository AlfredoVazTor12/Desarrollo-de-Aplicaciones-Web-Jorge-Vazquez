<?php
session_start();
require 'config/conexion.php';

if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

// Inicialización automática de datos semilla si la tabla usuarios está vacía
try {
    $countUsers = (int) $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
    if ($countUsers === 0) {
        $hashDefault = password_hash('admin123', PASSWORD_DEFAULT);
        $stmtSeedUser = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
        $stmtSeedUser->execute(['Administrador', 'admin@devtrack.com', $hashDefault]);
        $adminId = (int) $pdo->lastInsertId();

        $stmtSeedProj = $pdo->prepare(
            "INSERT INTO proyectos (nombre, email_lider, tecnologia, repo_publico, progreso, estado, usuario_id) VALUES (?, ?, ?, ?, ?, 1, ?)"
        );
        $stmtSeedProj->execute(['backend-api-v1', 'carlos.dev@devtrack.com', 'js', 1, 75, $adminId]);
        $stmtSeedProj->execute(['frontend-dashboard', 'ana.ui@devtrack.com', 'js', 1, 40, $adminId]);
        $stmtSeedProj->execute(['auth-microservice', 'admin@devtrack.com', 'py', 0, 100, $adminId]);
        $stmtSeedProj->execute(['core-banking-service', 'luis.java@devtrack.com', 'java', 0, 100, $adminId]);
    }
} catch (PDOException $e) {
    // Si aún no se importó el SQL, el error se mostrará al intentar autenticar
}

$error = "";
$exito = isset($_GET['registrado']) ? "Cuenta creada correctamente. Ya puedes iniciar sesión." : "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, nombre, password FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Credenciales incorrectas.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevTrack | Acceso al Sistema</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="justify-content: center; align-items: center;">
    <div class="panel" style="width: 400px;">
        <div class="panel-header">
            <h3>DevTrack | Acceso al Sistema</h3>
            <span class="demo-tag">LOGIN</span>
        </div>
        <div class="panel-body">
            <?php if ($exito): ?>
                <div style="background: #e3fcef; color: #006644; padding: 10px; margin-bottom: 15px; border: 1px solid #36b37e; font-size: 0.85rem;">
                    <?= htmlspecialchars($exito) ?>
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div style="background: #ffebe6; color: #bf2600; padding: 10px; margin-bottom: 15px; border: 1px solid #ff5630; font-size: 0.85rem;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="admin@devtrack.com">
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-primary full-width">Ingresar al Sistema</button>
            </form>
            <div style="margin-top: 15px; text-align: center; font-size: 0.85rem; color: #5e6c84;">
                ¿No tienes cuenta? <a href="registro.php" style="color: #0052cc; font-weight: bold; text-decoration: none;">Regístrate aquí</a>
            </div>
        </div>
    </div>
</body>
</html>
