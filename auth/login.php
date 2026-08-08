<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/permissions.php';

if (isset($_SESSION['user_id'])) { header('Location: /dashboard.php'); exit(); }

 $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token($_POST['csrf_token']);
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    $users = $db->read('users')['records'];
    foreach ($users as $user) {
        if ($user['username'] === $username && $user['status'] === 'active') {
            if (verify_password($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                header('Location: /dashboard.php');
                exit();
            }
        }
    }
    $error = 'Invalid username or password';
}
?>
<!DOCTYPE html>
<html>
<head><title>Pharmacy Login</title></head>
<body>
    <h2>Pharmacy System Login</h2>
    <?php if($error): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>