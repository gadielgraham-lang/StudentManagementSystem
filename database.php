<?php
/**
 * Database Configuration - Pure PHP PDO
 * For Tanzanian School Management System
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'school_management_tz');
define('DB_USER', 'root');
define('DB_PASS', 'frst!yr@2025'); // Change if you have MySQL password

// Set timezone to Tanzania
date_default_timezone_set('Africa/Dar_es_Salaam');

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $e) {
            die("Database Connection Failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
}

// Function to get DB connection (for easy access)
function getDB() {
    return Database::getInstance()->getConnection();
}
?>