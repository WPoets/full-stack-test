<?php
/**
 * Slide Model
 */
require_once __DIR__ . '/../config/database.php';

class Slide {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Get all slides, optionally filtered by category and/or status
     * @param int|null $categoryId Filter by category ID
     * @param bool $onlyActive If true, fetch only status = 1 slides
     * @return array
     */
    public function getAll($categoryId = null, $onlyActive = false) {
        $sql = "SELECT s.*, c.title as category_title 
                FROM slides s 
                JOIN categories c ON s.category_id = c.id";
        
        $where = [];
        $params = [];
        
        if ($categoryId !== null) {
            $where[] = "s.category_id = :category_id";
            $params[':category_id'] = $categoryId;
        }
        
        if ($onlyActive) {
            $where[] = "s.status = 1 AND c.status = 1";
        }
        
        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        
        $sql .= " ORDER BY s.sort_order ASC, s.id ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Find slide by ID
     * @param int $id
     * @return array|false
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT s.*, c.title as category_title FROM slides s JOIN categories c ON s.category_id = c.id WHERE s.id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Create a new slide
     * @param array $data
     * @return int last inserted ID
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO slides (category_id, badge, title, description, button_text, button_link, image, sort_order, status)
            VALUES (:category_id, :badge, :title, :description, :button_text, :button_link, :image, :sort_order, :status)
        ");
        
        $stmt->execute([
            ':category_id' => (int)$data['category_id'],
            ':badge' => $data['badge'] ?? null,
            ':title' => $data['title'],
            ':description' => $data['description'] ?? null,
            ':button_text' => $data['button_text'] ?? null,
            ':button_link' => $data['button_link'] ?? null,
            ':image' => $data['image'] ?? null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':status' => (int)($data['status'] ?? 1)
        ]);
        
        return $this->db->lastInsertId();
    }

    /**
     * Update an existing slide
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $sql = "UPDATE slides SET 
                category_id = :category_id, 
                badge = :badge,
                title = :title, 
                description = :description, 
                button_text = :button_text, 
                button_link = :button_link, 
                sort_order = :sort_order, 
                status = :status";
        
        $params = [
            ':id' => $id,
            ':category_id' => (int)$data['category_id'],
            ':badge' => $data['badge'] ?? null,
            ':title' => $data['title'],
            ':description' => $data['description'] ?? null,
            ':button_text' => $data['button_text'] ?? null,
            ':button_link' => $data['button_link'] ?? null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':status' => (int)($data['status'] ?? 1)
        ];

        if (array_key_exists('image', $data)) {
            $sql .= ", image = :image";
            $params[':image'] = $data['image'];
        }

        $sql .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete a slide
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM slides WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Update status
     * @param int $id
     * @param int $status
     * @return bool
     */
    public function toggleStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE slides SET status = :status WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':status' => (int)$status
        ]);
    }

    /**
     * Update sorting order
     * @param array $orders Array of ['id' => X, 'sort_order' => Y]
     * @return bool
     */
    public function updateSortOrder($orders) {
        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare("UPDATE slides SET sort_order = :sort_order WHERE id = :id");
            foreach ($orders as $order) {
                $stmt->execute([
                    ':id' => (int)$order['id'],
                    ':sort_order' => (int)$order['sort_order']
                ]);
            }
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
