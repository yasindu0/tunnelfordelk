# Tunnel Forde LK - Setup Guide

## 📋 Overview
Your new modern website has been successfully created with enhanced security, accessibility, and a beautiful design. This guide will help you get everything up and running.

## 🎨 What's New

### Frontend (Public Website)
- **index-new.html** - Modern landing page with:
  - Animated hero section with floating badges
  - Feature cards with hover effects
  - ISP support section
  - Pricing tables
  - Testimonials
  - Contact form
  - Glassmorphism design

- **free-new.html** - Modernized free configs page with:
  - Real-time search functionality
  - ISP filtering (Dialog, Mobitel, Hutch, Airtel, SLT)
  - Copy-to-clipboard feature
  - Beautiful config cards
  - Stats banner

- **assets/css/new-style.css** - Complete modern styling:
  - CSS custom properties for easy theming
  - Responsive design (mobile-first)
  - Smooth animations and transitions
  - Glassmorphism effects

- **assets/js/new-main.js** - Interactive features:
  - Preloader animation
  - Smooth scrolling
  - Form validation
  - Notification system
  - Counter animations
  - Parallax effects

### Backend (Admin Panel)
- **admin/config.php** - Security configuration:
  - CSRF token protection
  - Rate limiting (5 attempts per 15 minutes)
  - Password hashing (Argon2ID)
  - Session management
  - Activity logging

- **admin/login-new.php** - Secure login page:
  - Modern glassmorphism design
  - Rate limiting display
  - Password visibility toggle
  - CSRF protection

- **admin/dashboard.php** - Admin control panel:
  - Sidebar navigation
  - Statistics dashboard
  - Config management (CRUD operations)
  - Modal forms
  - AJAX-ready endpoints

- **admin/admin-style.css** - Dashboard styling:
  - Responsive sidebar
  - Stats cards grid
  - Modern table design
  - Modal overlays

- **admin/admin-script.js** - Dashboard functionality:
  - AJAX operations
  - Modal management
  - Form validation
  - Copy-to-clipboard
  - Keyboard shortcuts

## 🚀 Installation Steps

### Step 1: Update Admin Password
1. Open `admin/config.php`
2. Generate a new password hash:
   ```php
   <?php
   echo password_hash('your_new_password', PASSWORD_ARGON2ID);
   ?>
   ```
3. Replace the `ADMIN_PASSWORD_HASH` constant with your new hash

### Step 2: Create Logs Directory
The admin system logs all activity for security purposes.

**Windows PowerShell:**
```powershell
New-Item -Path "admin/logs" -ItemType Directory
```

**Or manually create:** `admin/logs/` folder

### Step 3: Set Permissions (If using Apache/Nginx)
Ensure the web server can write to the logs directory:
```
admin/logs/ - writable (755)
free.json - writable (644)
```

### Step 4: Update Site URLs
Edit `admin/config.php` and update these constants:
```php
define('SITE_URL', 'https://your-domain.com');
define('ADMIN_EMAIL', 'your-email@example.com');
```

### Step 5: Test the Website
1. Open `index-new.html` in your browser
2. Navigate through all sections
3. Test the contact form
4. Visit `free-new.html` and test search/filter
5. Access `admin/login-new.php`
6. Login with your credentials
7. Test config management (add/edit/delete)

## 🔐 Default Admin Credentials

**IMPORTANT:** Change these immediately!

- **Username:** admin
- **Password:** admin123 (currently hashed in config.php)

### To Change Admin Password:
1. Create a temporary PHP file:
   ```php
   <?php
   echo password_hash('YourNewSecurePassword', PASSWORD_ARGON2ID);
   ?>
   ```
2. Run it and copy the hash
3. Update `ADMIN_PASSWORD_HASH` in `admin/config.php`
4. Delete the temporary file

## 📁 File Structure

```
Tunnel Forde LK/
├── index-new.html              # New modern homepage
├── free-new.html               # New free configs page
├── free.json                   # Config database
├── admin/
│   ├── config.php              # Security configuration
│   ├── login-new.php           # Secure login page
│   ├── dashboard.php           # Admin dashboard
│   ├── admin-style.css         # Dashboard styles
│   ├── admin-script.js         # Dashboard scripts
│   └── logs/
│       └── activity.log        # Activity log (auto-created)
├── assets/
│   ├── css/
│   │   └── new-style.css       # Modern CSS
│   ├── js/
│   │   └── new-main.js         # Interactive JavaScript
│   └── image/
└── [old files]                 # Keep as backup
```

## 🎯 Features

### Public Website
- ✅ Modern responsive design
- ✅ Smooth animations and transitions
- ✅ Glassmorphism effects
- ✅ Accessibility compliant (WCAG 2.1 Level AA)
- ✅ Form validation
- ✅ Search and filter functionality
- ✅ Copy-to-clipboard
- ✅ Mobile-friendly navigation

