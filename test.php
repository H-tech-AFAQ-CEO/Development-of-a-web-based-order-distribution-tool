<?php
require_once 'config.php';

echo "<h2>Database Connection Test</h2>";

try {
    $pdo = Database::getConnection();
    echo "<p style='color: green;'>✓ Database connection successful</p>";
    
    // Test tables
    $tables = ['users', 'orders', 'responses'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $count = $stmt->fetch()['count'];
        echo "<p style='color: green;'>✓ Table '$table' exists with $count records</p>";
    }
    
    // Test default admin user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = 'admin'");
    $stmt->execute();
    $admin = $stmt->fetch();
    if ($admin) {
        echo "<p style='color: green;'>✓ Default admin user exists (username: admin)</p>";
    } else {
        echo "<p style='color: red;'>✗ Default admin user not found</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

echo "<h2>Environment Test</h2>";
$config = Config::get();
echo "<p>Database Host: " . $config['db_host'] . "</p>";
echo "<p>Database Name: " . $config['db_name'] . "</p>";
echo "<p>App Name: " . $config['app_name'] . "</p>";

echo "<h2>API Test</h2>";
echo "<p><a href='index.php'>Go to Application</a></p>";
echo "<p><a href='api.php?action=get_users'>Test API: Get Users</a></p>";
?>
