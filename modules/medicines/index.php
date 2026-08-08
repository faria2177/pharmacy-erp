<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../auth/permissions.php';

check_auth();
if (!has_permission('medicines')) {
    die('Access Denied');
}

// Handle Add Medicine
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_medicine'])) {
    verify_csrf_token($_POST['csrf_token']);
    
    $medicine = [
        'name' => sanitize_input($_POST['name']),
        'generic' => sanitize_input($_POST['generic']),
        'manufacturer' => sanitize_input($_POST['manufacturer']),
        'batch' => sanitize_input($_POST['batch']),
        'expiry' => sanitize_input($_POST['expiry']),
        'purchase_price' => floatval($_POST['purchase_price']),
        'sale_price' => floatval($_POST['sale_price']),
        'stock' => intval($_POST['stock']),
        'min_stock' => intval($_POST['min_stock']),
        'status' => 'active'
    ];
    
    $db->insert('medicines', $medicine);
    $_SESSION['success'] = 'Medicine added successfully!';
    header('Location: index.php');
    exit();
}

 $medicines = $db->read('medicines')['records'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Medicine Management</title>
</head>
<body>
    <h2>Add New Medicine</h2>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        <input type="text" name="name" placeholder="Medicine Name" required>
        <input type="text" name="generic" placeholder="Generic Name" required>
        <input type="text" name="batch" placeholder="Batch No" required>
        <input type="date" name="expiry" required>
        <input type="number" name="stock" placeholder="Quantity" required>
        <button type="submit" name="add_medicine">Add Medicine</button>
    </form>

    <h2>Medicine List</h2>
    <table border="1">
        <tr>
            <th>Name</th><th>Batch</th><th>Expiry</th><th>Stock</th><th>Action</th>
        </tr>
        <?php foreach($medicines as $med): ?>
        <tr>
            <td><?= sanitize_output($med['name']) ?></td>
            <td><?= sanitize_output($med['batch']) ?></td>
            <td><?= sanitize_output($med['expiry']) ?></td>
            <td><?= $med['stock'] ?></td>
            <td><a href="edit.php?id=<?= $med['id'] ?>">Edit</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>