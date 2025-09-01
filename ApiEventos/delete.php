<?php
// delete.php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
header('Access-Control-Allow-Methods: DELETE, POST, OPTIONS');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once 'conexion.php';

// Admitimos DELETE con JSON y también POST con form-data (por si lo necesitas)
$inputJson = json_decode(file_get_contents('php://input'), true);
$src = is_array($inputJson) ? $inputJson : $_POST;

$id = isset($src['id']) ? intval($src['id']) : 0;

if (!in_array($_SERVER['REQUEST_METHOD'], ['DELETE', 'POST'])) {
    http_response_code(405);
    echo json_encode(['codigo' => -1, 'mensaje' => 'Método no permitido']);
    exit;
}

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['codigo' => -1, 'mensaje' => 'ID no proporcionado o incorrecto']);
    exit;
}

$stmt = $mysqli->prepare("DELETE FROM cliente WHERE id = ?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();

if ($ok && $stmt->affected_rows > 0) {
    echo json_encode(['codigo' => 1, 'mensaje' => 'Registro eliminado correctamente']);
} else {
    http_response_code(404);
    echo json_encode(['codigo' => -1, 'mensaje' => 'No se encontró el cliente o no se pudo eliminar']);
}
$stmt->close();
