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
$id = intval($data['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'ID inválido.']);
    exit;
}

$stmt = $pdo->prepare("UPDATE proyectos SET estado = 0 WHERE id = ?");
if ($stmt->execute([$id])) {
    echo json_encode(['status' => 'success', 'message' => 'Proyecto desactivado del sistema.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al desactivar el proyecto.']);
}
?>
