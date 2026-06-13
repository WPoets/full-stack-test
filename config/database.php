<?php
/**
 * Database Connection Config
 */

class Database {
    private static $host = '127.0.0.1';
    private static $db_name = 'wpoets_assignment';
    private static $username = 'root';
    private static $password = 'password';
    private static $conn = null;

    public static function getConnection() {
        if (self::$conn === null) {
            try {
                self::$conn = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$db_name . ";charset=utf8mb4",
                    self::$username,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $exception) {
                error_log("Database Connection Error: " . $exception->getMessage());
                die(json_encode([
                    'status' => 'error',
                    'message' => 'Database connection failed. Please check logs.'
                ]));
            }
        }
        return self::$conn;
    }
}
