<?php
// api/slides.php - CRUD for slides
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);

require_once '../php/config.php';
$conn = getDBConnection();
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$category_id = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            $res = $conn->query("SELECT * FROM slides WHERE id=$id LIMIT 1");
            $row = $res->fetch_assoc();
            jsonResponse($row ?: ['error' => 'Not found'], $row ? 200 : 404);
        } elseif ($category_id) {
            $res = $conn->query("SELECT * FROM slides WHERE category_id=$category_id AND is_active=1 ORDER BY sort_order ASC");
            $rows = [];
            while ($r = $res->fetch_assoc()) $rows[] = $r;
            jsonResponse($rows);
        } else {
            // Return all categories with their slides (nested)
            $cats = $conn->query("SELECT * FROM categories WHERE is_active=1 ORDER BY sort_order ASC");
            $result = [];
            while ($cat = $cats->fetch_assoc()) {
                $cid = $cat['id'];
                $sRes = $conn->query("SELECT * FROM slides WHERE category_id=$cid AND is_active=1 ORDER BY sort_order ASC");
                $cat['slides'] = [];
                while ($s = $sRes->fetch_assoc()) $cat['slides'][] = $s;
                $result[] = $cat;
            }
            jsonResponse($result);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $category_id = (int)($data['category_id'] ?? 0);
        $tag_label   = sanitize($conn, $data['tag_label'] ?? '');
        $title       = sanitize($conn, $data['title'] ?? '');
        $learn_more_url = sanitize($conn, $data['learn_more_url'] ?? '#');
        $image_path  = sanitize($conn, $data['image_path'] ?? '');
        $sort_order  = (int)($data['sort_order'] ?? 0);
        if (!$category_id || !$title) jsonResponse(['error' => 'category_id and title required'], 400);
        $conn->query("INSERT INTO slides (category_id, tag_label, title, learn_more_url, image_path, sort_order)
                      VALUES ($category_id,'$tag_label','$title','$learn_more_url','$image_path',$sort_order)");
        jsonResponse(['id' => $conn->insert_id, 'message' => 'Slide created'], 201);
        break;

    case 'PUT':
        if (!$id) jsonResponse(['error' => 'ID required'], 400);
        $data = json_decode(file_get_contents('php://input'), true);
        $tag_label   = sanitize($conn, $data['tag_label'] ?? '');
        $title       = sanitize($conn, $data['title'] ?? '');
        $learn_more_url = sanitize($conn, $data['learn_more_url'] ?? '#');
        $image_path  = sanitize($conn, $data['image_path'] ?? '');
        $sort_order  = (int)($data['sort_order'] ?? 0);
        $is_active   = isset($data['is_active']) ? (int)$data['is_active'] : 1;
        $conn->query("UPDATE slides SET tag_label='$tag_label', title='$title', learn_more_url='$learn_more_url',
                      image_path='$image_path', sort_order=$sort_order, is_active=$is_active WHERE id=$id");
        jsonResponse(['message' => 'Slide updated']);
        break;

    case 'DELETE':
        if (!$id) jsonResponse(['error' => 'ID required'], 400);
        $conn->query("UPDATE slides SET is_active=0 WHERE id=$id");
        jsonResponse(['message' => 'Slide deleted']);
        break;

    default:
        jsonResponse(['error' => 'Method not allowed'], 405);
}
$conn->close();
