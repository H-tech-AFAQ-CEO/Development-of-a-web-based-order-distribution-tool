<?php
/**
 * MediaAV Auftragsportal - Installation Script
 * This script helps with initial database setup
 */

require_once 'config.php';

// Prevent access if already installed
if (file_exists('.installed')) {
    die('<h1>Application Already Installed</h1><p>Please remove the install.php file for security.</p>');
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediaAV Auftragsportal - Installation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .info { color: #17a2b8; }
        .card { border: 1px solid #ddd; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .btn { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🚀 MediaAV Auftragsportal - Installation</h1>
    
    <?php
    if ($_POST['install']) {
        echo '<div class="card">';
        echo '<h2>Installing Database...</h2>';
        
        try {
            // Read SQL file
            $sql = file_get_contents('database.sql');
            
            // Split SQL into individual statements
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            
            $pdo = Database::getConnection();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $executed = 0;
            foreach ($statements as $statement) {
                if (!empty($statement) && !preg_match('/^--/', $statement)) {
                    try {
                        $pdo->exec($statement);
                        $executed++;
                    } catch (PDOException $e) {
                        // Ignore "already exists" errors
                        if (strpos($e->getMessage(), 'already exists') === false) {
                            throw $e;
                        }
                    }
                }
            }
            
            echo '<p class="success">✅ Database installed successfully!</p>';
            echo '<p class="info">Executed ' . $executed . ' SQL statements.</p>';
            
            // Create installation marker
            file_put_contents('.installed', date('Y-m-d H:i:s'));
            
            echo '<h3>Next Steps:</h3>';
            echo '<ol>';
            echo '<li>Delete this install.php file for security</li>';
            echo '<li>Visit <a href="index.php">your application</a></li>';
            echo '<li>Login with: admin / admin123</li>';
            echo '<li>Change the default admin password immediately</li>';
            echo '</ol>';
            
            echo '<p><a href="index.php" class="btn">Go to Application</a></p>';
            
        } catch (Exception $e) {
            echo '<p class="error">❌ Installation failed: ' . $e->getMessage() . '</p>';
            echo '<p>Please check your database credentials in .env file.</p>';
        }
        
        echo '</div>';
    } else {
        // Show installation form
        echo '<div class="card">';
        echo '<h2>Database Configuration Check</h2>';
        
        try {
            $pdo = Database::getConnection();
            echo '<p class="success">✅ Database connection successful</p>';
            
            // Check if tables exist
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (in_array('users', $tables)) {
                echo '<p class="info">ℹ️ Database tables already exist</p>';
                echo '<p>You can proceed to the application or reinstall to reset data.</p>';
            } else {
                echo '<p class="info">ℹ️ Database is empty, ready for installation</p>';
            }
            
        } catch (Exception $e) {
            echo '<p class="error">❌ Database connection failed: ' . $e->getMessage() . '</p>';
            echo '<p>Please check your .env file configuration.</p>';
        }
        
        echo '</div>';
        
        echo '<div class="card">';
        echo '<h2>Current Configuration</h2>';
        $config = Config::get();
        echo '<pre>';
        echo 'Database Host: ' . $config['db_host'] . "\n";
        echo 'Database Name: ' . $config['db_name'] . "\n";
        echo 'Database User: ' . $config['db_user'] . "\n";
        echo 'App URL: ' . $config['app_url'] . "\n";
        echo '</pre>';
        echo '</div>';
        
        echo '<div class="card">';
        echo '<h2>Install Database</h2>';
        echo '<p>This will create all necessary tables and insert the default admin user.</p>';
        echo '<form method="post">';
        echo '<input type="submit" name="install" value="Install Database" class="btn">';
        echo '</form>';
        echo '</div>';
    }
    ?>
    
    <div class="card">
        <h2>Manual Installation</h2>
        <p>If the automatic installation fails, you can manually import the database:</p>
        <ol>
            <li>Open phpMyAdmin in your hosting control panel</li>
            <li>Select your database: <strong>u325342171_mediaav_orders</strong></li>
            <li>Click "Import" tab</li>
            <li>Select the <strong>database.sql</strong> file</li>
            <li>Click "Go" to import</li>
            <li>Delete install.php file</li>
        </ol>
    </div>
    
</body>
</html>
