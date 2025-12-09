<?php
require_once 'config.php';

// Check if user is logged in
if (!isLoggedIn() || !checkSessionTimeout()) {
    redirect('login-new.php');
}

// Handle logout
if (isset($_GET['logout'])) {
    logActivity('admin_logout', 'User: ' . $_SESSION['admin_username']);
    session_destroy();
    redirect('login-new.php');
}

// Load configs from database or JSON fallback
$configs = [];
try {
    if (isDatabaseAvailable()) {
        $db = new ConfigDB();
        $configs = $db->getAllConfigs();
    } else {
        // Fallback to JSON file
        $json_data = file_exists(JSON_FILE) ? json_decode(file_get_contents(JSON_FILE), true) : ['files' => []];
        $configs = $json_data['files'] ?? [];
    }
} catch (Exception $e) {
    logActivity('config_load_error', $e->getMessage());
    $configs = [];
}

// Calculate statistics
$total_downloads = 0;
$total_copies = 0;
foreach ($configs as $config) {
    $total_downloads += ($config['downloads'] ?? 0);
    $total_copies += ($config['copies'] ?? 0);
}

// AJAX requests are now handled by api.php
// This section is kept for backward compatibility but redirects to api.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    // All API calls are now handled in api.php
    require_once 'api.php';
    exit;
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="shortcut icon" href="../assets/image/Tunnel.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-shield-halved"></i>
                <span>TFL Admin</span>
            </div>
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active" data-section="dashboard-section">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="nav-item" data-section="configs-section">
                <i class="fas fa-server"></i>
                <span>Manage Configs</span>
            </a>
            <a href="#" class="nav-item" data-section="stats-section">
                <i class="fas fa-chart-line"></i>
                <span>Statistics</span>
            </a>
            <a href="#" class="nav-item" data-section="messages-section">
                <i class="fas fa-envelope"></i>
                <span>Messages</span>
            </a>
            <a href="#" class="nav-item" data-section="settings-section">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <div class="admin-info">
                <div class="admin-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?>
                </div>
                <div class="admin-details">
                    <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
                    <small>Administrator</small>
                </div>
            </div>
            <a href="?logout=1" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="page-title">Dashboard</h1>
            <div class="header-actions">
                <button class="btn-notification">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </button>
                <a href="../index.php" class="btn-primary" target="_blank">
                    <i class="fas fa-external-link-alt"></i> View Site
                </a>
            </div>
        </header>
        
        <!-- Dashboard Section -->
        <section class="content-section active" id="dashboard-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-server"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($configs); ?></h3>
                        <p>Total Configs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-copy"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_copies); ?></h3>
                        <p>Total Copies</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-download"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_downloads); ?></h3>
                        <p>Total Downloads</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($total_copies + $total_downloads); ?></h3>
                        <p>Total Engagement</p>
                    </div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <button class="action-btn" onclick="showSection('configs-section')">
                        <i class="fas fa-plus"></i>
                        <span>Add New Config</span>
                    </button>
                    <button class="action-btn" onclick="window.open('../free-new.html', '_blank')">
                        <i class="fas fa-eye"></i>
                        <span>View Free Configs</span>
                    </button>
                    <button class="action-btn" onclick="showSection('stats-section')">
                        <i class="fas fa-chart-bar"></i>
                        <span>View Statistics</span>
                    </button>
                    <button class="action-btn" onclick="exportConfigs()">
                        <i class="fas fa-download"></i>
                        <span>Export Configs</span>
                    </button>
                </div>
            </div>
            
            <div class="recent-configs" style="margin-top: 2rem;">
                <h2>Recent Configurations</h2>
                <div class="configs-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>ISP</th>
                                <th>Stats</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recent_configs = array_slice($configs, 0, 5);
                            foreach ($recent_configs as $index => $config): 
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($config['title']); ?></td>
                                <td>
                                    <span class="badge isp-<?php echo htmlspecialchars($config['isp'] ?? 'other'); ?>"><?php echo strtoupper($config['isp'] ?? 'other'); ?></span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 1rem; justify-content: center;">
                                        <span style="color: var(--success);">
                                            <i class="fas fa-download"></i> <?php echo $config['downloads'] ?? 0; ?>
                                        </span>
                                        <span style="color: var(--primary);">
                                            <i class="fas fa-copy"></i> <?php echo $config['copies'] ?? 0; ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn-icon" onclick="editConfig(<?php echo $index; ?>)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        
        <!-- Configs Section -->
        <section class="content-section" id="configs-section">
            <div class="section-header">
                <h2>Manage Configurations</h2>
                <button class="btn-primary" onclick="openAddModal()">
                    <i class="fas fa-plus"></i> Add New Config
                </button>
            </div>
            
            <div style="margin-bottom: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                <button type="button" class="btn-secondary" onclick="toggleSelectAll()" id="selectAllBtn">
                    <i class="fas fa-check-square"></i> Select All
                </button>
                <button type="button" class="btn-danger" onclick="deleteSelectedConfigs()" id="deleteSelectedBtn" style="display: none;">
                    <i class="fas fa-trash"></i> Delete Selected (<span id="selectedCount">0</span>)
                </button>
                <button type="button" class="btn-danger" onclick="deleteAllConfigs()" id="deleteAllBtn" style="background: linear-gradient(135deg, #dc2626, #991b1b);">
                    <i class="fas fa-trash-alt"></i> Delete All
                </button>
            </div>
            
            <div style="margin-bottom: 1.5rem; display: flex; gap: 1rem; align-items: center;">
                <input type="text" id="searchConfigs" placeholder="Search configs..." style="flex: 1; padding: 0.75rem 1rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: var(--text-primary);">
                <select id="filterISP" style="padding: 0.75rem 1rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: var(--text-primary);">
                    <option value="all">All ISPs</option>
                    <option value="dialog">Dialog</option>
                    <option value="mobitel">Mobitel</option>
                    <option value="hutch">Hutch</option>
                    <option value="airtel">Airtel</option>
                    <option value="slt">SLT</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            <div class="configs-table">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()" style="cursor: pointer;">
                            </th>
                            <th style="width: 50px;">#</th>
                            <th style="width: 22%;">Title</th>
                            <th style="width: 12%;">ISP</th>
                            <th style="width: 22%;">Config Preview</th>
                            <th style="width: 12%;">Stats</th>
                            <th style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="configsTableBody">
                        <?php if (empty($configs)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                                <p>No configurations found. Click "Add New Config" to get started.</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($configs as $index => $config): ?>
                            <tr data-index="<?php echo $index; ?>" data-isp="<?php echo htmlspecialchars($config['isp'] ?? 'other'); ?>" data-config-id="<?php echo $config['id'] ?? $index; ?>">
                                <td>
                                    <input type="checkbox" class="config-checkbox" value="<?php echo $config['id'] ?? $index; ?>" onchange="updateSelectionUI()" style="cursor: pointer;">
                                </td>
                                <td style="font-weight: 600; color: var(--text-muted);"><?php echo $index + 1; ?></td>
                                <td>
                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($config['title']); ?></div>
                                    <?php if (isset($config['created_at'])): ?>
                                    <small style="color: var(--text-muted); font-size: 0.8rem;">
                                        <i class="fas fa-clock"></i> <?php echo date('M d, Y', strtotime($config['created_at'])); ?>
                                    </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge isp-<?php echo htmlspecialchars($config['isp'] ?? 'other'); ?>">
                                        <?php echo strtoupper($config['isp'] ?? 'other'); ?>
                                    </span>
                                </td>
                                <td>
                                    <code class="config-preview" style="background: rgba(255,255,255,0.05); padding: 0.5rem; border-radius: 4px; font-size: 0.85rem; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?php echo htmlspecialchars(substr($config['config'], 0, 40)) . '...'; ?>
                                    </code>
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                        <span style="font-weight: 600; color: var(--success); font-size: 0.9rem;">
                                            <i class="fas fa-download"></i> <?php echo $config['downloads'] ?? 0; ?>
                                        </span>
                                        <span style="font-weight: 600; color: var(--primary); font-size: 0.9rem;">
                                            <i class="fas fa-copy"></i> <?php echo $config['copies'] ?? 0; ?>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                        <button class="btn-icon" onclick="editConfig(<?php echo $index; ?>)" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-icon" onclick="copyConfigData(<?php echo $index; ?>)" title="Copy Config">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                        <button class="btn-icon danger" onclick="deleteConfig(<?php echo $index; ?>)" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(255,255,255,0.02); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                <span style="color: var(--text-secondary);">
                    Total: <strong style="color: var(--text-primary);"><?php echo count($configs); ?></strong> configs
                </span>
                <div style="display: flex; gap: 1rem;">
                    <button class="btn-primary" onclick="exportConfigs()" style="background: var(--success);">
                        <i class="fas fa-download"></i> Export All
                    </button>
                    <button class="btn-primary" onclick="importConfigs()" style="background: var(--info);">
                        <i class="fas fa-upload"></i> Import
                    </button>
                </div>
            </div>
        </section>
        
        <!-- Stats Section -->
        <section class="content-section" id="stats-section">
            <div class="section-header">
                <h2>Statistics & Analytics</h2>
                <button class="btn-primary" onclick="loadStatistics()">
                    <i class="fas fa-sync"></i> Refresh
                </button>
            </div>
            
            <div class="stats-grid" style="margin-bottom: 2rem;">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-server"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="statsTotal"><?php echo count($configs); ?></h3>
                        <p>Total Configs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-download"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="statsDownloads">0</h3>
                        <p>Total Downloads</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="statsActive"><?php echo count($configs); ?></h3>
                        <p>Active Configs</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo date('H:i'); ?></h3>
                        <p>Last Updated</p>
                    </div>
                </div>
            </div>
            
            <div class="stats-content">
                <div style="background: rgba(255,255,255,0.02); padding: 2rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                    <h3 style="margin-bottom: 1.5rem;">ISP Distribution</h3>
                    <div id="ispBreakdown" style="display: grid; gap: 1rem;">
                        <?php
                        $isp_counts = [];
                        foreach ($configs as $config) {
                            $isp = $config['isp'] ?? 'other';
                            $isp_counts[$isp] = ($isp_counts[$isp] ?? 0) + 1;
                        }
                        foreach ($isp_counts as $isp => $count):
                        ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: rgba(255,255,255,0.03); border-radius: 8px;">
                            <span style="text-transform: uppercase; font-weight: 600;"><?php echo htmlspecialchars($isp); ?></span>
                            <span style="color: var(--primary); font-weight: 700;"><?php echo $count; ?> configs</span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div style="background: rgba(255,255,255,0.02); padding: 2rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); margin-top: 2rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h3 style="margin: 0;">Recent Activity</h3>
                        <button onclick="clearActivity()" class="btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                            <i class="fas fa-trash-alt"></i> Clear Activity
                        </button>
                    </div>
                    <div id="recentActivity" style="font-family: monospace; font-size: 0.9rem; color: var(--text-muted); max-height: 300px; overflow-y: auto;">
                        <p>Loading activity logs...</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Messages Section -->
        <section class="content-section" id="messages-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Contact Messages</h2>
                <button onclick="clearMessages()" class="btn-secondary" style="padding: 0.75rem 1.5rem;">
                    <i class="fas fa-trash-alt"></i> Clear All Messages
                </button>
            </div>
            
            <div id="messagesContainer" style="display: grid; gap: 1.5rem;">
                <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                    <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                    <p>Loading messages...</p>
                </div>
            </div>
        </section>
        
        <!-- Settings Section -->
        <section class="content-section" id="settings-section">
            <h2>System Settings</h2>
            <div class="settings-content">
                <div class="setting-group" style="background: rgba(255,255,255,0.02); padding: 2rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); margin-bottom: 1.5rem;">
                    <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-info-circle"></i> Site Information
                    </h3>
                    <div style="display: grid; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <span style="color: var(--text-secondary);">Site Name:</span>
                            <span style="font-weight: 600;"><?php echo SITE_NAME; ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <span style="color: var(--text-secondary);">Site URL:</span>
                            <a href="<?php echo SITE_URL; ?>" target="_blank" style="color: var(--primary);"><?php echo SITE_URL; ?></a>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <span style="color: var(--text-secondary);">Admin Email:</span>
                            <span style="font-weight: 600;"><?php echo ADMIN_EMAIL; ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0;">
                            <span style="color: var(--text-secondary);">JSON File:</span>
                            <span style="font-weight: 600; font-family: monospace; font-size: 0.9rem;">free.json</span>
                        </div>
                    </div>
                </div>
                
                <div class="setting-group" style="background: rgba(255,255,255,0.02); padding: 2rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); margin-bottom: 1.5rem;">
                    <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-shield-alt"></i> Security Settings
                    </h3>
                    <div style="display: grid; gap: 1rem;">
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <span style="color: var(--text-secondary);">Session Lifetime:</span>
                            <span style="font-weight: 600;"><?php echo SESSION_LIFETIME / 60; ?> minutes</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <span style="color: var(--text-secondary);">Max Login Attempts:</span>
                            <span style="font-weight: 600;"><?php echo MAX_LOGIN_ATTEMPTS; ?> attempts</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <span style="color: var(--text-secondary);">Login Timeout:</span>
                            <span style="font-weight: 600;"><?php echo LOGIN_TIMEOUT / 60; ?> minutes</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0;">
                            <span style="color: var(--text-secondary);">CSRF Protection:</span>
                            <span style="color: #10b981; font-weight: 600;"><i class="fas fa-check-circle"></i> Enabled</span>
                        </div>
                    </div>
                </div>
                
                <div class="setting-group" style="background: rgba(255,255,255,0.02); padding: 2rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); margin-bottom: 1.5rem;">
                    <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-database"></i> Data Management
                    </h3>
                    <div style="display: grid; gap: 1rem;">
                        <button class="btn-primary" onclick="exportConfigs()" style="width: 100%;">
                            <i class="fas fa-download"></i> Export All Configs
                        </button>
                        <button class="btn-primary" onclick="importConfigs()" style="width: 100%; background: #10b981;">
                            <i class="fas fa-upload"></i> Import Configs
                        </button>
                        <button class="btn-primary" onclick="window.open('../free.json', '_blank')" style="width: 100%; background: #6366f1;">
                            <i class="fas fa-file-code"></i> View JSON File
                        </button>
                    </div>
                </div>
                
                <div class="setting-group" style="background: rgba(255,255,255,0.02); padding: 2rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
                    <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-tools"></i> Quick Actions
                    </h3>
                    <div style="display: grid; gap: 1rem;">
                        <button class="btn-primary" onclick="window.open('change-password.php', '_blank')" style="width: 100%; background: #f59e0b;">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                        <button class="btn-primary" onclick="if(confirm('Clear all activity logs?')) alert('Feature coming soon')" style="width: 100%; background: #ef4444;">
                            <i class="fas fa-trash"></i> Clear Logs
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <!-- Add/Edit Modal -->
    <div class="modal" id="configModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add New Config</h3>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="configForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="index" id="configIndex" value="">
                
                <div class="form-group">
                    <label for="configTitle">Title</label>
                    <input type="text" id="configTitle" name="title" class="form-control" required placeholder="e.g., Dialog Zoom 🗓️ E.P. 2025/12/15">
                </div>
                
                <div class="form-group">
                    <label for="configISP">ISP (Optional)</label>
                    <select id="configISP" name="isp" class="form-control">
                        <option value="other">Other/General</option>
                        <option value="dialog">Dialog</option>
                        <option value="mobitel">Mobitel</option>
                        <option value="hutch">Hutch</option>
                        <option value="airtel">Airtel</option>
                        <option value="slt">SLT</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="configData">V2Ray Config</label>
                    <textarea id="configData" name="config" class="form-control" rows="6" required placeholder="vless://..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="configFile">Upload File (Optional)</label>
                    <input type="file" id="configFile" name="config_file" class="form-control" accept=".txt,.conf,.json,.ovpn">
                    <small style="color: var(--text-muted); font-size: 0.85rem; display: block; margin-top: 0.5rem;">
                        <i class="fas fa-info-circle"></i> Upload config file, QR code, or any related file
                    </small>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Save Config
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Notification Container -->
    <div id="notification"></div>
    
    <script src="admin-script.js"></script>
    <script>
        const configs = <?php echo json_encode($configs); ?>;
        const csrfToken = '<?php echo $csrf_token; ?>';
    </script>
</body>
</html>
