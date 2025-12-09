# Admin Backend System Documentation

## Overview
Complete backend system for Tunnel Forde LK admin dashboard with API endpoints, database integration, and security features.

## File Structure
```
admin/
├── config.php          # Configuration and helper functions
├── api.php             # Backend API handler (NEW)
├── setup.php           # Database setup utility (NEW)
├── dashboard.php       # Admin dashboard interface
├── login-new.php       # Admin login page
├── admin-script.js     # Frontend JavaScript (Enhanced)
└── admin-style.css     # Admin styles
```

## New Backend Features

### 1. API Handler (`api.php`)
Centralized API endpoint for all AJAX requests.

**Available Actions:**
- `add_config` - Add new V2Ray configuration
- `edit_config` - Edit existing configuration
- `delete_config` - Delete configuration
- `get_config` - Retrieve single configuration
- `get_stats` - Get dashboard statistics
- `update_settings` - Update system settings
- `export_configs` - Export all configs to JSON
- `import_configs` - Import configs from JSON

**Example Usage:**
```javascript
const formData = new FormData();
formData.append('action', 'add_config');
formData.append('title', 'Dialog Config');
formData.append('config', 'vless://...');
formData.append('isp', 'dialog');
formData.append('csrf_token', csrfToken);

fetch('api.php', {
    method: 'POST',
    body: formData
}).then(res => res.json());
```

### 2. Database Integration
Optional MySQL database support with fallback to JSON files.

**Features:**
- Activity logging
- Download statistics
- ISP categorization
- User sessions tracking
- Rate limiting

**Setup Database:**
1. Open `http://localhost/tunnel_forde/admin/setup.php`
2. Click "Migrate to Database"
3. Existing JSON data will be imported automatically

### 3. Enhanced Security

**CSRF Protection:**
- Token validation on all POST requests
- Automatic token generation

**Session Management:**
- Automatic timeout (configurable)
- Last activity tracking
- Secure session cookies

**Rate Limiting:**
- Login attempt tracking
- IP-based blocking
- Configurable timeout

### 4. Configuration Management

**New Config Properties:**
```php
[
    'title' => 'Config Title',
    'config' => 'vless://...',
    'isp' => 'dialog',           // NEW: ISP categorization
    'created_at' => '2025-12-08', // NEW: Timestamp
    'downloads' => 0              // NEW: Download counter
]
```

**ISP Options:**
- `dialog`
- `mobitel`
- `hutch`
- `airtel`
- `slt`
- `other`

### 5. Statistics & Analytics

**Available Metrics:**
- Total configurations
- Total downloads
- ISP breakdown
- Recent activities
- Active users (if database enabled)

**Load Statistics:**
```javascript
loadStatistics(); // Automatically called on dashboard load
```

### 6. Export/Import System

**Export Configs:**
```javascript
exportConfigs(); // Downloads JSON file
```

**Import Configs:**
```javascript
importConfigs(); // Opens file picker
```

**Export Format:**
```json
{
    "exported_at": "2025-12-08 10:30:00",
    "total_configs": 5,
    "configs": [...]
}
```

## Configuration

