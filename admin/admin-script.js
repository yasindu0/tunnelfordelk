// Admin Dashboard JavaScript
let currentConfigs = [];
let currentEditId = null;

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
    loadConfigs();
    attachEventListeners();
});

// Initialize dashboard components
function initializeDashboard() {
    // Load configs from embedded PHP data
    if (typeof configs !== 'undefined') {
        currentConfigs = configs;
    }
    
    // Set first nav item as active
    const firstNavItem = document.querySelector('.nav-item');
    if (firstNavItem) {
        firstNavItem.classList.add('active');
    }
}

// Load and render configs
function loadConfigs() {
    renderConfigsTable(currentConfigs);
}

// Render configs table
function renderConfigsTable(configsToRender) {
    const tbody = document.querySelector('#configsTable tbody');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    
    if (configsToRender.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 2rem; color: var(--text-muted);">No configurations found</td></tr>';
        return;
    }
    
    configsToRender.forEach((config, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${escapeHtml(config.title)}</td>
            <td>
                <div class="config-preview">${escapeHtml(config.config.substring(0, 50))}...</div>
            </td>
            <td>
                <button class="btn-icon" onclick="copyConfig('${escapeHtml(config.config)}')" title="Copy Config">
                    <i class="fas fa-copy"></i>
                </button>
                <button class="btn-icon" onclick="editConfig(${index})" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn-icon danger" onclick="deleteConfig(${index})" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Attach event listeners
function attachEventListeners() {
    // Sidebar toggle
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }
    
    // Mobile toggle
    const mobileToggle = document.querySelector('.mobile-toggle');
    if (mobileToggle) {
        mobileToggle.addEventListener('click', toggleMobileSidebar);
    }
    
    // Navigation items
    const navItems = document.querySelectorAll('.nav-item');
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('data-section');
            if (target) {
                showSection(target);
                setActiveNavItem(this);
            }
        });
    });
    
    // Close modal on backdrop click
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('configModal');
        if (e.target === modal) {
            closeModal();
        }
    });
    
    // Form submission
    const configForm = document.getElementById('configForm');
    if (configForm) {
        configForm.addEventListener('submit', handleFormSubmit);
    }
    
    // Modal close button
    const modalClose = document.querySelector('.modal-close');
    if (modalClose) {
        modalClose.addEventListener('click', closeModal);
    }
    
    // Add config button
    const addConfigBtn = document.querySelector('[onclick="openAddModal()"]');
    if (addConfigBtn) {
        addConfigBtn.addEventListener('click', openAddModal);
    }
    
    // Search configs
    const searchConfigs = document.getElementById('searchConfigs');
    if (searchConfigs) {
        searchConfigs.addEventListener('input', filterConfigsTable);
    }
    
    // Filter by ISP
    const filterISP = document.getElementById('filterISP');
    if (filterISP) {
        filterISP.addEventListener('change', filterConfigsTable);
    }
}

// Toggle sidebar
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('collapsed');
}

// Toggle mobile sidebar
function toggleMobileSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('active');
}

// Show section
function showSection(sectionId) {
    // Hide all sections
    document.querySelectorAll('.content-section').forEach(section => {
        section.classList.remove('active');
    });
    
    // Show target section
    const targetSection = document.getElementById(sectionId);
    if (targetSection) {
        targetSection.classList.add('active');
        
        // Update page title
        const pageTitle = document.querySelector('.page-title');
        if (pageTitle) {
            const titles = {
                'dashboard-section': 'Dashboard',
                'configs-section': 'Manage Configurations',
                'stats-section': 'Statistics',
                'settings-section': 'Settings'
            };
            pageTitle.textContent = titles[sectionId] || 'Dashboard';
        }
    }
    
    // Close mobile sidebar
    if (window.innerWidth <= 1024) {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.remove('active');
    }
}

// Set active nav item
function setActiveNavItem(clickedItem) {
    document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
    });
    clickedItem.classList.add('active');
}

// Open add modal
function openAddModal() {
    currentEditId = null;
    document.getElementById('modalTitle').textContent = 'Add New Configuration';
    document.getElementById('configForm').reset();
    document.getElementById('configModal').classList.add('active');
    document.getElementById('configTitle').focus();
}

