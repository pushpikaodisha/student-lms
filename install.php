<?php
// Installation script for Campus Management System

// Define installation steps
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$error = '';
$success = '';

// Check if already installed
if (file_exists('includes/config.php') && filesize('includes/config.php') > 0) {
    // Try to connect to the database
    try {
        // We'll manually read the config file to get credentials
        $config_content = file_get_contents('includes/config.php');
        
        // Extract database credentials using regex
        preg_match("/define\('DB_SERVER',\s*'([^']+)'\);/", $config_content, $db_server_match);
        preg_match("/define\('DB_USERNAME',\s*'([^']+)'\);/", $config_content, $db_user_match);
        preg_match("/define\('DB_PASSWORD',\s*'([^']+)'\);/", $config_content, $db_pass_match);
        preg_match("/define\('DB_NAME',\s*'([^']+)'\);/", $config_content, $db_name_match);
        
        if (isset($db_server_match[1]) && isset($db_user_match[1]) && isset($db_name_match[1])) {
            $db_host = $db_server_match[1];
            $db_user = $db_user_match[1];
            $db_pass = isset($db_pass_match[1]) ? $db_pass_match[1] : '';
            $db_name = $db_name_match[1];
            
            // Test database connection
            $conn = @mysqli_connect($db_host, $db_user, $db_pass);
            
            if ($conn) {
                // Check if database exists
                $db_exists = mysqli_select_db($conn, $db_name);
                
                if ($db_exists) {
                    // Check if tables exist
                    $result = mysqli_query($conn, "SHOW TABLES LIKE 'students'");
                    if (mysqli_num_rows($result) > 0) {
                        die('<h1>Already Installed</h1><p>The system is already installed. If you want to reinstall, please delete the includes/config.php file and refresh this page.</p>');
                    }
                }
            }
        }
    } catch (Exception $e) {
        // If there's any error, we'll continue with installation
    }
}

// Step 1: Welcome
if ($step === 1) {
    // Check requirements
    $requirements = array();
    
    // Check PHP version
    if (version_compare(PHP_VERSION, '7.0.0', '>=')) {
        $requirements['php_version'] = true;
    } else {
        $requirements['php_version'] = false;
    }
    
    // Check MySQLi extension
    if (extension_loaded('mysqli')) {
        $requirements['mysqli'] = true;
    } else {
        $requirements['mysqli'] = false;
    }
    
    // Check session extension
    if (extension_loaded('session')) {
        $requirements['session'] = true;
    } else {
        $requirements['session'] = false;
    }
    
    // Check if writable
    $writable = is_writable('includes');
    
    // Check if all requirements are met
    $all_ok = true;
    foreach ($requirements as $req) {
        if (!$req) {
            $all_ok = false;
            break;
        }
    }
    
    if (!$writable) {
        $all_ok = false;
    }
}

// Step 2: Database configuration
if ($step === 2 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get database configuration
    $db_host = trim((string)($_POST['db_host'] ?? 'localhost'));
    $db_name = trim((string)($_POST['db_name'] ?? 'campus_db'));
    $db_user = trim((string)($_POST['db_user'] ?? 'root'));
    $db_pass = (string)($_POST['db_pass'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_]+$/', $db_name)) {
        $error = 'Database name may only contain letters, numbers, and underscores.';
    } else {
        // Test database connection
        $conn = @mysqli_connect($db_host, $db_user, $db_pass);

        if (!$conn) {
            $error = 'Could not connect to the database: ' . mysqli_connect_error();
        } else {
            // Create database if not exists
            $query = "CREATE DATABASE IF NOT EXISTS `$db_name` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            if (!mysqli_query($conn, $query)) {
                $error = 'Could not create database: ' . mysqli_error($conn);
            } else {
                mysqli_select_db($conn, $db_name);

                $sql = file_get_contents('database/campus_db.sql');
                $sql = preg_replace('/--.*$/m', '', $sql);
                $queries = preg_split('/;\s*\R/', $sql);

                foreach ($queries as $query) {
                    $query = trim($query);
                    if (!empty($query)) {
                        if (!mysqli_query($conn, $query)) {
                            $error = 'Error creating tables: ' . mysqli_error($conn);
                            break;
                        }
                    }
                }

                if (empty($error)) {
                    $config_content = "<?php\n"
                        . "// Database configuration\n"
                        . "define('DB_SERVER', " . var_export($db_host, true) . ");\n"
                        . "define('DB_USERNAME', " . var_export($db_user, true) . ");\n"
                        . "define('DB_PASSWORD', " . var_export($db_pass, true) . ");\n"
                        . "define('DB_NAME', " . var_export($db_name, true) . ");\n\n"
                        . "\$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);\n\n"
                        . "if (\$conn === false) {\n"
                        . "    die('ERROR: Could not connect. ' . mysqli_connect_error());\n"
                        . "}\n\n"
                        . "if (session_status() === PHP_SESSION_NONE) {\n"
                        . "    session_start();\n"
                        . "}\n";

                    if (file_put_contents('includes/config.php', $config_content)) {
                        header('Location: install.php?step=3');
                        exit;
                    } else {
                        $error = 'Could not write to config file. Please check file permissions.';
                    }
                }
            }
        }
    }
}

