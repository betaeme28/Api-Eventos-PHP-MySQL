<?php
// getclientes.php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once 'conexion.php';

// Permite /getclientes.php?id=123 (opcional)
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $stmt = $mysqli->prepare("SELECT id, nombres, apellidos, telefono, correo, direccion FROM cliente WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $res = $mysqli->query("SELECT id, nombres, apellidos, telefono, correo, direccion FROM cliente ORDER BY id DESC");
    $data = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

if ($data && count($data) > 0) {
    echo json_encode($data);
} else {
    echo json_encode([]);
}