// Open edit modal
function editConfig(index) {
    currentEditId = index;
    const config = currentConfigs[index];
    
    document.getElementById('modalTitle').textContent = 'Edit Configuration';
    document.getElementById('configTitle').value = config.title;
    document.getElementById('configData').value = config.config;
    
    // Set ISP if selector exists
    const ispSelect = document.getElementById('configISP');
    if (ispSelect && config.isp) {
        ispSelect.value = config.isp;
    }
    
    document.getElementById('configModal').classList.add('active');
    document.getElementById('configTitle').focus();
}

// Filter configs table
function filterConfigsTable() {
    const searchValue = document.getElementById('searchConfigs')?.value.toLowerCase() || '';
    const ispFilter = document.getElementById('filterISP')?.value || 'all';
    const rows = document.querySelectorAll('#configsTableBody tr[data-index]');
    
    let visibleCount = 0;
    
    rows.forEach(row => {
        const titleElement = row.querySelector('td:nth-child(3)'); // Changed from 2 to 3 (checkbox added)
        const title = titleElement?.textContent.toLowerCase() || '';
        const isp = row.getAttribute('data-isp') || 'other';
        const configText = row.querySelector('.config-preview')?.textContent.toLowerCase() || '';
        
        const matchesSearch = !searchValue || 
                            title.includes(searchValue) || 
                            configText.includes(searchValue) ||
                            isp.includes(searchValue);
        
        const matchesISP = ispFilter === 'all' || isp === ispFilter;
        
        if (matchesSearch && matchesISP) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update total count display
    const totalDisplay = document.querySelector('.configs-table').parentElement.querySelector('[style*="margin-top"]');
    if (totalDisplay) {
        const totalSpan = totalDisplay.querySelector('strong');
        if (totalSpan) {
            totalSpan.textContent = visibleCount;
        }
        if (visibleCount !== rows.length) {
            const countText = totalDisplay.querySelector('span');
            if (countText) {
                countText.innerHTML = `Total: <strong style="color: var(--text-primary);">${visibleCount}</strong> configs <span style="color: var(--text-muted);">(filtered from ${rows.length})</span>`;
            }
        } else {
            const countText = totalDisplay.querySelector('span');
            if (countText) {
                countText.innerHTML = `Total: <strong style="color: var(--text-primary);">${visibleCount}</strong> configs`;
            }
        }
    }
}

// Close modal
function closeModal() {
    document.getElementById('configModal').classList.remove('active');
    currentEditId = null;
}

// Handle form submit
async function handleFormSubmit(e) {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const action = currentEditId !== null ? 'edit_config' : 'add_config';
    
    formData.append('action', action);
    formData.append('csrf_token', csrfToken);
    
    if (action === 'edit_config') {
        formData.append('index', currentEditId);
    }
    
    try {
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            
            // Update configs array
            if (action === 'add_config') {
                currentConfigs.push(result.config || {});
            } else if (result.config) {
                currentConfigs[currentEditId] = result.config;
            }
            
            // Reload table
            renderConfigsTable(currentConfigs);
            
            // Close modal
            closeModal();
            
            // Reload page after delay to sync with server
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Failed to save configuration', 'error');
    }
}

// Delete config
async function deleteConfig(index) {
    const config = currentConfigs[index];
    
    if (!confirm(`Are you sure you want to delete "${config.title}"?`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'delete_config');
    formData.append('index', index);
    formData.append('csrf_token', csrfToken);
    
    try {
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(result.message, 'success');
            
            // Remove from array
            currentConfigs.splice(index, 1);
            
            // Reload table
            renderConfigsTable(currentConfigs);
            
            // Reload page after delay to sync with server
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('Failed to delete configuration', 'error');
    }
}

// Copy config to clipboard
function copyConfig(configData) {
    // Create temporary textarea
    const textarea = document.createElement('textarea');
    textarea.value = configData;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    
    // Select and copy
    textarea.select();
    document.execCommand('copy');
    
    // Remove textarea
    document.body.removeChild(textarea);
    
    // Show notification
    showNotification('Configuration copied to clipboard!', 'success');
}

// Copy config by index
function copyConfigData(index) {
    if (index >= 0 && index < currentConfigs.length) {
        const config = currentConfigs[index];
        copyConfig(config.config);
    }
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existingNotification = document.getElementById('notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create notification
    const notification = document.createElement('div');
    notification.id = 'notification';
    notification.className = `notification ${type}`;
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-times-circle',
        info: 'fa-info-circle',
        warning: 'fa-exclamation-triangle'
    };
    
    const colors = {
        success: '#10b981',
        error: '#ef4444',
        info: '#3b82f6',
        warning: '#f59e0b'
    };
    
    notification.style.cssText = `
        background: rgba(19, 19, 26, 0.95);
        border: 1px solid ${colors[type]};
        border-left: 4px solid ${colors[type]};
        border-radius: 8px;
        padding: 1rem 1.5rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
    `;
    
    notification.innerHTML = `
        <i class="fas ${icons[type]}" style="font-size: 1.5rem; color: ${colors[type]};"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 4 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 4000);
}

// Escape HTML
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Escape to close modal
    if (e.key === 'Escape') {
        const modal = document.getElementById('configModal');
        if (modal && modal.classList.contains('active')) {
            closeModal();
        }
    }
    
    // Ctrl+N to add new config
    if (e.ctrlKey && e.key === 'n') {
        e.preventDefault();
        if (document.getElementById('configs').classList.contains('active')) {
            openAddModal();
        }
    }
});

// Window resize handler
window.addEventListener('resize', function() {
    if (window.innerWidth > 1024) {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.remove('active');
    }
});

// Load statistics
async function loadStatistics() {
    const formData = new FormData();
    formData.append('action', 'get_stats');
    formData.append('csrf_token', csrfToken);
    
    try {
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success && result.stats) {
            updateDashboardStats(result.stats);
        }
    } catch (error) {
        console.error('Error loading statistics:', error);
    }
}

// Update dashboard stats
function updateDashboardStats(stats) {
    // Update total configs
    const totalConfigsEl = document.querySelector('.stat-card:nth-child(1) h3');
    if (totalConfigsEl) totalConfigsEl.textContent = stats.total_configs;
    
    // Update downloads
    const downloadsEl = document.querySelector('.stat-card:nth-child(3) h3');
    if (downloadsEl) downloadsEl.textContent = stats.total_downloads.toLocaleString();
    
    // Update stats section if visible
    const statsTotal = document.getElementById('statsTotal');
    if (statsTotal) statsTotal.textContent = stats.total_configs;
    
    const statsDownloads = document.getElementById('statsDownloads');
    if (statsDownloads) statsDownloads.textContent = stats.total_downloads.toLocaleString();
    
    const statsActive = document.getElementById('statsActive');
    if (statsActive) statsActive.textContent = stats.active_configs || stats.total_configs;
    
    // Update ISP breakdown if available
    if (stats.isp_breakdown) {
        const ispBreakdownEl = document.getElementById('ispBreakdown');
        if (ispBreakdownEl && Array.isArray(stats.isp_breakdown)) {
            ispBreakdownEl.innerHTML = '';
            stats.isp_breakdown.forEach(item => {
                const div = document.createElement('div');
                div.style.cssText = 'display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: rgba(255,255,255,0.03); border-radius: 8px;';
                div.innerHTML = `
                    <span style="text-transform: uppercase; font-weight: 600;">${item.isp}</span>
                    <span style="color: var(--primary); font-weight: 700;">${item.count} configs</span>
                `;
                ispBreakdownEl.appendChild(div);
            });
        }
    }
    
    // Update recent activity
    if (stats.recent_activities) {
        const recentActivityEl = document.getElementById('recentActivity');
        if (recentActivityEl) {
            recentActivityEl.innerHTML = '';
            stats.recent_activities.slice(0, 10).forEach(activity => {
                const p = document.createElement('p');
                p.style.cssText = 'margin-bottom: 0.5rem; padding: 0.5rem; background: rgba(255,255,255,0.02); border-radius: 4px;';
                p.textContent = `[${activity.timestamp}] ${activity.action}: ${activity.details || 'N/A'}`;
                recentActivityEl.appendChild(p);
            });
        }
    }
}

// Export configs
async function exportConfigs() {
    const formData = new FormData();
    formData.append('action', 'export_configs');
    formData.append('csrf_token', csrfToken);
    
    try {
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Download as JSON file
            const dataStr = JSON.stringify(result.data, null, 2);
            const dataBlob = new Blob([dataStr], { type: 'application/json' });
            const url = URL.createObjectURL(dataBlob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `tunnel-forde-configs-${Date.now()}.json`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            
            showNotification('Configs exported successfully', 'success');
        } else {
            showNotification('Failed to export configs', 'error');
        }
    } catch (error) {
        console.error('Error exporting configs:', error);
        showNotification('Export failed', 'error');
    }
}

// Import configs
function importConfigs() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = '.json';
    
    input.onchange = async function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        try {
            const text = await file.text();
            const formData = new FormData();
            formData.append('action', 'import_configs');
            formData.append('import_data', text);
            formData.append('csrf_token', csrfToken);
            
            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification(result.message, 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showNotification(result.message, 'error');
            }
        } catch (error) {
            console.error('Error importing configs:', error);
            showNotification('Import failed', 'error');
        }
    };
    
    input.click();
}

// Load stats on dashboard view
document.addEventListener('DOMContentLoaded', function() {
    loadStatistics();
    loadMessages();
});

// Load contact messages
async function loadMessages() {
    try {
        const response = await fetch('api.php?action=get_messages');
        const result = await response.json();
        
        if (result.success) {
            displayMessages(result.messages);
        } else {
            document.getElementById('messagesContainer').innerHTML = 
                '<p style="text-align: center; color: var(--text-muted); padding: 2rem;">Failed to load messages</p>';
        }
    } catch (error) {
        console.error('Error loading messages:', error);
        document.getElementById('messagesContainer').innerHTML = 
            '<p style="text-align: center; color: var(--text-muted); padding: 2rem;">Error loading messages</p>';
    }
}

// Display messages
function displayMessages(messages) {
    const container = document.getElementById('messagesContainer');
    
    if (!messages || messages.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                <p>No messages yet.</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = messages.map(msg => `
        <div class="message-card" style="background: rgba(255,255,255,0.02); padding: 1.5rem; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); ${msg.status === 'unread' ? 'border-left: 3px solid var(--primary);' : ''}">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-user-circle" style="color: var(--primary);"></i>
                        ${escapeHtml(msg.name)}
                        ${msg.status === 'unread' ? '<span style="background: var(--primary); color: white; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.7rem; font-weight: 600;">NEW</span>' : ''}
                    </h3>
                    <div style="color: var(--text-muted); font-size: 0.9rem;">
                        <i class="fas fa-envelope"></i> ${escapeHtml(msg.email)}
                    </div>
                </div>
                <div style="text-align: right; color: var(--text-muted); font-size: 0.85rem;">
                    <i class="fas fa-clock"></i> ${formatDate(msg.created_at)}
                </div>
            </div>
            <div style="margin-bottom: 1rem;">
                <h4 style="margin: 0 0 0.75rem 0; color: var(--text-secondary); font-size: 1rem;">
                    <i class="fas fa-tag"></i> ${escapeHtml(msg.subject)}
                </h4>
                <p style="margin: 0; line-height: 1.6; color: var(--text-primary); background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 8px; white-space: pre-wrap;">
                    ${escapeHtml(msg.message)}
                </p>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.05);">
                <div style="color: var(--text-muted); font-size: 0.85rem;">
                    <i class="fas fa-globe"></i> ${msg.ip_address || 'Unknown IP'}
                </div>
                ${msg.status === 'unread' && msg.id ? `
                <button onclick="markMessageRead(${msg.id})" class="btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                    <i class="fas fa-check"></i> Mark as Read
                </button>
                ` : ''}
            </div>
        </div>
    `).join('');
}

// Clear all messages
async function clearMessages() {
    if (!confirm('Are you sure you want to delete all messages? This action cannot be undone.')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('action', 'clear_messages');
        formData.append('csrf_token', csrfToken);
        
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('All messages cleared successfully', 'success');
            loadMessages();
        } else {
            showNotification(result.message || 'Failed to clear messages', 'error');
        }
    } catch (error) {
        console.error('Error clearing messages:', error);
        showNotification('Failed to clear messages', 'error');
    }
}

// Mark message as read
async function markMessageRead(messageId) {
    try {
        const formData = new FormData();
        formData.append('action', 'mark_message_read');
        formData.append('message_id', messageId);
        formData.append('csrf_token', csrfToken);
        
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Message marked as read', 'success');
            loadMessages();
        } else {
            showNotification(result.message || 'Failed to update message', 'error');
        }
    } catch (error) {
        console.error('Error marking message:', error);
        showNotification('Failed to update message', 'error');
    }
}

// Format date helper
function formatDate(dateString) {
    if (!dateString) return 'Unknown date';
    const date = new Date(dateString);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Clear activity logs
async function clearActivity() {
    if (!confirm('Are you sure you want to clear all activity logs? This action cannot be undone.')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('action', 'clear_activity');
        formData.append('csrf_token', csrfToken);
        
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('Activity logs cleared successfully', 'success');
            document.getElementById('recentActivity').innerHTML = '<p style="color: var(--text-muted); text-align: center; padding: 2rem;">No activity logs available.</p>';
        } else {
            showNotification(result.message || 'Failed to clear activity logs', 'error');
        }
    } catch (error) {
        console.error('Error clearing activity:', error);
        showNotification('Failed to clear activity logs', 'error');
    }
}

// Toggle select all checkboxes
function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const checkboxes = document.querySelectorAll('.config-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
    
    updateSelectionUI();
}

// Update selection UI (show/hide delete button, update count)
function updateSelectionUI() {
    const checkboxes = document.querySelectorAll('.config-checkbox:checked');
    const deleteSelectedBtn = document.getElementById('deleteSelectedBtn');
    const selectedCount = document.getElementById('selectedCount');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const selectAllBtn = document.getElementById('selectAllBtn');
    
    const count = checkboxes.length;
    
    if (count > 0) {
        deleteSelectedBtn.style.display = 'block';
        selectedCount.textContent = count;
        selectAllBtn.innerHTML = '<i class="fas fa-times-circle"></i> Deselect All';
    } else {
        deleteSelectedBtn.style.display = 'none';
        selectAllBtn.innerHTML = '<i class="fas fa-check-square"></i> Select All';
    }
    
    // Update select all checkbox state
    const allCheckboxes = document.querySelectorAll('.config-checkbox');
    selectAllCheckbox.checked = allCheckboxes.length > 0 && count === allCheckboxes.length;
}

// Delete selected configs
async function deleteSelectedConfigs() {
    const checkboxes = document.querySelectorAll('.config-checkbox:checked');
    
    if (checkboxes.length === 0) {
        showNotification('Please select at least one config to delete', 'warning');
        return;
    }
    
    if (!confirm(`Are you sure you want to delete ${checkboxes.length} selected configuration(s)?\n\nThis action cannot be undone.`)) {
        return;
    }
    
    const configIds = Array.from(checkboxes).map(cb => cb.value);
    
    try {
        // Check if csrfToken is defined
        if (typeof csrfToken === 'undefined') {
            showNotification('Security token missing. Please refresh the page.', 'error');
            return;
        }
        
        const formData = new FormData();
        formData.append('action', 'delete_multiple_configs');
        formData.append('config_ids', JSON.stringify(configIds));
        formData.append('csrf_token', csrfToken);
        
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            showNotification(`Successfully deleted ${checkboxes.length} configuration(s)`, 'success');
            
            // Reload page after delay
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to delete configurations', 'error');
        }
    } catch (error) {
        console.error('Error deleting configs:', error);
        showNotification('Failed to delete configurations: ' + error.message, 'error');
    }
}

// Delete all configs
async function deleteAllConfigs() {
    console.log('deleteAllConfigs function called');
    const configCount = document.querySelectorAll('.config-checkbox').length;
    console.log('Config count:', configCount);
    
    if (configCount === 0) {
        showNotification('No configurations to delete', 'warning');
        return;
    }
    
    if (!confirm(`⚠️ WARNING: Are you sure you want to delete ALL ${configCount} configurations?\n\nThis action cannot be undone!`)) {
        return;
    }
    
    try {
        // Check if csrfToken is defined
        if (typeof csrfToken === 'undefined') {
            showNotification('Security token missing. Please refresh the page.', 'error');
            return;
        }
        
        const formData = new FormData();
        formData.append('action', 'delete_all_configs');
        formData.append('csrf_token', csrfToken);
        
        const response = await fetch('api.php', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            showNotification('All configurations deleted successfully', 'success');
            
            // Reload page after delay
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showNotification(result.message || 'Failed to delete all configurations', 'error');
        }
    } catch (error) {
        console.error('Error deleting all configs:', error);
        showNotification('Failed to delete all configurations: ' + error.message, 'error');
    }
}
