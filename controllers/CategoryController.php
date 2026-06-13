<?php
/**
 * Category Controller
 */
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/Helper.php';

class CategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    /**
     * Render the admin categories view
     */
    public function index() {
        $categories = $this->categoryModel->getAll();
        include __DIR__ . '/../views/admin/categories.php';
    }

    /**
     * Get all categories in JSON format (useful for tables or select dropdowns)
     */
    public function getListJson() {
        try {
            $categories = $this->categoryModel->getAll();
            Helper::json('success', 'Categories retrieved successfully.', ['categories' => $categories]);
        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Get details of a single category for editing
     */
    public function getDetails($id) {
        try {
            $category = $this->categoryModel->find($id);
            if (!$category) {
                throw new Exception("Category not found.");
            }
            Helper::json('success', 'Category details retrieved.', ['category' => $category]);
        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Handle Create Category
     */
    public function store() {
        try {
            // Verify CSRF
            if (!isset($_POST['csrf_token']) || !Helper::validateCsrf($_POST['csrf_token'])) {
                throw new Exception("CSRF validation failed.");
            }

            // Validate fields
            $title = trim($_POST['title'] ?? '');
            if (empty($title)) {
                throw new Exception("Category Title is required.");
            }

            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

            $iconFilename = null;
            // Handle file upload
            if (isset($_FILES['icon']) && $_FILES['icon']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadDir = dirname(__DIR__) . '/uploads';
                $allowedMimes = ['image/png', 'image/jpeg', 'image/gif', 'image/svg+xml'];
                $iconFilename = Helper::uploadFile($_FILES['icon'], $uploadDir, $allowedMimes);
                if (!$iconFilename) {
                    throw new Exception("Failed to upload icon.");
                }
            }

            $data = [
                'title' => $title,
                'icon' => $iconFilename,
                'sort_order' => $sort_order,
                'status' => $status
            ];

            $catId = $this->categoryModel->create($data);
            Helper::json('success', 'Category created successfully.', ['id' => $catId]);

        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Handle Update Category
     */
    public function update() {
        try {
            // Verify CSRF
            if (!isset($_POST['csrf_token']) || !Helper::validateCsrf($_POST['csrf_token'])) {
                throw new Exception("CSRF validation failed.");
            }

            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new Exception("Invalid Category ID.");
            }

            $category = $this->categoryModel->find($id);
            if (!$category) {
                throw new Exception("Category not found.");
            }

            // Validate fields
            $title = trim($_POST['title'] ?? '');
            if (empty($title)) {
                throw new Exception("Category Title is required.");
            }

            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

            $data = [
                'title' => $title,
                'sort_order' => $sort_order,
                'status' => $status
            ];

            // Handle file upload if a new one is selected
            if (isset($_FILES['icon']) && $_FILES['icon']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadDir = dirname(__DIR__) . '/uploads';
                $allowedMimes = ['image/png', 'image/jpeg', 'image/gif', 'image/svg+xml'];
                $iconFilename = Helper::uploadFile($_FILES['icon'], $uploadDir, $allowedMimes);
                if ($iconFilename) {
                    $data['icon'] = $iconFilename;
                    
                    // Optional: delete old icon from disk if it was an uploaded file
                    if (!empty($category['icon'])) {
                        $oldPath = $uploadDir . '/' . $category['icon'];
                        if (is_file($oldPath)) {
                            @unlink($oldPath);
                        }
                    }
                } else {
                    throw new Exception("Failed to upload new icon.");
                }
            }

            $this->categoryModel->update($id, $data);
            Helper::json('success', 'Category updated successfully.');

        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Handle Delete Category
     */
    public function destroy() {
        try {
            // Verify CSRF
            if (!isset($_POST['csrf_token']) || !Helper::validateCsrf($_POST['csrf_token'])) {
                throw new Exception("CSRF validation failed.");
            }

            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new Exception("Invalid Category ID.");
            }

            $category = $this->categoryModel->find($id);
            if (!$category) {
                throw new Exception("Category not found.");
            }

            // Get all slides belonging to this category to clean up slide images
            require_once __DIR__ . '/../models/Slide.php';
            $slideModel = new Slide();
            $slides = $slideModel->getAll($id);
            $uploadDir = dirname(__DIR__) . '/uploads';

            // Delete category icon
            if (!empty($category['icon'])) {
                $iconPath = $uploadDir . '/' . $category['icon'];
                if (is_file($iconPath)) {
                    @unlink($iconPath);
                }
            }

            // Delete slides images
            foreach ($slides as $slide) {
                if (!empty($slide['image'])) {
                    $imagePath = $uploadDir . '/' . $slide['image'];
                    if (is_file($imagePath)) {
                        @unlink($imagePath);
                    }
                }
            }

            // Perform deletion (cascades to slides in DB)
            $this->categoryModel->delete($id);
            Helper::json('success', 'Category and its slides deleted successfully.');

        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Handle Status Toggle
     */
    public function toggleStatus() {
        try {
            if (!isset($_POST['csrf_token']) || !Helper::validateCsrf($_POST['csrf_token'])) {
                throw new Exception("CSRF validation failed.");
            }

            $id = (int)($_POST['id'] ?? 0);
            $status = (int)($_POST['status'] ?? 0);

            if ($id <= 0) {
                throw new Exception("Invalid Category ID.");
            }

            $this->categoryModel->toggleStatus($id, $status);
            Helper::json('success', 'Category status updated successfully.');

        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Handle Sort Order Update
     */
    public function sort() {
        try {
            if (!isset($_POST['csrf_token']) || !Helper::validateCsrf($_POST['csrf_token'])) {
                throw new Exception("CSRF validation failed.");
            }

            $orders = $_POST['orders'] ?? [];
            if (empty($orders) || !is_array($orders)) {
                throw new Exception("Invalid sort data.");
            }

            $this->categoryModel->updateSortOrder($orders);
            Helper::json('success', 'Category sorting updated successfully.');

        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }
}