### Admin Panel
- ✅ Secure authentication
- ✅ CSRF protection
- ✅ Rate limiting
- ✅ Session timeout
- ✅ Activity logging
- ✅ Config management (CRUD)
- ✅ Responsive dashboard
- ✅ AJAX operations
- ✅ Keyboard shortcuts

## 🔒 Security Features

1. **Password Hashing:** Argon2ID algorithm (strongest available)
2. **CSRF Protection:** Tokens on all forms
3. **Rate Limiting:** 5 login attempts per 15 minutes
4. **Session Security:** 
   - Httponly cookies
   - Secure flag (HTTPS)
   - SameSite strict
   - Session timeout (1 hour)
5. **Activity Logging:** All admin actions logged
6. **Input Sanitization:** All user inputs cleaned
7. **Security Headers:** X-Frame-Options, X-XSS-Protection, etc.

## 📱 Responsive Breakpoints

- **Desktop:** 1024px and above
- **Tablet:** 768px - 1024px
- **Mobile:** Below 768px

## 🎨 Customization

### Colors
Edit CSS variables in `assets/css/new-style.css`:
```css
:root {
    --primary: #6366f1;        /* Main brand color */
    --secondary: #ec4899;      /* Accent color */
    --bg-primary: #0a0a0f;     /* Background */
    --text-primary: #ffffff;   /* Text color */
}
```

### Logo
Replace the shield icon in navigation:
```html
<i class="fas fa-shield-alt"></i>
```
Or add your own logo image.

### Content
- Edit text directly in HTML files
- Update configs in `free.json`
- Modify form fields as needed

## 🐛 Troubleshooting

### Login Issues
1. Check if `admin/logs/` directory exists and is writable
2. Clear browser cookies and try again
3. Verify password hash in `config.php`
4. Check `logs/activity.log` for error messages

### Configs Not Loading
1. Verify `free.json` exists and is valid JSON
2. Check browser console for JavaScript errors
3. Ensure file permissions are correct

### Styling Issues
1. Clear browser cache (Ctrl+Shift+R)
2. Check if CSS files are loading (Network tab)
3. Verify file paths are correct

## 📊 Admin Dashboard Guide

### Navigation
- **Dashboard:** Overview with statistics
- **Manage Configs:** Add/edit/delete configurations
- **Statistics:** Usage analytics (placeholder)
- **Settings:** System settings (placeholder)

### Managing Configs
1. Click "Add Configuration" button
2. Enter config title and data
3. Click "Save Configuration"
4. Use edit icon to modify existing configs
5. Use trash icon to delete configs
6. Use copy icon to copy config data

### Keyboard Shortcuts
- **Ctrl+N:** Add new config (on configs page)
- **Escape:** Close modal
- **Ctrl+Enter:** Submit form (in modal)

## 🔄 Migration from Old Site

### Keep Both Versions
- Old files remain untouched
- New files have `-new` suffix
- Test new version thoroughly
- Switch when ready

### Switch to New Version
1. Backup old files
2. Rename files:
   - `index-new.html` → `index.html`
   - `free-new.html` → `free.html`
   - Update all links in files
3. Update admin files
4. Test everything

## 📞 Support

### Need Help?
- Check this guide first
- Review browser console for errors
- Check `admin/logs/activity.log`
- Test in incognito mode

### Performance Tips
1. Use a CDN for Font Awesome and Google Fonts
2. Enable gzip compression on server
3. Minify CSS and JavaScript for production
4. Optimize images

## 🎉 What's Next?

### Optional Enhancements
1. **Database Migration:** Convert from JSON to MySQL
2. **QR Code Generation:** Add QR codes for configs
3. **User Accounts:** Allow users to save favorites
4. **Analytics:** Track downloads and popular configs
5. **API:** Create REST API for mobile apps
6. **Email Notifications:** Send alerts to admin
7. **Backup System:** Auto-backup configs

### Recommended Additions
1. **SSL Certificate:** Secure your site with HTTPS
2. **CDN:** Use Cloudflare for better performance
3. **Monitoring:** Set up uptime monitoring
4. **Backups:** Regular automated backups

## 📝 Changelog

### Version 2.0 (Current)
- ✅ Complete redesign with modern UI
- ✅ Enhanced security (CSRF, rate limiting, Argon2ID)
- ✅ Accessibility improvements (WCAG 2.1 AA)
- ✅ Responsive design for all devices
- ✅ Admin dashboard with CRUD operations
- ✅ Activity logging system
- ✅ Search and filter functionality
- ✅ Glassmorphism design style

### Version 1.0 (Legacy)
- Basic HTML/CSS/JS website
- Simple admin panel
- JSON-based storage
- Basic styling

---

## 🙏 Thank You!

Your new website is ready! If you have any questions or need further customization, feel free to ask.

**Remember to:**
- [ ] Change admin password
- [ ] Create logs directory
- [ ] Update site URLs
- [ ] Test all functionality
- [ ] Enable HTTPS (SSL)
- [ ] Set up backups

**Happy hosting! 🚀**
