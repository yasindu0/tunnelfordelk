<?php
/**
 * Tunnel Forde LK - Backend API Handler
 * Handles all AJAX requests for the admin dashboard
 */

require_once 'config.php';

// Set JSON response header
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn() || !checkSessionTimeout()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get action
$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    // Handle GET requests (read-only operations)
    try {
        switch ($action) {
            case 'get_messages':
                handleGetMessages();
                exit;
                
            default:
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid action']);
                exit;
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        exit;
    }
}

// Only accept POST requests for write operations
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Validate CSRF token
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
    exit;
}

// Get action
$action = $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'add_config':
            handleAddConfig();
            break;
            
        case 'edit_config':
            handleEditConfig();
            break;
            
        case 'delete_config':
            handleDeleteConfig();
            break;
            
        case 'get_config':
            handleGetConfig();
            break;
            
        case 'get_stats':
            handleGetStats();
            break;
            
        case 'update_settings':
            handleUpdateSettings();
            break;
            
        case 'export_configs':
            handleExportConfigs();
            break;
            
        case 'import_configs':
            handleImportConfigs();
            break;
            
        case 'clear_activity':
            handleClearActivity();
            break;
            
        case 'clear_messages':
            handleClearMessages();
            break;
            
        case 'mark_message_read':
            handleMarkMessageRead();
            break;
            
        case 'delete_multiple_configs':
            handleDeleteMultipleConfigs();
            break;
            
        case 'delete_all_configs':
            handleDeleteAllConfigs();
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
    logActivity('api_error', $e->getMessage());
}

/**
 * Handle Add Config
 */
