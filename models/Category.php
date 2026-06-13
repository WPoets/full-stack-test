<?php
/**
 * Category Model
 */
require_once __DIR__ . '/../config/database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Get all categories, ordered by sort_order
     * @param bool $onlyActive If true, fetch only status = 1 categories
     * @return array
     */
    public function getAll($onlyActive = false) {
        $sql = "SELECT * FROM categories";
        if ($onlyActive) {
            $sql .= " WHERE status = 1";
        }
        $sql .= " ORDER BY sort_order ASC, id ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Find category by ID
     * @param int $id
     * @return array|false
     */
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Create a new category
     * @param array $data
     * @return int last inserted ID
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO categories (title, icon, sort_order, status)
            VALUES (:title, :icon, :sort_order, :status)
        ");
        
        $stmt->execute([
            ':title' => $data['title'],
            ':icon' => $data['icon'] ?? null,
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':status' => (int)($data['status'] ?? 1)
        ]);
        
        return $this->db->lastInsertId();
    }

    /**
     * Update an existing category
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $sql = "UPDATE categories SET 
                title = :title, 
                sort_order = :sort_order, 
                status = :status";
        
        $params = [
            ':id' => $id,
            ':title' => $data['title'],
            ':sort_order' => (int)($data['sort_order'] ?? 0),
            ':status' => (int)($data['status'] ?? 1)
        ];

        if (array_key_exists('icon', $data)) {
            $sql .= ", icon = :icon";
            $params[':icon'] = $data['icon'];
        }

        $sql .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Delete a category
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        // Handled in a transaction just in case, though DB has cascade
        try {
            $this->db->beginTransaction();
            
            // Delete category
            $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
            $result = $stmt->execute([':id' => $id]);
            
            $this->db->commit();
            return $result;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Update statuses
     * @param int $id
     * @param int $status
     * @return bool
     */
    public function toggleStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE categories SET status = :status WHERE id = :id");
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
            $stmt = $this->db->prepare("UPDATE categories SET sort_order = :sort_order WHERE id = :id");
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
