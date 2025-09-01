<?php
// update.php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
header('Access-Control-Allow-Methods: POST, PUT, OPTIONS');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once 'conexion.php';

// Lee JSON si viene, si no usa $_POST (para jQuery serialize)
$inputJson = json_decode(file_get_contents('php://input'), true);
$src = is_array($inputJson) ? $inputJson : $_POST;

$id        = isset($src['id'])        ? intval($src['id']) : 0;
$nombres   = isset($src['nombres'])   ? trim($src['nombres'])   : '';
$apellidos = isset($src['apellidos']) ? trim($src['apellidos']) : '';
$telefono  = isset($src['telefono'])  ? trim($src['telefono'])  : '';
$correo    = isset($src['correo'])    ? trim($src['correo'])    : '';
$direccion = isset($src['direccion']) ? trim($src['direccion']) : '';

if (!in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT'])) {
    http_response_code(405);
    echo json_encode(['codigo' => -1, 'mensaje' => 'Método no permitido']);
    exit;
}

if ($id <= 0 || $nombres === '' || $apellidos === '' || $telefono === '' || $correo === '' || $direccion === '') {
    http_response_code(400);
    echo json_encode(['codigo' => -1, 'mensaje' => 'Faltan datos obligatorios o ID inválido']);
    exit;
}

$stmt = $mysqli->prepare("UPDATE cliente SET nombres=?, apellidos=?, telefono=?, correo=?, direccion=? WHERE id=?");
$stmt->bind_param("sssssi", $nombres, $apellidos, $telefono, $correo, $direccion, $id);
$ok = $stmt->execute();

if ($ok && $stmt->affected_rows >= 0) { // >=0: si no cambió nada igual es OK
    echo json_encode(['codigo' => 1, 'mensaje' => 'Registro actualizado correctamente']);
} else {
    http_response_code(500);
    echo json_encode(['codigo' => -1, 'mensaje' => 'No se pudo actualizar el cliente']);
}
$stmt->close();
