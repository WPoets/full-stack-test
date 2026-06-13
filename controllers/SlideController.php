<?php
/**
 * Slide Controller
 */
require_once __DIR__ . '/../models/Slide.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/Helper.php';

class SlideController {
    private $slideModel;
    private $categoryModel;

    public function __construct() {
        $this->slideModel = new Slide();
        $this->categoryModel = new Category();
    }

    /**
     * Render the admin slides view
     */
    public function index() {
        $slides = $this->slideModel->getAll();
        $categories = $this->categoryModel->getAll(true); // get active categories for dropdown
        include __DIR__ . '/../views/admin/slides.php';
    }

    /**
     * Get all slides in JSON format
     */
    public function getListJson() {
        try {
            $catId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int)$_GET['category_id'] : null;
            $slides = $this->slideModel->getAll($catId);
            Helper::json('success', 'Slides retrieved successfully.', ['slides' => $slides]);
        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Get details of a single slide for editing
     */
    public function getDetails($id) {
        try {
            $slide = $this->slideModel->find($id);
            if (!$slide) {
                throw new Exception("Slide not found.");
            }
            Helper::json('success', 'Slide details retrieved.', ['slide' => $slide]);
        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Handle Create Slide
     */
    public function store() {
        try {
            // Verify CSRF
            if (!isset($_POST['csrf_token']) || !Helper::validateCsrf($_POST['csrf_token'])) {
                throw new Exception("CSRF validation failed.");
            }

            // Validate fields
            $category_id = (int)($_POST['category_id'] ?? 0);
            if ($category_id <= 0) {
                throw new Exception("Please select a valid Category.");
            }

            $title = trim($_POST['title'] ?? '');
            if (empty($title)) {
                throw new Exception("Slide Title is required.");
            }

            $badge = trim($_POST['badge'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $button_text = trim($_POST['button_text'] ?? '');
            $button_link = trim($_POST['button_link'] ?? '');
            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

            $imageFilename = null;
            // Handle file upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadDir = dirname(__DIR__) . '/uploads';
                $allowedMimes = ['image/png', 'image/jpeg', 'image/gif', 'image/svg+xml'];
                $imageFilename = Helper::uploadFile($_FILES['image'], $uploadDir, $allowedMimes);
                if (!$imageFilename) {
                    throw new Exception("Failed to upload slide image.");
                }
            } else {
                throw new Exception("Slide image is required.");
            }

            $data = [
                'category_id' => $category_id,
                'badge' => $badge,
                'title' => $title,
                'description' => $description,
                'button_text' => $button_text,
                'button_link' => $button_link,
                'image' => $imageFilename,
                'sort_order' => $sort_order,
                'status' => $status
            ];

            $slideId = $this->slideModel->create($data);
            Helper::json('success', 'Slide created successfully.', ['id' => $slideId]);

        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Handle Update Slide
     */
    public function update() {
        try {
            // Verify CSRF
            if (!isset($_POST['csrf_token']) || !Helper::validateCsrf($_POST['csrf_token'])) {
                throw new Exception("CSRF validation failed.");
            }

            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new Exception("Invalid Slide ID.");
            }

            $slide = $this->slideModel->find($id);
            if (!$slide) {
                throw new Exception("Slide not found.");
            }

            // Validate fields
            $category_id = (int)($_POST['category_id'] ?? 0);
            if ($category_id <= 0) {
                throw new Exception("Please select a valid Category.");
            }

            $title = trim($_POST['title'] ?? '');
            if (empty($title)) {
                throw new Exception("Slide Title is required.");
            }

            $badge = trim($_POST['badge'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $button_text = trim($_POST['button_text'] ?? '');
            $button_link = trim($_POST['button_link'] ?? '');
            $sort_order = (int)($_POST['sort_order'] ?? 0);
            $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

            $data = [
                'category_id' => $category_id,
                'badge' => $badge,
                'title' => $title,
                'description' => $description,
                'button_text' => $button_text,
                'button_link' => $button_link,
                'sort_order' => $sort_order,
                'status' => $status
            ];

            // Handle file upload if a new one is selected
            if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $uploadDir = dirname(__DIR__) . '/uploads';
                $allowedMimes = ['image/png', 'image/jpeg', 'image/gif', 'image/svg+xml'];
                $imageFilename = Helper::uploadFile($_FILES['image'], $uploadDir, $allowedMimes);
                if ($imageFilename) {
                    $data['image'] = $imageFilename;
                    
                    // delete old slide image
                    if (!empty($slide['image'])) {
                        $oldPath = $uploadDir . '/' . $slide['image'];
                        if (is_file($oldPath)) {
                            @unlink($oldPath);
                        }
                    }
                } else {
                    throw new Exception("Failed to upload new slide image.");
                }
            }

            $this->slideModel->update($id, $data);
            Helper::json('success', 'Slide updated successfully.');

        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }

    /**
     * Handle Delete Slide
     */
    public function destroy() {
        try {
            // Verify CSRF
            if (!isset($_POST['csrf_token']) || !Helper::validateCsrf($_POST['csrf_token'])) {
                throw new Exception("CSRF validation failed.");
            }

            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                throw new Exception("Invalid Slide ID.");
            }

            $slide = $this->slideModel->find($id);
            if (!$slide) {
                throw new Exception("Slide not found.");
            }

            // Delete slide image from disk
            if (!empty($slide['image'])) {
                $uploadDir = dirname(__DIR__) . '/uploads';
                $imagePath = $uploadDir . '/' . $slide['image'];
                if (is_file($imagePath)) {
                    @unlink($imagePath);
                }
            }

            $this->slideModel->delete($id);
            Helper::json('success', 'Slide deleted successfully.');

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
                throw new Exception("Invalid Slide ID.");
            }

            $this->slideModel->toggleStatus($id, $status);
            Helper::json('success', 'Slide status updated successfully.');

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

            $this->slideModel->updateSortOrder($orders);
            Helper::json('success', 'Slide sorting updated successfully.');

        } catch (Exception $e) {
            Helper::json('error', $e->getMessage());
        }
    }
}
