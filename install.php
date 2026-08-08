<?php
require_once __DIR__ . '/config/config.php';

if (file_exists(STORAGE_PATH . 'install.lock')) {
    die("System already installed. Delete 'storage/install.lock' to reinstall.");
}

if (isset($_GET['code'])) {
    $gDrive->authenticate($_GET['code']);
    header('Location: install.php');
    exit();
}

if (!$gDrive->isAuthenticated()) {
    echo "<h2>Step 1: Connect Google Drive</h2>";
    echo "<a href='" . $gDrive->getAuthUrl() . "'>Authenticate with Google</a>";
    exit();
}

if (isset($_POST['setup'])) {
    $gDrive->setupDrive();
    
    $admin = [
        'name' => 'Owner', 'username' => 'admin', 'password' => hash_password('admin123'),
        'role' => 'Owner', 'status' => 'active'
    ];
    $db->insert('users', $admin);
    
    file_put_contents(STORAGE_PATH . 'install.lock', 'Installation complete');
    echo "<h2>Setup Complete!</h2><p>Login with admin / admin123</p><a href='/auth/login.php'>Go to Login</a>";
    exit();
}
?>
<h2>Step 2: Finalize Setup</h2>
<form method="POST">
    <button type="submit" name="setup">Create Drive Folders & Admin User</button>
</form>