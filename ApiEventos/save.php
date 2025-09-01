<?php
// save.php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once 'conexion.php';

// Acepta tanto application/x-www-form-urlencoded (jQuery serialize) como JSON
$inputJson = json_decode(file_get_contents('php://input'), true);
$src = is_array($inputJson) ? $inputJson : $_POST;

$nombres   = isset($src['nombres'])   ? trim($src['nombres'])   : '';
$apellidos = isset($src['apellidos']) ? trim($src['apellidos']) : '';
$telefono  = isset($src['telefono'])  ? trim($src['telefono'])  : '';
$correo    = isset($src['correo'])    ? trim($src['correo'])    : '';
$direccion = isset($src['direccion']) ? trim($src['direccion']) : '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['codigo' => -1, 'mensaje' => 'Método no permitido']);
    exit;
}

if ($nombres === '' || $apellidos === '' || $telefono === '' || $correo === '' || $direccion === '') {
    http_response_code(400);
    echo json_encode(['codigo' => -1, 'mensaje' => 'Faltan datos obligatorios']);
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO cliente (nombres, apellidos, telefono, correo, direccion) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss", $nombres, $apellidos, $telefono, $correo, $direccion);
$ok = $stmt->execute();

if ($ok && $stmt->affected_rows > 0) {
    echo json_encode(['codigo' => 1, 'mensaje' => 'Registro creado correctamente', 'id' => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(['codigo' => -1, 'mensaje' => 'No fue posible crear el cliente']);
}
$stmt->close();
