<?php
/**
 * Get Configs API - Returns configs from database or JSON fallback
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'admin/config.php';

try {
    // Try to get configs from database first
    if (isDatabaseAvailable()) {
        $db = new ConfigDB();
        $configs = $db->getAllConfigs();
        
        // Format for output
        $output = [
            'success' => true,
            'source' => 'database',
            'files' => array_map(function($config) {
                return [
                    'id' => $config['id'],
                    'title' => $config['title'],
                    'config' => $config['config'],
                    'isp' => $config['isp'],
                    'downloads' => $config['downloads'] ?? 0,
                    'copies' => $config['copies'] ?? 0,
                    'created_at' => $config['created_at'],
                    'updated_at' => $config['updated_at'],
                    'file_path' => $config['file_path'] ?? null,
                    'file_name' => $config['file_name'] ?? null,
                    'file_type' => $config['file_type'] ?? null,
                    'file_size' => $config['file_size'] ?? null
                ];
            }, $configs)
        ];
        
        echo json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    } else {
        // Fallback to JSON file
        if (file_exists(JSON_FILE)) {
            $data = json_decode(file_get_contents(JSON_FILE), true);
            $data['success'] = true;
            $data['source'] = 'json';
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            echo json_encode([
                'success' => false,
                'source' => 'none',
                'files' => [],
                'message' => 'No configs available'
            ]);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error loading configs: ' . $e->getMessage(),
        'files' => []
    ]);
}
?>
