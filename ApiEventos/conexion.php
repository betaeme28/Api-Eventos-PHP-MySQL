<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "eventos";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode([
        'codigo' => -1,
        'mensaje' => 'Error de conexión: ' . $mysqli->connect_error
    ]);
    exit;
}

$mysqli->set_charset('utf8mb4');
