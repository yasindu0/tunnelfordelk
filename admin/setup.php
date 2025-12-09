<?php
/**
 * Database Setup and Migration Script
 * Run this file once to create the database structure
 */

require_once 'config.php';

// First, create database if it doesn't exist
try {
    $conn = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true
        ]
    );
    
    // Create database
    $conn->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<h2>✓ Database Created/Verified</h2>";
    
    // Now connect to the specific database
    $conn->exec("USE `" . DB_NAME . "`");
    echo "<h2>✓ Database Connected Successfully</h2>";
    echo "<p>Database: " . DB_NAME . "</p>";
    
} catch (PDOException $e) {
    die("<h2>✗ Database Connection Failed</h2><p>" . $e->getMessage() . "</p><p>Please ensure MySQL is running and credentials are correct in config.php</p>");
}

// Create tables directly
echo "<h2>Creating Tables...</h2>";
echo "<div style='font-family: monospace; background: #f5f5f5; padding: 10px;'>";

$tables = [
    'admin_users' => "CREATE TABLE IF NOT EXISTS admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL,
        is_active BOOLEAN DEFAULT TRUE,
        INDEX idx_username (username),
        INDEX idx_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'configurations' => "CREATE TABLE IF NOT EXISTS configurations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        config TEXT NOT NULL,
        isp ENUM('dialog', 'mobitel', 'hutch', 'airtel', 'slt', 'other') DEFAULT 'other',
        file_path VARCHAR(500) NULL,
        file_name VARCHAR(255) NULL,
        file_type VARCHAR(100) NULL,
        file_size INT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_by INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        downloads INT DEFAULT 0,
        copies INT DEFAULT 0,
        INDEX idx_isp (isp),
        INDEX idx_active (is_active),
        INDEX idx_created_at (created_at),
        FOREIGN KEY (created_by) REFERENCES admin_users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'activity_logs' => "CREATE TABLE IF NOT EXISTS activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        action VARCHAR(100) NOT NULL,
        details TEXT,
        ip_address VARCHAR(45),
        user_agent VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user_id (user_id),
        INDEX idx_action (action),
        INDEX idx_created_at (created_at),
        FOREIGN KEY (user_id) REFERENCES admin_users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'login_attempts' => "CREATE TABLE IF NOT EXISTS login_attempts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ip_address VARCHAR(45) NOT NULL,
        username VARCHAR(50),
        attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        success BOOLEAN DEFAULT FALSE,
        INDEX idx_ip_time (ip_address, attempt_time),
        INDEX idx_username (username)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'user_sessions' => "CREATE TABLE IF NOT EXISTS user_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        session_id VARCHAR(128) NOT NULL UNIQUE,
        ip_address VARCHAR(45),
        user_agent VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        expires_at TIMESTAMP NULL DEFAULT NULL,
        INDEX idx_session_id (session_id),
        INDEX idx_user_id (user_id),
        INDEX idx_expires_at (expires_at),
        FOREIGN KEY (user_id) REFERENCES admin_users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'download_stats' => "CREATE TABLE IF NOT EXISTS download_stats (
        id INT AUTO_INCREMENT PRIMARY KEY,
        config_id INT NOT NULL,
        downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        ip_address VARCHAR(45),
        user_agent VARCHAR(255),
        INDEX idx_config_id (config_id),
        INDEX idx_downloaded_at (downloaded_at),
        FOREIGN KEY (config_id) REFERENCES configurations(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    'contact_messages' => "CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        ip_address VARCHAR(45),
        user_agent VARCHAR(255),
        status ENUM('unread', 'read') DEFAULT 'unread',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

$success_count = 0;
$error_count = 0;

foreach ($tables as $table_name => $sql) {
    try {
        $conn->exec($sql);
        echo "<div style='color: green;'>✓ Created table: $table_name</div>";
        $success_count++;
    } catch (PDOException $e) {
        echo "<div style='color: red;'>✗ Error creating $table_name: " . $e->getMessage() . "</div>";
        $error_count++;
    }
}

echo "</div>";

echo "<h2>Migration Summary</h2>";
echo "<p><strong>Success:</strong> $success_count tables</p>";
echo "<p><strong>Errors:</strong> $error_count tables</p>";

// Create default admin user
echo "<h2>Creating Default Admin User...</h2>";
try {
    // Check if admin exists
    $stmt = $conn->query("SELECT COUNT(*) as count FROM admin_users WHERE username = 'admin'");
    $row = $stmt->fetch();
    
    if ($row['count'] == 0) {
        $password_hash = password_hash('admin123', PASSWORD_ARGON2ID);
        $stmt = $conn->prepare("INSERT INTO admin_users (username, password, email) VALUES (?, ?, ?)");
        $stmt->execute(['admin', $password_hash, 'admin@tunnelforde.lk']);
        echo "<p style='color: green;'>✓ Default admin user created</p>";
        echo "<p><strong>Username:</strong> admin<br><strong>Password:</strong> admin123</p>";
        echo "<p style='color: red;'><strong>⚠️ IMPORTANT: Change this password immediately after first login!</strong></p>";
    } else {
        echo "<p style='color: blue;'>ℹ Admin user already exists</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error creating admin user: " . $e->getMessage() . "</p>";
}

// Verify tables
echo "<h2>Verifying Tables...</h2>";
try {
    $tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>✓ $table</li>";
    }
    echo "</ul>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error verifying tables: " . $e->getMessage() . "</p>";
}

echo "<h2>Setup Complete!</h2>";
echo "<p>Your database is ready to use. You can now:</p>";
echo "<ul>";
echo "<li><a href='login-new.php'>Login to Admin Dashboard</a></li>";
echo "<li><a href='../free-new.html'>View Public Configs Page</a></li>";
echo "</ul>";

echo "<hr>";
echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li>Login with <strong>username: admin</strong> and <strong>password: admin123</strong></li>";
echo "<li>Change the default password immediately</li>";
echo "<li>Start adding your configurations</li>";
echo "<li>Delete this setup.php file for security</li>";
echo "</ol>";

?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Setup - Tunnel Forde LK</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f9fafb;
        }
        h2 {
            color: #1f2937;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 10px;
            margin-top: 30px;
        }
        code {
            background: #e5e7eb;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        a {
            color: #3b82f6;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
</body>
</html>
