<?php
// config.php - Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Change to your DB user
define('DB_PASS', '');            // Change to your DB password
define('DB_NAME', 'delphianlogic');
define('BASE_URL', '');           // e.g. '/your-subfolder' or leave blank

function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        http_response_code(500);
        die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function sanitize($conn, $val) {
    return $conn->real_escape_string(trim($val));
}
