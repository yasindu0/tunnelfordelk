<?php
/**
 * Tunnel Forde LK - Configuration File
 * Store sensitive configuration and database settings
 */

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Colombo');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tunnel_forde_lk');

// Security Settings
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', password_hash('TunnelForde@2025', PASSWORD_ARGON2ID)); // Change this password!
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// File Paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads/');
define('JSON_FILE', ROOT_PATH . '/free.json');

// Site Settings
define('SITE_NAME', 'Tunnel Forde LK');
define('SITE_URL', 'https://tunnelfordelk.shop');
define('ADMIN_EMAIL', 'fordelktunnel@gmail.com');

// Security Headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1); // Enable if using HTTPS
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CSRF Token Generation
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// CSRF Token Validation
function validateCSRFToken($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

// Sanitize Input
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Redirect Function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Check session timeout
function checkSessionTimeout() {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_unset();
        session_destroy();
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

// Rate Limiting for Login
function checkLoginAttempts() {
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
        $_SESSION['last_attempt_time'] = time();
    }
    
    // Reset attempts after timeout
    if (time() - $_SESSION['last_attempt_time'] > LOGIN_TIMEOUT) {
        $_SESSION['login_attempts'] = 0;
    }
    
    if ($_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
        $remaining_time = LOGIN_TIMEOUT - (time() - $_SESSION['last_attempt_time']);
        if ($remaining_time > 0) {
            return [
                'allowed' => false,
                'message' => "Too many login attempts. Please wait " . ceil($remaining_time / 60) . " minutes."
            ];
        } else {
            $_SESSION['login_attempts'] = 0;
        }
    }
    
    return ['allowed' => true];
}

// Increment login attempts
function incrementLoginAttempts() {
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = 0;
    }
    $_SESSION['login_attempts']++;
    $_SESSION['last_attempt_time'] = time();
}

// Reset login attempts
function resetLoginAttempts() {
    $_SESSION['login_attempts'] = 0;
}

// Log activity (you can extend this to write to a file or database)
function logActivity($action, $details = '') {
    $log_entry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'action' => $action,
        'details' => $details,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
    ];
    
    // Write to log file (create logs directory first)
    $log_file = ROOT_PATH . '/logs/activity.log';
    $log_dir = dirname($log_file);
    
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    file_put_contents($log_file, json_encode($log_entry) . PHP_EOL, FILE_APPEND);
}

// Database Connection Function
function getDatabaseConnection() {
    try {
        $conn = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $conn;
    } catch(PDOException $e) {
        // Log error but don't die - allow fallback to JSON
        error_log('Database connection error: ' . $e->getMessage());
        return false;
    }
}

// Success/Error Messages
function setMessage($type, $message) {
    $_SESSION['message'] = [
        'type' => $type, // 'success', 'error', 'warning', 'info'
        'text' => $message
    ];
}

function getMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        return $message;
    }
    return null;
}

// Validate V2Ray Config Format
function validateV2RayConfig($config) {
    // Basic validation - check if it starts with vless:// or vmess://
    return (strpos($config, 'vless://') === 0 || strpos($config, 'vmess://') === 0);
}

// Database Helper Functions
class ConfigDB {
    private $conn;
    
    public function __construct() {
        $this->conn = getDatabaseConnection();
        if ($this->conn === false) {
            throw new Exception('Database connection failed');
        }
    }
    
    // Get all configs
    public function getAllConfigs() {
        if (!$this->conn) return [];
        $stmt = $this->conn->query("SELECT * FROM configurations WHERE is_active = 1 ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    
    // Get config by ID
    public function getConfigById($id) {
        if (!$this->conn) return null;
        $stmt = $this->conn->prepare("SELECT * FROM configurations WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    // Add new config
    public function addConfig($title, $config, $isp = 'other', $created_by = 1, $file_path = null, $file_name = null, $file_type = null, $file_size = null) {
        if (!$this->conn) return false;
        $stmt = $this->conn->prepare("
            INSERT INTO configurations (title, config, isp, created_by, file_path, file_name, file_type, file_size)
            VALUES (:title, :config, :isp, :created_by, :file_path, :file_name, :file_type, :file_size)
        ");
        
        return $stmt->execute([
            'title' => $title,
            'config' => $config,
            'isp' => $isp,
            'created_by' => $created_by,
            'file_path' => $file_path,
            'file_name' => $file_name,
            'file_type' => $file_type,
            'file_size' => $file_size
        ]);
    }
    
    // Update config
    public function updateConfig($id, $title, $config, $isp = 'other') {
        if (!$this->conn) return false;
        $stmt = $this->conn->prepare("
            UPDATE configurations 
            SET title = :title, config = :config, isp = :isp
            WHERE id = :id
        ");
        
        return $stmt->execute([
            'id' => $id,
            'title' => $title,
            'config' => $config,
            'isp' => $isp
        ]);
    }
    
    // Delete config (soft delete)
    public function deleteConfig($id) {
        if (!$this->conn) return false;
        $stmt = $this->conn->prepare("UPDATE configurations SET is_active = 0 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    // Hard delete config
    public function hardDeleteConfig($id) {
        if (!$this->conn) return false;
        $stmt = $this->conn->prepare("DELETE FROM configurations WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    // Increment downloads
    public function incrementDownloads($id) {
        if (!$this->conn) return false;
        $stmt = $this->conn->prepare("UPDATE configurations SET downloads = downloads + 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
    
    // Get statistics
    public function getStats() {
        if (!$this->conn) return ['total_configs' => 0, 'total_downloads' => 0, 'isp_breakdown' => []];
        $stats = [];
        
        // Total configs
        $stmt = $this->conn->query("SELECT COUNT(*) as total FROM configurations WHERE is_active = 1");
        $stats['total_configs'] = $stmt->fetch()['total'];
        
        // Total downloads
        $stmt = $this->conn->query("SELECT SUM(downloads) as total FROM configurations WHERE is_active = 1");
        $stats['total_downloads'] = $stmt->fetch()['total'] ?? 0;
        
        // ISP breakdown
        $stmt = $this->conn->query("
            SELECT isp, COUNT(*) as count 
            FROM configurations 
            WHERE is_active = 1 
            GROUP BY isp
        ");
        $stats['isp_breakdown'] = $stmt->fetchAll();
        
        return $stats;
    }
}

// Activity Log Helper
function logUserActivity($user_id, $action, $details = '') {
    try {
        $conn = getDatabaseConnection();
        $stmt = $conn->prepare("
            INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent)
            VALUES (:user_id, :action, :details, :ip_address, :user_agent)
        ");
        
        $stmt->execute([
            'user_id' => $user_id,
            'action' => $action,
            'details' => $details,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
    } catch (PDOException $e) {
        // Fallback to file logging
        logActivity($action, $details);
    }
}

// Check if database is available
function isDatabaseAvailable() {
    try {
        $conn = getDatabaseConnection();
        return $conn !== false;
    } catch (Exception $e) {
        return false;
    }
}
?>
