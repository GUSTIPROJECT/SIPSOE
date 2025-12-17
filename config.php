<?php
// config.php - Konfigurasi Database

// Start session PERTAMA sebelum yang lain
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sipsoe_db');

class Database {
    private $conn;
    
public function __construct() {
    try {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, 3307);

        if ($this->conn->connect_error) {
            throw new Exception("Koneksi gagal: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
    } catch (Exception $e) {
        die("Error Database: " . $e->getMessage());
    }
}

    
    public function getConnection() {
        return $this->conn;
    }
    
    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
    
    // Prepared Statement untuk keamanan
    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        
        if ($params) {
            $types = '';
            $values = [];
            
            foreach ($params as $param) {
                if (is_int($param)) {
                    $types .= 'i';
                } elseif (is_double($param)) {
                    $types .= 'd';
                } else {
                    $types .= 's';
                }
                $values[] = $param;
            }
            
            $stmt->bind_param($types, ...$values);
        }
        
        $stmt->execute();
        return $stmt;
    }
}

// Helper Functions
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function checkRole($allowed_roles) {
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: dashboard.php");
        exit();
    }
}
?>