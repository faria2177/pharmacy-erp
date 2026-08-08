<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/auth/permissions.php';

check_auth();
 $user = $_SESSION['user_name'] ?? 'User';
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <h1>Welcome, <?= sanitize_output($user) ?></h1>
    <p>This is the main dashboard.</p>
    <a href="logout.php">Logout</a>
</body>
</html>