// Step 3: Installation complete
if ($step === 3) {
    $success = 'Installation completed successfully!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Management System - Installation</title>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --light-color: #ecf0f1;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--secondary-color);
            background-color: #f5f7fa;
        }
        
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .header h1 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }
        
        .progress {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        
        .progress-step {
            flex: 1;
            text-align: center;
            padding: 1rem;
            position: relative;
        }
        
        .progress-step::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 0;
            width: 100%;
            height: 2px;
            background-color: #ddd;
            z-index: -1;
        }
        
        .progress-step:last-child::after {
            display: none;
        }
        
        .progress-step.active {
            color: var(--primary-color);
        }
        
        .progress-step.active::after {
            background-color: var(--primary-color);
        }
        
        .progress-step.completed {
            color: var(--success-color);
        }
        
        .progress-step.completed::after {
            background-color: var(--success-color);
        }
        
        .progress-step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #ddd;
            margin-bottom: 0.5rem;
        }
        
        .progress-step.active .progress-step-number {
            background-color: var(--primary-color);
            color: white;
        }
        
        .progress-step.completed .progress-step-number {
            background-color: var(--success-color);
            color: white;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #2980b9;
        }
        
        .btn-success {
            background-color: var(--success-color);
        }
        
        .btn-success:hover {
            background-color: #27ae60;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 4px;
        }
        
        .alert-danger {
            background-color: rgba(231, 76, 60, 0.2);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }
        
        .alert-success {
            background-color: rgba(46, 204, 113, 0.2);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }
        
        .requirements {
            margin-bottom: 2rem;
        }
        
        .requirement {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        
        .requirement i {
            margin-right: 0.75rem;
        }
        
        .requirement.success i {
            color: var(--success-color);
        }
        
        .requirement.error i {
            color: var(--danger-color);
        }
        
        .success-message {
            text-align: center;
            padding: 2rem;
        }
        
        .success-message i {
            font-size: 4rem;
            color: var(--success-color);
            margin-bottom: 1rem;
        }
        
        .success-message h2 {
            color: var(--success-color);
            margin-bottom: 1rem;
        }
        
        .success-message p {
            margin-bottom: 1.5rem;
        }
        
        .admin-credentials {
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
        }
        
        .admin-credentials h3 {
            margin-bottom: 1rem;
            color: var(--secondary-color);
        }
        
        .admin-credentials p {
            margin-bottom: 0.5rem;
        }
        
        .admin-credentials strong {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Campus Management System</h1>
            <p>Installation Wizard</p>
        </div>
        
        <div class="progress">
            <div class="progress-step <?php echo $step >= 1 ? 'active' : ''; ?>">
                <div class="progress-step-number">1</div>
                <div>Requirements</div>
            </div>
            <div class="progress-step <?php echo $step >= 2 ? 'active' : ''; ?>">
                <div class="progress-step-number">2</div>
                <div>Database</div>
            </div>
            <div class="progress-step <?php echo $step >= 3 ? 'active' : ''; ?>">
                <div class="progress-step-number">3</div>
                <div>Complete</div>
            </div>
        </div>
        
        <div class="card">
            <?php if ($step === 1): ?>
                <h2>System Requirements</h2>
                <p>Please check if your server meets the following requirements:</p>
                
                <div class="requirements">
                    <div class="requirement <?php echo $requirements['php_version'] ? 'success' : 'error'; ?>">
                        <i class="fas <?php echo $requirements['php_version'] ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                        <span>PHP 7.0 or higher (Current: <?php echo PHP_VERSION; ?>)</span>
                    </div>
                    <div class="requirement <?php echo $requirements['mysqli'] ? 'success' : 'error'; ?>">
                        <i class="fas <?php echo $requirements['mysqli'] ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                        <span>MySQLi Extension</span>
                    </div>
                    <div class="requirement <?php echo $requirements['session'] ? 'success' : 'error'; ?>">
                        <i class="fas <?php echo $requirements['session'] ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                        <span>Session Extension</span>
                    </div>
                    <div class="requirement <?php echo $writable ? 'success' : 'error'; ?>">
                        <i class="fas <?php echo $writable ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                        <span>includes/ directory is writable</span>
                    </div>
                </div>
                
                <?php if ($all_ok): ?>
                    <p>All requirements are met. You can proceed to the next step.</p>
                    <a href="install.php?step=2" class="btn">Next Step</a>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <p>Please fix the issues above before proceeding with the installation.</p>
                    </div>
                <?php endif; ?>
                
            <?php elseif ($step === 2): ?>
                <h2>Database Configuration</h2>
                <p>Please enter your database connection details:</p>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <form action="install.php?step=2" method="post">
                    <div class="form-group">
                        <label>Database Host</label>
                        <input type="text" name="db_host" class="form-control" value="localhost" required>
                    </div>
                    <div class="form-group">
                        <label>Database Name</label>
                        <input type="text" name="db_name" class="form-control" value="campus_db" required>
                    </div>
                    <div class="form-group">
                        <label>Database Username</label>
                        <input type="text" name="db_user" class="form-control" value="root" required>
                    </div>
                    <div class="form-group">
                        <label>Database Password</label>
                        <input type="password" name="db_pass" class="form-control" value="">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn">Install Now</button>
                        <a href="install.php?step=1" class="btn" style="margin-left: 10px; background-color: #95a5a6;">Back</a>
                    </div>
                </form>
                
            <?php elseif ($step === 3): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <h2>Installation Complete!</h2>
                    <p>The Campus Management System has been successfully installed.</p>
                    
                    <div class="admin-credentials">
                        <h3>Default Admin Account</h3>
                        <p><strong>Username:</strong> ADMIN123</p>
                        <p><strong>Password:</strong> admin123</p>
                        <p>Please change the default password after your first login for security.</p>
                    </div>
                    
                    <a href="index.php" class="btn btn-success">Go to Website</a>
                    <p style="margin-top: 1.5rem; color: #7f8c8d;">
                        <strong>Security Note:</strong> For your security, please delete the install.php file from your server.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>