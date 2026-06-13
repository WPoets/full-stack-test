<?php
/**
 * Category AJAX Router
 */
require_once __DIR__ . '/../controllers/CategoryController.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

$controller = new CategoryController();

switch ($action) {
    case 'list':
        $controller->getListJson();
        break;
    case 'get':
        $id = (int)($_GET['id'] ?? 0);
        $controller->getDetails($id);
        break;
    case 'create':
        $controller->store();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->destroy();
        break;
    case 'toggle_status':
        $controller->toggleStatus();
        break;
    case 'sort':
        $controller->sort();
        break;
    default:
        Helper::json('error', 'Invalid action: ' . $action);
        break;
}
