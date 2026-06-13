<?php
/**
 * Security & Utility Helpers
 */

class Helper {
    
    /**
     * Start session if not started
     */
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Generate CSRF Token and store in session
     */
    public static function generateCsrfToken() {
        self::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Validate CSRF Token
     */
    public static function validateCsrf($token) {
        self::startSession();
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Output CSRF input tag
     */
    public static function csrfInput() {
        $token = self::generateCsrfToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Sanitize output data for XSS protection
     */
    public static function escape($data) {
        return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
    }

    /**
     * Send JSON response
     */
    public static function json($status, $message, $data = []) {
        header('Content-Type: application/json');
        echo json_encode(array_merge([
            'status' => $status,
            'message' => $message
        ], $data));
        exit;
    }

    /**
     * Validate and process file upload
     * @param array $file The $_FILES['name'] array
     * @param string $uploadDir Destination directory
     * @param array $allowedMimes Array of allowed mime types
     * @param int $maxSize Max size in bytes
     * @return string|false Filename on success, false on failure (errors will be logged or thrown)
     */
    public static function uploadFile($file, $uploadDir, $allowedMimes, $maxSize = 2097152) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("File upload failed or no file uploaded.");
        }

        // Validate File Size
        if ($file['size'] > $maxSize) {
            throw new Exception("File size exceeds limit (" . ($maxSize / 1024 / 1024) . "MB).");
        }

        // Validate MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        // Extra check for SVG as finfo might return text/xml or text/plain for some SVGs
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($extension === 'svg') {
            $allowedMimes[] = 'text/xml';
            $allowedMimes[] = 'text/plain';
            $allowedMimes[] = 'image/svg+xml';
            $allowedMimes[] = 'image/svg';
        }

        if (!in_array($mimeType, $allowedMimes)) {
            throw new Exception("Invalid file type: " . $mimeType);
        }

        // Sanitize Filename
        $filename = time() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($file['name']));
        $targetFile = $uploadDir . '/' . $filename;

        // Ensure directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return $filename;
        }

        return false;
    }
}
