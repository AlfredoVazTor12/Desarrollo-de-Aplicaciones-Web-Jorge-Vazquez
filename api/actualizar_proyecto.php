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
$nombre = trim($data['nombre'] ?? '');
$tecnologia = $data['tecnologia'] ?? '';
$progreso = intval($data['progreso'] ?? 0);

if ($id <= 0 || strlen($nombre) < 4 || $progreso < 0 || $progreso > 100) {
    echo json_encode(['status' => 'error', 'message' => 'Parámetros inválidos.']);
    exit;
}

$stmt = $pdo->prepare("UPDATE proyectos SET nombre = ?, tecnologia = ?, progreso = ? WHERE id = ?");
if ($stmt->execute([$nombre, $tecnologia, $progreso, $id])) {
    echo json_encode(['status' => 'success', 'message' => 'Los cambios del proyecto se han guardado.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo actualizar el registro.']);
}
?>
