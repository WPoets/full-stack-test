<?php
// api/categories.php - CRUD for categories
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);

require_once '../php/config.php';
$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            $res = $conn->query("SELECT * FROM categories WHERE id=$id LIMIT 1");
            $row = $res->fetch_assoc();
            jsonResponse($row ?: ['error' => 'Not found'], $row ? 200 : 404);
        } else {
            $res = $conn->query("SELECT * FROM categories WHERE is_active=1 ORDER BY sort_order ASC");
            $rows = [];
            while ($r = $res->fetch_assoc()) $rows[] = $r;
            jsonResponse($rows);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $name      = sanitize($conn, $data['name'] ?? '');
        $icon_path = sanitize($conn, $data['icon_path'] ?? '');
        $sort_order = (int)($data['sort_order'] ?? 0);
        if (!$name) jsonResponse(['error' => 'Name required'], 400);
        $conn->query("INSERT INTO categories (name, icon_path, sort_order) VALUES ('$name','$icon_path',$sort_order)");
        jsonResponse(['id' => $conn->insert_id, 'message' => 'Category created'], 201);
        break;

    case 'PUT':
        if (!$id) jsonResponse(['error' => 'ID required'], 400);
        $data = json_decode(file_get_contents('php://input'), true);
        $name      = sanitize($conn, $data['name'] ?? '');
        $icon_path = sanitize($conn, $data['icon_path'] ?? '');
        $sort_order = (int)($data['sort_order'] ?? 0);
        $is_active = isset($data['is_active']) ? (int)$data['is_active'] : 1;
        $conn->query("UPDATE categories SET name='$name', icon_path='$icon_path', sort_order=$sort_order, is_active=$is_active WHERE id=$id");
        jsonResponse(['message' => 'Category updated']);
        break;

    case 'DELETE':
        if (!$id) jsonResponse(['error' => 'ID required'], 400);
        $conn->query("UPDATE categories SET is_active=0 WHERE id=$id");
        jsonResponse(['message' => 'Category deleted']);
        break;

    default:
        jsonResponse(['error' => 'Method not allowed'], 405);
}
$conn->close();
