<?php
require_once 'config.php';

echo "<!DOCTYPE html><html><head><title>Application Status Check</title>";
echo "<style>body{font-family:Arial,sans-serif;margin:20px;}.success{color:green}.error{color:red}.info{color:blue}</style>";
echo "</head><body><h1>🔍 MediaAV Application Status Check</h1>";

// 1. PHP Version Check
echo "<h2>PHP Environment</h2>";
$phpVersion = phpversion();
echo "<p class='success'>✓ PHP Version: $phpVersion</p>";

if (version_compare($phpVersion, '7.4.0', '>=')) {
    echo "<p class='success'>✓ PHP version is compatible (7.4+ required)</p>";
} else {
    echo "<p class='error'>✗ PHP version too old (7.4+ required)</p>";
}

// 2. Required Extensions
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'session'];
echo "<h2>PHP Extensions</h2>";
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p class='success'>✓ Extension '$ext' loaded</p>";
    } else {
        echo "<p class='error'>✗ Extension '$ext' missing</p>";
    }
}

// 3. Database Connection
echo "<h2>Database Connection</h2>";
try {
    $pdo = Database::getConnection();
    echo "<p class='success'>✓ Database connection successful</p>";
    
    // Check tables
    $tables = ['users', 'orders', 'responses'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $count = $stmt->fetch()['count'];
        echo "<p class='success'>✓ Table '$table' exists ($count records)</p>";
    }
    
    // Check admin user
    $stmt = $pdo->prepare("SELECT username, role FROM users WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    if ($admin) {
        echo "<p class='success'>✓ Admin user exists (username: {$admin['username']}, role: {$admin['role']})</p>";
    }
    
} catch (Exception $e) {
    echo "<p class='error'>✗ Database error: " . $e->getMessage() . "</p>";
}

// 4. File Permissions
echo "<h2>File Permissions</h2>";
$files = ['index.php', 'api.php', 'config.php', '.env'];
foreach ($files as $file) {
    if (file_exists($file)) {
        if (is_readable($file)) {
            echo "<p class='success'>✓ $file is readable</p>";
        } else {
            echo "<p class='error'>✗ $file is not readable</p>";
        }
    } else {
        echo "<p class='error'>✗ $file not found</p>";
    }
}

// 5. Environment Variables
echo "<h2>Environment Configuration</h2>";
$config = Config::get();
echo "<p class='info'>📍 Database Host: {$config['db_host']}</p>";
echo "<p class='info'>📍 Database Name: {$config['db_name']}</p>";
echo "<p class='info'>📍 App Name: {$config['app_name']}</p>";
echo "<p class='info'>📍 App URL: {$config['app_url']}</p>";

// 6. Access URLs
echo "<h2>Access URLs</h2>";
$baseUrl = $config['app_url'];
echo "<p><a href='$baseUrl/' class='success'>🌐 Main Application</a></p>";
echo "<p><a href='$baseUrl/test.php' class='info'>🧪 Database Test</a></p>";
echo "<p><a href='$baseUrl/status_check.php' class='info'>📊 Status Check (this page)</a></p>";

// 7. Security Check
echo "<h2>Security Status</h2>";
if (function_exists('password_hash')) {
    echo "<p class='success'>✓ Password hashing available</p>";
} else {
    echo "<p class='error'>✗ Password hashing not available</p>";
}

if (ini_get('session.cookie_httponly')) {
    echo "<p class='success'>✓ HTTP-only session cookies enabled</p>";
} else {
    echo "<p class='info'>ℹ HTTP-only session cookies not set (recommended for production)</p>";
}

echo "<hr><h2>✅ Ready for XAMPP Testing!</h2>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>Ensure Apache and MySQL are running in XAMPP</li>";
echo "<li>Visit the main application URL above</li>";
echo "<li>Login with: admin / admin123</li>";
echo "<li>Create test users and orders</li>";
echo "</ol>";

echo "</body></html>";
?>
