<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free V2Ray Configs - Tunnel Forde LK</title>
    <meta name="description" content="Download free V2Ray configurations for Sri Lankan ISPs including Dialog, Mobitel, Hutch, Airtel, and SLT">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/image/Tunnel.jpg">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/new-style.css">
    
    <style>
        /* Additional styles for configs page */
        .configs-hero {
            min-height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            padding: 6rem 2rem 3rem;
        }
        
        .isp-logos-section {
            padding: 3rem 2rem;
            background: rgba(255, 255, 255, 0.02);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .isp-logos-container {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        
        .isp-logos-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 2rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .isp-logos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
            align-items: center;
            justify-items: center;
        }
        
        .isp-logo-item {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1.5rem;
            width: 100%;
            max-width: 180px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .isp-logo-item:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 8px 32px rgba(99, 102, 241, 0.2);
            background: rgba(255, 255, 255, 0.08);
        }
        
        .isp-logo-item img {
            width: 100%;
            height: auto;
            max-height: 60px;
            object-fit: contain;
            filter: brightness(0.9);
            transition: filter 0.3s;
        }
        
        .isp-logo-item:hover img {
            filter: brightness(1.1);
        }
        
        @media (max-width: 768px) {
            .isp-logos-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 1rem;
            }
            
            .isp-logo-item {
                padding: 1rem;
            }
        }
        
        .configs-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }
        
        .search-bar {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .search-input {
            flex: 1;
            min-width: 250px;
            padding: 1rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 1rem;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
        }
        
        .isp-filters {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .filter-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
        }
        
        .filter-btn.active {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }
        
        .configs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .config-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .config-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transform: scaleX(0);
            transition: transform 0.3s;
        }
        
        .config-card:hover {
            transform: translateY(-5px);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 8px 32px rgba(99, 102, 241, 0.2);
        }
        
        .config-card:hover::before {
            transform: scaleX(1);
        }
        
        .config-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        
        .config-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--text-primary);
        }
        
        .isp-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .isp-dialog { background: linear-gradient(135deg, #ec4899, #f43f5e); }
        .isp-mobitel { background: linear-gradient(135deg, #f59e0b, #ea580c); }
        .isp-hutch { background: linear-gradient(135deg, #10b981, #059669); }
        .isp-airtel { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .isp-slt { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        
        .config-data {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            color: var(--text-secondary);
            overflow-x: auto;
            white-space: nowrap;
            position: relative;
        }
        
        .config-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-copy {
            flex: 1;
            padding: 0.75rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-copy:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }
        
        .btn-qr {
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-qr:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        
        .no-results {
            text-align: center;
            padding: 3rem;
            color: var(--text-muted);
        }
        
        .no-results i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
        
        /* Stats banner */
        .stats-banner {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-label {
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .configs-grid {
                grid-template-columns: 1fr;
            }
            
            .search-bar {
                flex-direction: column;
            }
            
            .stats-banner {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fas fa-shield-halved"></i>
                <span>Tunnel Forde <span class="accent">LK</span></span>
            </a>
            
            <div class="nav-menu" id="navMenu">
                <a href="index.php" class="nav-link">Home</a>
                <a href="index.php#features" class="nav-link">Features</a>
                <a href="index.php#pricing" class="nav-link">Pricing</a>
                <a href="free-new.php" class="nav-link active">Free Configs</a>
                <a href="index.php#testimonials" class="nav-link">Reviews</a>
                <a href="index.php#contact" class="nav-link">Contact</a>
                <a href="admin/login-new.php" class="nav-link admin-link" aria-label="Admin Panel">
                    <i class="fas fa-user-shield"></i>
                </a>
            </div>
            
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="configs-hero">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="container">
            <h1 class="hero-title">Free V2Ray Configurations</h1>
            <p class="hero-subtitle">Fast, secure, and optimized for all major Sri Lankan ISPs</p>
        </div>
    </section>

    <!-- ISP Logos Section -->
    <section class="isp-logos-section">
        <div class="isp-logos-container">
            <h2 class="isp-logos-title">Supported Networks</h2>
            <div class="isp-logos-grid">
                <div class="isp-logo-item" data-isp="dialog">
                    <img src="assets/image/dialog logo.png" alt="Dialog">
                </div>
                <div class="isp-logo-item" data-isp="mobitel">
                    <img src="assets/image/mobitel logo.png" alt="Mobitel">
                </div>
                <div class="isp-logo-item" data-isp="hutch">
                    <img src="assets/image/Hutch logo.png" alt="Hutch">
                </div>
                <div class="isp-logo-item" data-isp="airtel">
                    <img src="assets/image/airtel logo.png" alt="Airtel">
                </div>
                <div class="isp-logo-item" data-isp="slt">
                    <img src="assets/image/slt logo.png" alt="SLT">
                </div>
            </div>
        </div>
    </section>

    <!-- Configs Container -->
    <div class="configs-container">
        <!-- Stats Banner -->
        <div class="stats-banner">
            <div class="stat-item">
                <div class="stat-value" id="totalConfigs">0</div>
                <div class="stat-label">Total Configs</div>
            </div>
            <div class="stat-item">
                <div class="stat-value" id="totalDownloads">0</div>
                <div class="stat-label">Total Downloads</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">24/7</div>
                <div class="stat-label">Always Available</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">Free</div>
                <div class="stat-label">100% Free</div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="search-bar">
            <input type="text" class="search-input" id="searchInput" placeholder="Search configurations...">
            <div class="isp-filters">
                <button class="filter-btn active" data-isp="all">All ISPs</button>
                <button class="filter-btn" data-isp="dialog">Dialog</button>
                <button class="filter-btn" data-isp="mobitel">Mobitel</button>
                <button class="filter-btn" data-isp="hutch">Hutch</button>
                <button class="filter-btn" data-isp="airtel">Airtel</button>
                <button class="filter-btn" data-isp="slt">SLT</button>
            </div>
        </div>

        <!-- Configs Grid -->
        <div class="configs-grid" id="configsGrid">
            <!-- Configs will be loaded here by JavaScript -->
        </div>
        
        <!-- No Results Message -->
        <div class="no-results" id="noResults" style="display: none;">
            <i class="fas fa-search"></i>
            <h3>No configurations found</h3>
            <p>Try adjusting your search or filter criteria</p>
        </div>
    </div>

    <!-- Footer -->
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <h3>Tunnel Forde LK</h3>
                    <p>Your trusted partner for fast, secure, and reliable V2Ray VPN service in Sri Lanka.</p>
                    <div class="social-links">
                        <a href="https://t.me/Tunnel_Forde_LK" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <a href="https://chat.whatsapp.com/BLkIXZMOCaUI2RGNSityP2" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php#features">Features</a></li>
                        <li><a href="index.php#pricing">Pricing</a></li>
                        <li><a href="free-new.php">Free Configs</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Services</h4>
                    <ul>
                        <li><a href="index.php#pricing">Premium V2Ray</a></li>
                        <li><a href="free-new.php">Free Configs</a></li>
                        <li><a href="index.php#contact">24/7 Support</a></li>
                        <li><a href="index.php#testimonials">Reviews</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="#privacy">Privacy Policy</a></li>
                        <li><a href="#terms">Terms of Service</a></li>
                        <li><a href="#dmca">DMCA</a></li>
                        <li><a href="index.php#contact">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 <span class="accent">Tunnel Forde LK</span>. All rights reserved. | Built with ❤️ in Sri Lanka</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- JavaScript -->
    <script>
        let allConfigs = [];
        let filteredConfigs = [];
        let currentFilter = 'all';
        let searchQuery = '';

        // Load configs from JSON
        async function loadConfigs() {
            try {
                const response = await fetch('get-configs.php');
                const data = await response.json();
                
                if (data.success) {
                    allConfigs = data.files || [];
                    filteredConfigs = [...allConfigs];
                    
                    console.log(`Loaded ${allConfigs.length} configs from ${data.source}`);
                    
                    // Update total count
                    const totalConfigsEl = document.getElementById('totalConfigs');
                    if (totalConfigsEl) {
                        totalConfigsEl.textContent = allConfigs.length;
                    }
                    
                    // Calculate and update total downloads
                    const totalDownloads = allConfigs.reduce((sum, config) => sum + (config.downloads || 0), 0);
                    const totalDownloadsEl = document.getElementById('totalDownloads');
                    if (totalDownloadsEl) {
                        totalDownloadsEl.textContent = totalDownloads.toLocaleString();
                    }
                    
                    // Render configs
                    renderConfigs();
                } else {
                    console.error('Failed to load configs:', data.message);
                    showNoResults();
                }
            } catch (error) {
                console.error('Error loading configs:', error);
                showNoResults();
            }
        }

        // Render configs
        function renderConfigs() {
            const grid = document.getElementById('configsGrid');
            const noResults = document.getElementById('noResults');
            
            // Clear grid
            grid.innerHTML = '';
            
            // Filter configs
            let displayConfigs = [...allConfigs];
            
            // Apply ISP filter
            if (currentFilter !== 'all') {
                displayConfigs = displayConfigs.filter(config => {
                    const configISP = (config.isp || 'other').toLowerCase();
                    return configISP === currentFilter || 
                           config.title.toLowerCase().includes(currentFilter);
                });
            }
            
            // Apply search filter
            if (searchQuery) {
                displayConfigs = displayConfigs.filter(config => 
                    config.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
                    config.config.toLowerCase().includes(searchQuery.toLowerCase()) ||
                    (config.isp || '').toLowerCase().includes(searchQuery.toLowerCase())
                );
            }
            
            // Show/hide no results
            if (displayConfigs.length === 0) {
                grid.style.display = 'none';
                noResults.style.display = 'block';
                return;
            } else {
                grid.style.display = 'grid';
                noResults.style.display = 'none';
            }
            
            // Render each config
            displayConfigs.forEach((config, index) => {
                const card = createConfigCard(config, index);
                grid.appendChild(card);
            });
        }

        // Create config card
        function createConfigCard(config, index) {
            const card = document.createElement('div');
            card.className = 'config-card';
            
            // Get ISP from config or detect from title
            let isp = config.isp || 'other';
            if (isp === 'other') {
                const title = config.title.toLowerCase();
                if (title.includes('dialog')) isp = 'dialog';
                else if (title.includes('mobitel')) isp = 'mobitel';
                else if (title.includes('hutch')) isp = 'hutch';
                else if (title.includes('airtel')) isp = 'airtel';
                else if (title.includes('slt')) isp = 'slt';
            }
            
            const ispLabel = isp.charAt(0).toUpperCase() + isp.slice(1);
            const downloads = config.downloads || 0;
            const copies = config.copies || 0;
            const createdDate = config.created_at ? new Date(config.created_at).toLocaleDateString() : '';
            const hasFile = config.file_path && config.file_name;
            
            card.innerHTML = `
                <div class="config-header">
                    <div>
                        <h3 class="config-title">${escapeHtml(config.title)}</h3>
                        ${createdDate ? `<small style="color: var(--text-muted); font-size: 0.85rem;">Added: ${createdDate}</small>` : ''}
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; align-items: flex-end;">
                        <span class="isp-badge isp-${isp}">${ispLabel}</span>
                        <div style="display: flex; gap: 1rem; font-size: 0.8rem; color: var(--text-muted);">
                            ${downloads > 0 ? `<span><i class="fas fa-download"></i> ${downloads}</span>` : ''}
                            ${copies > 0 ? `<span><i class="fas fa-copy"></i> ${copies}</span>` : ''}
                        </div>
                    </div>
                </div>
                <div class="config-data">${escapeHtml(config.config.substring(0, 60))}...</div>
                <div class="config-actions">
                    <button class="btn-copy" onclick="copyConfig('${escapeHtml(config.config)}', ${config.id || 0}, this)">
                        <i class="fas fa-copy"></i>
                        Copy Config
                    </button>
                    ${hasFile ? `<button class="btn-copy" onclick="downloadFile('${config.file_path}', ${config.id || 0})" style="background: var(--success);">
                        <i class="fas fa-download"></i>
                        Download File
                    </button>` : ''}
                    <button class="btn-qr" onclick="showQR('${escapeHtml(config.config)}')">
                        <i class="fas fa-qrcode"></i>
                    </button>
                </div>
            `;
            
            return card;
        }

        // Copy config to clipboard
        function copyConfig(configData, configId, button) {
            const textarea = document.createElement('textarea');
            textarea.value = configData;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            
            // Track copy action
            if (configId > 0) {
                trackAction(configId, 'copy');
            }
            
            // Update button text
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Copied!';
            
            setTimeout(() => {
                button.innerHTML = originalHTML;
            }, 2000);
        }
        
        // Download file and track
        function downloadFile(filePath, configId) {
            if (configId > 0) {
                trackAction(configId, 'download');
            }
            window.open(filePath, '_blank');
        }
        
        // Track action (download/copy)
        function trackAction(configId, action) {
            fetch('track-action.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `config_id=${configId}&action=${action}`
            }).catch(err => console.log('Track failed:', err));
        }

        // Show QR code (placeholder)
        function showQR(configData) {
            alert('QR Code generation feature coming soon!');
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

        // Show no results
        function showNoResults() {
            document.getElementById('configsGrid').style.display = 'none';
            document.getElementById('noResults').style.display = 'block';
        }

        // Filter buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                // Update filter
                currentFilter = this.getAttribute('data-isp');
                
                // Render configs
                renderConfigs();
            });
        });

        // ISP logo click handlers
        document.querySelectorAll('.isp-logo-item').forEach(logo => {
            logo.addEventListener('click', function() {
                const isp = this.getAttribute('data-isp');
                
                // Update filter buttons
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                    if (btn.getAttribute('data-isp') === isp) {
                        btn.classList.add('active');
                    }
                });
                
                // Update filter
                currentFilter = isp;
                
                // Scroll to configs
                document.querySelector('.configs-container').scrollIntoView({ behavior: 'smooth', block: 'start' });
                
                // Render configs after a short delay for smooth scroll
                setTimeout(() => renderConfigs(), 300);
            });
        });

        // Search input
        document.getElementById('searchInput').addEventListener('input', function(e) {
            searchQuery = e.target.value;
            renderConfigs();
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadConfigs();
            
            // Hide preloader
            setTimeout(() => {
                document.getElementById('preloader').style.display = 'none';
            }, 500);
        });

        // Mobile menu toggle
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');
        
        if (navToggle) {
            navToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
                this.classList.toggle('active');
            });
        }

        // Scroll to top
        const scrollTopBtn = document.getElementById('scrollTop');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 500) {
                scrollTopBtn.classList.add('active');
            } else {
                scrollTopBtn.classList.remove('active');
            }
        });
        
        scrollTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>
</html>
