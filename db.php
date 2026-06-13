<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wpoets_test');

function getPDO($connectDb = true) {
    $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4";
    if ($connectDb) {
        $dsn .= ";dbname=" . DB_NAME;
    }
    
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
        return $pdo;
    } catch (PDOException $e) {
        throw new Exception("Database Connection Error: " . $e->getMessage());
    }
}

function getAllTabs() {
    try {
        $pdo = getPDO();
        $stmt = $pdo->query("SELECT * FROM tabs ORDER BY id ASC");
        return $stmt->fetchAll();
    } catch (Exception) {
        return [];
    }
}

function getSlidesForTab($tabId) {
    try {
        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT * FROM slides WHERE tab_id = ? ORDER BY sort_order ASC, id ASC");
        $stmt->execute([$tabId]);
        return $stmt->fetchAll();
    } catch (Exception) {
        return [];
    }
}
?>
