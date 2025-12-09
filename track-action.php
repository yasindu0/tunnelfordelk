<?php
/**
 * Track Config Actions (Downloads, Copies)
 * Public endpoint - no authentication required
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'admin/config.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get parameters
$config_id = intval($_POST['config_id'] ?? 0);
$action_type = $_POST['action'] ?? ''; // 'download' or 'copy'

// Validate
if ($config_id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid config ID']);
    exit;
}

if (!in_array($action_type, ['download', 'copy'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid action type']);
    exit;
}

// Get client info
$ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

try {
    $conn = getDatabaseConnection();
    
    if ($conn) {
        // Start transaction
        $conn->beginTransaction();
        
        try {
            // Update config counters
            if ($action_type === 'download') {
                $stmt = $conn->prepare("UPDATE configurations SET downloads = downloads + 1 WHERE id = ?");
                $stmt->execute([$config_id]);
                
                // Log download
                $stmt = $conn->prepare("
                    INSERT INTO download_stats (config_id, ip_address, user_agent)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$config_id, $ip_address, $user_agent]);
            } else if ($action_type === 'copy') {
                // Add copies column if not exists (for backward compatibility)
                $stmt = $conn->prepare("UPDATE configurations SET copies = copies + 1 WHERE id = ?");
                try {
                    $stmt->execute([$config_id]);
                } catch (PDOException $e) {
                    // Column might not exist, add it
                    $conn->exec("ALTER TABLE configurations ADD COLUMN IF NOT EXISTS copies INT DEFAULT 0");
                    $stmt->execute([$config_id]);
                }
            }
            
            $conn->commit();
            
            echo json_encode([
                'success' => true,
                'message' => ucfirst($action_type) . ' tracked successfully'
            ]);
        } catch (Exception $e) {
            $conn->rollBack();
            throw $e;
        }
    } else {
        // Database not available, track in JSON file
        $stats_file = __DIR__ . '/stats.json';
        $stats = [];
        
        if (file_exists($stats_file)) {
            $stats = json_decode(file_get_contents($stats_file), true) ?? [];
        }
        
        $key = "config_{$config_id}_{$action_type}";
        $stats[$key] = ($stats[$key] ?? 0) + 1;
        
        file_put_contents($stats_file, json_encode($stats, JSON_PRETTY_PRINT));
        
        echo json_encode([
            'success' => true,
            'message' => ucfirst($action_type) . ' tracked'
        ]);
    }
} catch (Exception $e) {
    error_log('Track action error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to track action'
    ]);
}
