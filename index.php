<?php
/**
 * Application Entry Point & Router
 */

// Load necessary controller files
require_once __DIR__ . '/controllers/Helper.php';
require_once __DIR__ . '/config/database.php';

// Initialize session
Helper::startSession();

// Simple route handling
$route = $_GET['route'] ?? '';

switch ($route) {
    case 'admin':
        require_once __DIR__ . '/controllers/CategoryController.php';
        // Admin home page just shows index view
        include __DIR__ . '/views/admin/index.php';
        break;

    case 'admin/categories':
        require_once __DIR__ . '/controllers/CategoryController.php';
        $controller = new CategoryController();
        $controller->index();
        break;

    case 'admin/slides':
        require_once __DIR__ . '/controllers/SlideController.php';
        $controller = new SlideController();
        $controller->index();
        break;

    case '':
    default:
        // Public slide view
        require_once __DIR__ . '/models/Category.php';
        require_once __DIR__ . '/models/Slide.php';

        $categoryModel = new Category();
        $slideModel = new Slide();

        try {
            // Fetch only active categories and slides to display in the public slider
            $categories = $categoryModel->getAll(true);
            $slides = $slideModel->getAll(null, true);

            // Group slides by category
            $categorySlides = [];
            foreach ($categories as $cat) {
                $categorySlides[$cat['id']] = [];
            }
            foreach ($slides as $slide) {
                if (isset($categorySlides[$slide['category_id']])) {
                    $categorySlides[$slide['category_id']][] = $slide;
                }
            }

            // Render public view
            include __DIR__ . '/views/public/slider.php';
        } catch (Exception $e) {
            echo "An error occurred: " . htmlspecialchars($e->getMessage());
        }
        break;
}
