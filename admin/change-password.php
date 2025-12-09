<?php
/**
 * Password Change Utility
 * Use this to generate a new password hash for config.php
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Generator - Tunnel Forde LK</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        
        input[type="password"]:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .result {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        
        .result h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .code-block {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 15px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            line-height: 1.6;
            overflow-x: auto;
            margin-bottom: 15px;
        }
        
        .keyword {
            color: #569cd6;
        }
        
        .function {
            color: #dcdcaa;
        }
        
        .string {
            color: #ce9178;
        }
        
        .copy-btn {
            background: #28a745;
            padding: 8px 16px;
            font-size: 14px;
            margin-top: 10px;
            width: auto;
            display: inline-block;
        }
        
        .copy-btn:hover {
            background: #218838;
        }
        
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .warning h4 {
            color: #856404;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .warning p {
            color: #856404;
            font-size: 14px;
            line-height: 1.6;
        }
        
        .success {
            background: #d4edda;
            border-left: 4px solid #28a745;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .success p {
            color: #155724;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Admin Password Generator</h1>
        <p class="subtitle">Generate a secure password hash for your admin configuration</p>
        
        <?php
        $hash_generated = false;
        $password_hash = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
            $password = $_POST['password'];
            
            if (!empty($password)) {
                // Generate hash using ARGON2ID (most secure)
                if (defined('PASSWORD_ARGON2ID')) {
                    $password_hash = password_hash($password, PASSWORD_ARGON2ID);
                } else {
                    $password_hash = password_hash($password, PASSWORD_BCRYPT);
                }
                $hash_generated = true;
            }
        }
        ?>
        
        <?php if ($hash_generated): ?>
            <div class="success">
                <p>✓ Password hash generated successfully!</p>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="password">Enter New Password</label>
                <input type="password" id="password" name="password" 
                       placeholder="Enter a strong password (12+ characters)" 
                       required minlength="8">
            </div>
            
            <button type="submit">Generate Hash</button>
        </form>
        
        <?php if ($hash_generated): ?>
            <div class="result">
                <h3>Generated Hash</h3>
                
                <div class="code-block">
                    <span class="keyword">define</span>(<span class="string">'ADMIN_PASSWORD_HASH'</span>, <span class="string">'<?php echo $password_hash; ?>'</span>);
                </div>
                
                <button class="copy-btn" onclick="copyHash()">📋 Copy Hash</button>
                
                <h3 style="margin-top: 25px;">Instructions</h3>
                <ol style="margin-left: 20px; color: #555; line-height: 1.8;">
                    <li>Open <code style="background: #f0f0f0; padding: 2px 6px; border-radius: 3px;">admin/config.php</code></li>
                    <li>Find line 22 with <code style="background: #f0f0f0; padding: 2px 6px; border-radius: 3px;">ADMIN_PASSWORD_HASH</code></li>
                    <li>Replace the entire line with the code above</li>
                    <li>Save the file and try logging in</li>
                    <li><strong>Delete this file after use!</strong></li>
                </ol>
            </div>
            
            <div class="warning">
                <h4>⚠️ Security Warning</h4>
                <p>
                    1. Delete this file (<code>change-password.php</code>) after updating config.php<br>
                    2. Never share your password or hash<br>
                    3. Use HTTPS in production<br>
                    4. Keep backups of config.php before making changes
                </p>
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        function copyHash() {
            const hash = '<?php echo addslashes($password_hash); ?>';
            const fullCode = "define('ADMIN_PASSWORD_HASH', '" + hash + "');";
            
            // Copy to clipboard
            navigator.clipboard.writeText(fullCode).then(() => {
                const btn = document.querySelector('.copy-btn');
                const originalText = btn.textContent;
                btn.textContent = '✓ Copied!';
                btn.style.background = '#218838';
                
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.style.background = '#28a745';
                }, 2000);
            });
        }
    </script>
</body>
</html>
