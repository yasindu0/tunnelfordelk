# 🛡️ Tunnel Forde LK - V2Ray VPN Service

![Version](https://img.shields.io/badge/version-2.0-blue)
![License](https://img.shields.io/badge/license-MIT-green)
![Status](https://img.shields.io/badge/status-production-success)

A modern, secure, and beautiful VPN configuration service for Sri Lankan ISPs. Rebuilt from the ground up with enhanced security, accessibility, and user experience.

## ✨ Features

### 🎨 Modern Design
- Glassmorphism UI with animated gradients
- Smooth animations and transitions
- Fully responsive (mobile, tablet, desktop)
- Dark theme with vibrant accents
- Accessible design (WCAG 2.1 Level AA compliant)

### 🔒 Enhanced Security
- **Argon2ID password hashing** (strongest algorithm)
- **CSRF token protection** on all forms
- **Rate limiting** (5 attempts per 15 minutes)
- **Secure sessions** with httponly, secure, and samesite flags
- **Activity logging** for all admin actions
- **Input sanitization** to prevent XSS attacks
- **Session timeout** (1 hour of inactivity)

### 📱 User Features
- Search and filter configurations by ISP
- One-click copy to clipboard
- ISP-specific badges (Dialog, Mobitel, Hutch, Airtel, SLT)
- Real-time statistics
- Smooth scrolling navigation
- Contact form with validation

### ⚙️ Admin Panel
- Modern dashboard with statistics
- Full CRUD operations for configurations
- Modal-based forms
- AJAX operations for seamless UX
- Activity logging and monitoring
- Keyboard shortcuts
- Responsive sidebar navigation

## 📁 Project Structure

```
Tunnel Forde LK/
├── 📄 index-new.html          # Modern homepage
├── 📄 free-new.html           # Free configs page
├── 📄 free.json               # Configuration database
├── 📄 SETUP_GUIDE.md          # Detailed setup instructions
├── 📄 README.md               # This file
├── 📄 database.sql            # Optional MySQL schema
├── 📁 admin/
│   ├── 📄 config.php          # Security configuration
│   ├── 📄 login-new.php       # Secure login page
│   ├── 📄 dashboard.php       # Admin dashboard
│   ├── 📄 admin-style.css     # Dashboard styles
│   ├── 📄 admin-script.js     # Dashboard scripts
│   └── 📁 logs/
│       └── 📄 activity.log    # Activity logs
├── 📁 assets/
│   ├── 📁 css/
│   │   └── 📄 new-style.css   # Modern CSS framework
│   ├── 📁 js/
│   │   └── 📄 new-main.js     # Interactive JavaScript
│   └── 📁 image/              # Images and assets
└── 📁 [legacy files]          # Old version (backup)
```

## 🚀 Quick Start

### Prerequisites
- Web server (Apache/Nginx)
- PHP 7.4 or higher
- Modern web browser

### Installation

1. **Clone or download** this repository to your web server

2. **Create logs directory:**
   ```powershell
   New-Item -Path "admin/logs" -ItemType Directory
   ```

3. **Update configuration** in `admin/config.php`:
   ```php
   define('SITE_URL', 'https://your-domain.com');
   define('ADMIN_EMAIL', 'your-email@example.com');
   ```

4. **Change admin password** (IMPORTANT!):
   ```php
   <?php
   echo password_hash('YourNewPassword', PASSWORD_ARGON2ID);
   ?>
   ```
   Copy the hash and update `ADMIN_PASSWORD_HASH` in `config.php`

5. **Set permissions:**
   - `admin/logs/` - writable (755)
   - `free.json` - writable (644)

6. **Open in browser:**
   - Homepage: `http://your-domain.com/index-new.html`
   - Free Configs: `http://your-domain.com/free-new.html`
   - Admin Login: `http://your-domain.com/admin/login-new.php`

## 🔐 Default Credentials

**⚠️ CHANGE IMMEDIATELY AFTER FIRST LOGIN!**

- **Username:** admin
- **Password:** admin123

## 📖 Documentation

- **[SETUP_GUIDE.md](SETUP_GUIDE.md)** - Comprehensive setup instructions
- **[database.sql](database.sql)** - Optional MySQL database schema

## 🎯 Supported ISPs

- 🔵 **Dialog** - Sri Lanka's leading mobile operator
- 🟠 **Mobitel** - Reliable nationwide coverage
- 🟢 **Hutch** - Fast and affordable
- 🔴 **Airtel** - Budget-friendly plans
- 🔵 **SLT** - Fiber broadband provider

## 🛠️ Tech Stack

### Frontend
- HTML5 semantic markup
- CSS3 with custom properties
- Vanilla JavaScript (ES6+)
- Font Awesome 6.4.0
- Google Fonts (Inter)

### Backend
- PHP 8+
- JSON file storage
- Optional MySQL database

### Security
- Argon2ID password hashing
- CSRF token validation
- Rate limiting
- Session management
- Activity logging
- Input sanitization

## 📊 Features Comparison

| Feature | Old Version | New Version |
|---------|-------------|-------------|
| Design | Basic CSS | Modern glassmorphism |
| Security | Weak (hardcoded password) | Strong (Argon2ID + CSRF) |
| Accessibility | Poor | WCAG 2.1 AA compliant |
| Admin Panel | Basic | Full-featured dashboard |
| Responsive | Partial | Fully responsive |
| Search/Filter | Basic | Advanced with ISP filter |
| Logging | None | Activity logs |
| Rate Limiting | None | 5 attempts/15 min |
| Session Security | Basic | Secure + timeout |

## 🎨 Customization

### Change Colors
Edit CSS variables in `assets/css/new-style.css`:
```css
:root {
    --primary: #6366f1;      /* Main brand color */
    --secondary: #ec4899;    /* Accent color */
    --bg-primary: #0a0a0f;   /* Background */
}
```

### Update Content
- Homepage: Edit `index-new.html`
- Free Configs: Edit `free-new.html`
- Configurations: Edit `free.json`

### Add New ISP
1. Add to filters in `free-new.html`
2. Add CSS class in `<style>` section
3. Update detection logic in JavaScript

## 🔧 Admin Panel Guide

### Dashboard Features
- 📊 Real-time statistics
- 📝 Config management (Add/Edit/Delete)
- 📋 Copy configs to clipboard
- 🔍 Activity monitoring
- ⚙️ Settings management

### Keyboard Shortcuts
- **Ctrl+N** - Add new config
- **Escape** - Close modal
- **Ctrl+Enter** - Submit form

### Managing Configs
1. Click "Add Configuration"
2. Enter title and config data
3. Save and reload page
4. Use edit/delete icons as needed

## 🐛 Troubleshooting

### Cannot Login
- Check logs in `admin/logs/activity.log`
- Verify password hash in `config.php`
- Clear browser cookies
- Check rate limiting status

### Configs Not Loading
- Verify `free.json` is valid JSON
- Check browser console for errors
- Ensure file permissions are correct

### Styling Issues
- Clear browser cache (Ctrl+Shift+R)
- Check if CSS files are loading
- Verify file paths

## 📈 Performance Tips

1. Enable gzip compression
2. Use CDN for external libraries
3. Minify CSS and JavaScript
4. Optimize images
5. Enable browser caching
6. Use HTTPS (SSL certificate)

## 🔄 Migration from Old Version

### Keep Both Versions
Current setup keeps old files as backup. New files use `-new` suffix.

### Switch to New Version
1. Backup old files
2. Rename new files (remove `-new` suffix)
3. Update links in files
4. Test thoroughly

## 🚧 Future Enhancements

- [ ] QR code generation
- [ ] User accounts and favorites
- [ ] Download analytics dashboard
- [ ] REST API for mobile apps
- [ ] Email notifications
- [ ] Automated backups
- [ ] Multi-language support
- [ ] Payment integration for premium plans

## 📝 Changelog

### Version 2.0 (Current)
- ✅ Complete UI redesign
- ✅ Enhanced security measures
- ✅ Accessibility improvements
- ✅ Admin dashboard with CRUD
- ✅ Activity logging system
- ✅ Search and filter functionality
- ✅ Responsive design
- ✅ Glassmorphism style

### Version 1.0 (Legacy)
- Basic HTML/CSS/JS
- Simple admin panel
- JSON storage
- Limited security

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License.

## 👨‍💻 Developer

Developed with ❤️ for the Sri Lankan community

## 📞 Support

- Email: support@tunnelforde.lk
- Website: https://tunnelforde.lk

## ⚠️ Security Notice

- Always use HTTPS in production
- Change default admin password immediately
- Keep PHP and dependencies updated
- Regular backups are essential
- Monitor activity logs regularly
- Use strong passwords (12+ characters)

## 🌟 Acknowledgments

- Font Awesome for icons
- Google Fonts for typography
- The PHP community
- Sri Lankan ISP users

---

**Made with ❤️ in Sri Lanka 🇱🇰**

**Star ⭐ this repository if you find it helpful!**
