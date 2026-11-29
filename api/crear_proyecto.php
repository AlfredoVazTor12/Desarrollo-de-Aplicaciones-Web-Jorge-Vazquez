<?php
session_start();
require '../config/conexion.php';
header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Sesión no autorizada.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$nombre = trim($data['nombre'] ?? '');
$email = trim($data['email'] ?? '');
$tecnologia = $data['tecnologia'] ?? '';
$repo = !empty($data['repositorio']) ? 1 : 0;

if (strlen($nombre) < 4 || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($tecnologia)) {
    echo json_encode(['status' => 'error', 'message' => 'Datos inválidos en el servidor.']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO proyectos (nombre, email_lider, tecnologia, repo_publico, usuario_id) VALUES (?, ?, ?, ?, ?)");
if ($stmt->execute([$nombre, $email, $tecnologia, $repo, $_SESSION['usuario_id']])) {
    echo json_encode(['status' => 'success', 'message' => "El proyecto \"$nombre\" se registró correctamente."]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al guardar el proyecto en la base de datos.']);
}
?>