function handleAddConfig() {
    $title = sanitize($_POST['title'] ?? '');
    $config = sanitize($_POST['config'] ?? '');
    $isp = sanitize($_POST['isp'] ?? 'other');
    
    // Validation
    if (empty($title) || empty($config)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Title and config are required']);
        exit;
    }
    
    if (!validateV2RayConfig($config)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid V2Ray config format']);
        exit;
    }
    
    // Handle file upload
    $file_path = null;
    $file_name = null;
    $file_type = null;
    $file_size = null;
    
    if (isset($_FILES['config_file']) && $_FILES['config_file']['error'] === UPLOAD_ERR_OK) {
        $upload_result = handleFileUpload($_FILES['config_file']);
        if ($upload_result['success']) {
            $file_path = $upload_result['path'];
            $file_name = $upload_result['name'];
            $file_type = $upload_result['type'];
            $file_size = $upload_result['size'];
        }
    }
    
    // Try database first, fallback to JSON
    try {
        if (isDatabaseAvailable()) {
            $db = new ConfigDB();
            $success = $db->addConfig($title, $config, $isp, 1, $file_path, $file_name, $file_type, $file_size);
            
            if ($success) {
                logActivity('config_added', "Title: $title, ISP: $isp, Source: database");
                echo json_encode([
                    'success' => true,
                    'message' => 'Config added successfully to database',
                    'source' => 'database'
                ]);
            } else {
                throw new Exception('Database insert failed');
            }
        } else {
            // Fallback to JSON
            $json_data = loadJsonData();
            
            $new_config = [
                'title' => $title,
                'config' => $config,
                'isp' => $isp,
                'file_path' => $file_path,
                'file_name' => $file_name,
                'file_type' => $file_type,
                'file_size' => $file_size,
                'created_at' => date('Y-m-d H:i:s'),
                'downloads' => 0
            ];
            
            $json_data['files'][] = $new_config;
            
            if (saveJsonData($json_data)) {
                logActivity('config_added', "Title: $title, ISP: $isp, Source: json");
                echo json_encode([
                    'success' => true,
                    'message' => 'Config added successfully',
                    'config' => $new_config,
                    'source' => 'json'
                ]);
            } else {
                throw new Exception('JSON save failed');
            }
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to save config: ' . $e->getMessage()]);
    }
}

/**
 * Handle Edit Config
 */
function handleEditConfig() {
    $index = intval($_POST['index'] ?? -1);
    $title = sanitize($_POST['title'] ?? '');
    $config = sanitize($_POST['config'] ?? '');
    $isp = sanitize($_POST['isp'] ?? 'other');
    
    // Validation
    if (empty($title) || empty($config)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Title and config are required']);
        exit;
    }
    
    if (!validateV2RayConfig($config)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid V2Ray config format']);
        exit;
    }
    
    try {
        if (isDatabaseAvailable()) {
            // Get config ID from index
            $db = new ConfigDB();
            $allConfigs = $db->getAllConfigs();
            
            if ($index < 0 || $index >= count($allConfigs)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid config index']);
                exit;
            }
            
            $configId = $allConfigs[$index]['id'];
            $success = $db->updateConfig($configId, $title, $config, $isp);
            
            if ($success) {
                logActivity('config_edited', "ID: $configId, Title: $title, Source: database");
                echo json_encode([
                    'success' => true,
                    'message' => 'Config updated successfully',
                    'source' => 'database'
                ]);
            } else {
                throw new Exception('Database update failed');
            }
        } else {
            // Fallback to JSON
            $json_data = loadJsonData();
            $configs = $json_data['files'];
            
            if ($index < 0 || $index >= count($configs)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid config index']);
                exit;
            }
            
            $old_downloads = $configs[$index]['downloads'] ?? 0;
            $configs[$index] = [
                'title' => $title,
                'config' => $config,
                'isp' => $isp,
                'updated_at' => date('Y-m-d H:i:s'),
                'downloads' => $old_downloads
            ];
            
            $json_data['files'] = $configs;
            
            if (saveJsonData($json_data)) {
                logActivity('config_edited', "Index: $index, Title: $title, Source: json");
                echo json_encode([
                    'success' => true,
                    'message' => 'Config updated successfully',
                    'config' => $configs[$index],
                    'source' => 'json'
                ]);
            } else {
                throw new Exception('JSON save failed');
            }
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to update config: ' . $e->getMessage()]);
    }
}

/**
 * Handle Delete Config
 */
function handleDeleteConfig() {
    $index = intval($_POST['index'] ?? -1);
    
    try {
        if (isDatabaseAvailable()) {
            $db = new ConfigDB();
            $allConfigs = $db->getAllConfigs();
            
            if ($index < 0 || $index >= count($allConfigs)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid config index']);
                exit;
            }
            
            $configId = $allConfigs[$index]['id'];
            $deleted_title = $allConfigs[$index]['title'];
            $file_path = $allConfigs[$index]['file_path'] ?? null;
            
            // Delete uploaded file if exists
            if ($file_path && file_exists($file_path)) {
                @unlink($file_path);
            }
            
            // Hard delete from database
            $success = $db->hardDeleteConfig($configId);
            
            if ($success) {
                logActivity('config_deleted', "ID: $configId, Title: $deleted_title, Source: database");
                echo json_encode([
                    'success' => true,
                    'message' => 'Config deleted successfully',
                    'source' => 'database'
                ]);
            } else {
                throw new Exception('Database delete failed');
            }
        } else {
            // Fallback to JSON
            $json_data = loadJsonData();
            $configs = $json_data['files'];
            
            if ($index < 0 || $index >= count($configs)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid config index']);
                exit;
            }
            
            $deleted_title = $configs[$index]['title'];
            $file_path = $configs[$index]['file_path'] ?? null;
            
            // Delete uploaded file if exists
            if ($file_path && file_exists($file_path)) {
                @unlink($file_path);
            }
            
            array_splice($configs, $index, 1);
            $json_data['files'] = $configs;
            
            if (saveJsonData($json_data)) {
                logActivity('config_deleted', "Title: $deleted_title, Source: json");
                echo json_encode([
                    'success' => true,
                    'message' => 'Config deleted successfully',
                    'source' => 'json'
                ]);
            } else {
                throw new Exception('JSON save failed');
            }
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to delete config: ' . $e->getMessage()]);
    }
}

/**
 * Handle Get Config
 */
function handleGetConfig() {
    $index = intval($_POST['index'] ?? -1);
    
    // Load configs
    $json_data = loadJsonData();
    $configs = $json_data['files'];
    
    // Validation
    if ($index < 0 || $index >= count($configs)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid config index']);
        exit;
    }
    
    echo json_encode([
        'success' => true,
        'config' => $configs[$index]
    ]);
}

/**
 * Handle Get Statistics
 */
function handleGetStats() {
    $json_data = loadJsonData();
    $configs = $json_data['files'];
    
    // Calculate statistics
    $total_configs = count($configs);
    $total_downloads = array_sum(array_column($configs, 'downloads'));
    
    // Get activity log stats
    $log_file = ROOT_PATH . '/logs/activity.log';
    $recent_activities = [];
    
    if (file_exists($log_file)) {
        $logs = file($log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $recent_activities = array_slice(array_reverse($logs), 0, 10);
        $recent_activities = array_map(function($log) {
            return json_decode($log, true);
        }, $recent_activities);
    }
    
    // ISP breakdown
    $isp_stats = [];
    foreach ($configs as $config) {
        $isp = $config['isp'] ?? 'other';
        if (!isset($isp_stats[$isp])) {
            $isp_stats[$isp] = 0;
        }
        $isp_stats[$isp]++;
    }
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_configs' => $total_configs,
            'total_downloads' => $total_downloads,
            'active_configs' => $total_configs,
            'isp_breakdown' => $isp_stats,
            'recent_activities' => $recent_activities
        ]
    ]);
}

/**
 * Handle Update Settings
 */
function handleUpdateSettings() {
    $settings = $_POST['settings'] ?? [];
    
    if (empty($settings)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No settings provided']);
        exit;
    }
    
    // Here you can implement settings update logic
    // For now, we'll just log it
    logActivity('settings_updated', json_encode($settings));
    
    echo json_encode([
        'success' => true,
        'message' => 'Settings updated successfully'
    ]);
}

/**
 * Handle Export Configs
 */
function handleExportConfigs() {
    $json_data = loadJsonData();
    
    $export = [
        'exported_at' => date('Y-m-d H:i:s'),
        'total_configs' => count($json_data['files']),
        'configs' => $json_data['files']
    ];
    
    logActivity('configs_exported', 'Exported ' . count($json_data['files']) . ' configs');
    
    echo json_encode([
        'success' => true,
        'data' => $export
    ]);
}

/**
 * Handle Import Configs
 */
function handleImportConfigs() {
    $import_data = $_POST['import_data'] ?? '';
    
    if (empty($import_data)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No import data provided']);
        exit;
    }
    
    $imported = json_decode($import_data, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid JSON format']);
        exit;
    }
    
    if (!isset($imported['configs']) || !is_array($imported['configs'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid import format']);
        exit;
    }
    
    // Load existing configs
    $json_data = loadJsonData();
    
    // Merge with existing
    foreach ($imported['configs'] as $config) {
        if (isset($config['title']) && isset($config['config'])) {
            $json_data['files'][] = $config;
        }
    }
    
    // Save to file
    if (saveJsonData($json_data)) {
        logActivity('configs_imported', 'Imported ' . count($imported['configs']) . ' configs');
        echo json_encode([
            'success' => true,
            'message' => count($imported['configs']) . ' configs imported successfully'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to save imported configs']);
    }
}

/**
 * Helper: Load JSON data
 */
function loadJsonData() {
    if (!file_exists(JSON_FILE)) {
        return ['files' => []];
    }
    
    $content = file_get_contents(JSON_FILE);
    $data = json_decode($content, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['files' => []];
    }
    
    return $data;
}

/**
 * Helper: Save JSON data
 */
function saveJsonData($data) {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return file_put_contents(JSON_FILE, $json) !== false;
}

/**
 * Helper: Handle file upload
 */
function handleFileUpload($file) {
    $upload_dir = ROOT_PATH . '/uploads/configs/';
    
    // Create directory if not exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Validate file
    $allowed_types = ['text/plain', 'application/json', 'application/octet-stream'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File too large'];
    }
    
    // Generate unique filename
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('config_', true) . '.' . $ext;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true,
            'path' => 'uploads/configs/' . $filename,
            'name' => $file['name'],
            'type' => $file['type'],
            'size' => $file['size']
        ];
    }
    
    return ['success' => false, 'message' => 'Upload failed'];
}

/**
 * Handle Clear Activity
 */
function handleClearActivity() {
    try {
        $conn = getDatabaseConnection();
        
        if ($conn) {
            // Clear activity_logs table
            $stmt = $conn->prepare("DELETE FROM activity_logs");
            $stmt->execute();
            
            echo json_encode([
                'success' => true,
                'message' => 'Activity logs cleared successfully'
            ]);
            
            logActivity('activity_clear', 'All activity logs cleared');
        } else {
            // If no database, return success anyway
            echo json_encode([
                'success' => true,
                'message' => 'Activity logs cleared'
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to clear activity logs: ' . $e->getMessage()
        ]);
    }
}

/**
 * Handle Get Messages
 */
function handleGetMessages() {
    try {
        $conn = getDatabaseConnection();
        $messages = [];
        
        if ($conn) {
            // Check if table exists
            try {
                $stmt = $conn->query("
                    SELECT * FROM contact_messages 
                    ORDER BY created_at DESC
                ");
                $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Table doesn't exist, return empty array
                error_log('Contact messages table error: ' . $e->getMessage());
                $messages = [];
            }
        } else {
            // Fallback to JSON file
            $messages_file = ROOT_PATH . '/messages.json';
            if (file_exists($messages_file)) {
                $messages = json_decode(file_get_contents($messages_file), true) ?? [];
            }
        }
        
        echo json_encode([
            'success' => true,
            'messages' => $messages
        ]);
    } catch (Exception $e) {
        error_log('Get messages error: ' . $e->getMessage());
        echo json_encode([
            'success' => true,
            'messages' => []
        ]);
    }
}

/**
 * Handle Clear Messages
 */
function handleClearMessages() {
    try {
        $conn = getDatabaseConnection();
        
        if ($conn) {
            $stmt = $conn->prepare("DELETE FROM contact_messages");
            $stmt->execute();
        } else {
            // Clear JSON file
            $messages_file = ROOT_PATH . '/messages.json';
            file_put_contents($messages_file, json_encode([]));
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'All messages cleared successfully'
        ]);
        
        logActivity('messages_clear', 'All contact messages cleared');
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to clear messages: ' . $e->getMessage()
        ]);
    }
}

/**
 * Handle Mark Message Read
 */
function handleMarkMessageRead() {
    $message_id = intval($_POST['message_id'] ?? 0);
    
    if ($message_id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid message ID']);
        return;
    }
    
    try {
        $conn = getDatabaseConnection();
        
        if ($conn) {
            $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
            $stmt->execute([$message_id]);
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Message marked as read'
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update message: ' . $e->getMessage()
        ]);
    }
}

/**
 * Handle Delete Multiple Configs
 */
function handleDeleteMultipleConfigs() {
    $config_ids = json_decode($_POST['config_ids'] ?? '[]', true);
    
    if (empty($config_ids) || !is_array($config_ids)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'No configs selected']);
        return;
    }
    
    try {
        $conn = getDatabaseConnection();
        $deleted_count = 0;
        
        if ($conn) {
            // Get file paths before deleting
            $placeholders = str_repeat('?,', count($config_ids) - 1) . '?';
            $stmt = $conn->prepare("SELECT file_path FROM configurations WHERE id IN ($placeholders) AND file_path IS NOT NULL");
            $stmt->execute($config_ids);
            $file_paths = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // Delete uploaded files
            foreach ($file_paths as $file_path) {
                if ($file_path && file_exists($file_path)) {
                    @unlink($file_path);
                }
            }
            
            // Delete from database
            $stmt = $conn->prepare("DELETE FROM configurations WHERE id IN ($placeholders)");
            $stmt->execute($config_ids);
            $deleted_count = $stmt->rowCount();
            
            logActivity('configs_bulk_delete', "Deleted $deleted_count configurations");
        } else {
            // Fallback to JSON
            $json_data = file_exists(JSON_FILE) ? json_decode(file_get_contents(JSON_FILE), true) : ['files' => []];
            $configs = $json_data['files'] ?? [];
            
            // Remove selected configs and delete their files
            $configs = array_filter($configs, function($config, $index) use ($config_ids) {
                $should_delete = in_array($index, $config_ids) || in_array($config['id'] ?? $index, $config_ids);
                
                // Delete file if config is being removed
                if ($should_delete && isset($config['file_path']) && file_exists($config['file_path'])) {
                    @unlink($config['file_path']);
                }
                
                return !$should_delete;
            }, ARRAY_FILTER_USE_BOTH);
            
            $deleted_count = count($json_data['files']) - count($configs);
            
            // Reindex array
            $json_data['files'] = array_values($configs);
            file_put_contents(JSON_FILE, json_encode($json_data, JSON_PRETTY_PRINT));
            
            logActivity('configs_bulk_delete', "Deleted $deleted_count configurations (JSON)");
        }
        
        echo json_encode([
            'success' => true,
            'message' => "Successfully deleted $deleted_count configuration(s)",
            'deleted_count' => $deleted_count
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete configurations: ' . $e->getMessage()
        ]);
    }
}