### Database Settings (`config.php`)
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tunnel_forde_lk');
```

### Security Settings
```php
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', password_hash('YourPassword', PASSWORD_ARGON2ID));
define('SESSION_LIFETIME', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes
```

### Site Settings
```php
define('SITE_NAME', 'Tunnel Forde LK');
define('SITE_URL', 'https://tunnelfordelk.shop');
define('ADMIN_EMAIL', 'fordelktunnel@gmail.com');
```

## API Response Format

**Success Response:**
```json
{
    "success": true,
    "message": "Operation completed successfully",
    "data": {...}
}
```

**Error Response:**
```json
{
    "success": false,
    "message": "Error description"
}
```

**HTTP Status Codes:**
- `200` - Success
- `400` - Bad Request (validation error)
- `401` - Unauthorized (not logged in)
- `403` - Forbidden (CSRF error)
- `405` - Method Not Allowed
- `500` - Server Error

## Helper Functions

### Configuration Helpers
```php
// Load JSON data
$json_data = loadJsonData();

// Save JSON data
saveJsonData($data);

// Validate V2Ray config
validateV2RayConfig($config);
```

### Database Helpers (if enabled)
```php
$db = new ConfigDB();

// Get all configs
$configs = $db->getAllConfigs();

// Add config
$db->addConfig($title, $config, $isp);

// Update config
$db->updateConfig($id, $title, $config, $isp);

// Delete config
$db->deleteConfig($id);

// Get statistics
$stats = $db->getStats();
```

### Security Helpers
```php
// Generate CSRF token
$token = generateCSRFToken();

// Validate CSRF token
validateCSRFToken($token);

// Sanitize input
$clean = sanitize($input);

// Check login
isLoggedIn();

// Check session timeout
checkSessionTimeout();
```

### Activity Logging
```php
// File-based logging
logActivity('action', 'details');

// Database logging (if enabled)
logUserActivity($user_id, 'action', 'details');
```

## Frontend JavaScript API

### Core Functions
```javascript
// Config Management
openAddModal()          // Open add config modal
editConfig(index)       // Edit config at index
deleteConfig(index)     // Delete config at index
copyConfig(config)      // Copy config to clipboard

// Section Navigation
showSection(sectionId)  // Show dashboard section

// Notifications
showNotification(message, type) // Show toast notification

// Import/Export
exportConfigs()         // Export all configs
importConfigs()         // Import configs from file

// Statistics
loadStatistics()        // Load dashboard stats
```

### Event Handlers
- Form submission handling
- Modal controls
- Sidebar navigation
- Keyboard shortcuts (Ctrl+N for new config, Esc to close modal)

## Security Best Practices

1. **Change Default Password**
   - Update `ADMIN_PASSWORD_HASH` in `config.php`
   - Use strong passwords (12+ characters)

2. **Enable HTTPS**
   - Set `session.cookie_secure = 1` in config
   - Update `SITE_URL` to https://

3. **Database Security**
   - Use strong database passwords
   - Limit database user privileges
   - Regular backups

4. **File Permissions**
   - `config.php`: 600 or 640
   - `logs/`: 755
   - `uploads/`: 755

5. **Delete Setup File**
   - Remove `setup.php` after database setup
   - Remove this from production

## Troubleshooting

### Database Connection Fails
- Check MySQL service is running
- Verify database credentials in `config.php`
- Create database: `CREATE DATABASE tunnel_forde_lk`

### CSRF Token Invalid
- Clear browser cookies
- Check session configuration
- Verify `session_start()` is called

### Configs Not Saving
- Check file permissions on `free.json`
- Verify JSON file path in config
- Check error logs in `logs/activity.log`

### Login Issues
- Clear rate limit: Delete `logs/activity.log`
- Reset password in `config.php`
- Check session configuration

## Maintenance

### Backup
```bash
# Backup JSON file
cp free.json free.json.backup

# Backup database
mysqldump tunnel_forde_lk > backup.sql

# Backup logs
tar -czf logs-backup.tar.gz logs/
```

### Update Configs
```php
// In api.php or dashboard.php
$json_data = loadJsonData();
// Modify $json_data
saveJsonData($json_data);
```

### Clear Old Logs
```bash
# Keep last 1000 lines
tail -n 1000 logs/activity.log > logs/activity.log.tmp
mv logs/activity.log.tmp logs/activity.log
```

## API Endpoints Summary

| Endpoint | Method | Action | Description |
|----------|--------|--------|-------------|
| api.php | POST | add_config | Add new config |
| api.php | POST | edit_config | Edit config |
| api.php | POST | delete_config | Delete config |
| api.php | POST | get_config | Get single config |
| api.php | POST | get_stats | Get statistics |
| api.php | POST | export_configs | Export all configs |
| api.php | POST | import_configs | Import configs |
| api.php | POST | update_settings | Update settings |

## Future Enhancements

- [ ] Multi-user support
- [ ] Role-based access control
- [ ] Email notifications
- [ ] Automated backups
- [ ] Config validation API
- [ ] Real-time analytics
- [ ] API rate limiting
- [ ] Webhook integrations

## Support

For issues or questions:
- Check logs in `logs/activity.log`
- Review PHP error logs
- Check browser console for JavaScript errors

## License

Part of Tunnel Forde LK project.