/**
 * Handle Delete All Configs
 */
function handleDeleteAllConfigs() {
    try {
        $conn = getDatabaseConnection();
        $deleted_count = 0;
        
        if ($conn) {
            // Get all file paths before deleting
            $stmt = $conn->query("SELECT file_path FROM configurations WHERE file_path IS NOT NULL");
            $file_paths = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // Delete all uploaded files
            foreach ($file_paths as $file_path) {
                if ($file_path && file_exists($file_path)) {
                    @unlink($file_path);
                }
            }
            
            // Count configs before deleting
            $stmt = $conn->query("SELECT COUNT(*) FROM configurations");
            $deleted_count = $stmt->fetchColumn();
            
            // Delete all from database
            $conn->exec("DELETE FROM configurations");
            $conn->exec("DELETE FROM download_stats");
            
            logActivity('configs_delete_all', "Deleted all $deleted_count configurations");
        } else {
            // Fallback to JSON
            $json_data = file_exists(JSON_FILE) ? json_decode(file_get_contents(JSON_FILE), true) : ['files' => []];
            $deleted_count = count($json_data['files'] ?? []);
            
            // Delete all uploaded files
            foreach ($json_data['files'] ?? [] as $config) {
                if (isset($config['file_path']) && file_exists($config['file_path'])) {
                    @unlink($config['file_path']);
                }
            }
            
            // Clear all configs
            $json_data['files'] = [];
            file_put_contents(JSON_FILE, json_encode($json_data, JSON_PRETTY_PRINT));
            
            logActivity('configs_delete_all', "Deleted all $deleted_count configurations (JSON)");
        }
        
        echo json_encode([
            'success' => true,
            'message' => "Successfully deleted all $deleted_count configuration(s)",
            'deleted_count' => $deleted_count
        ]);
        
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete all configurations: ' . $e->getMessage()
        ]);
    }
}
?>
