<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'includes/auth.php';
require_login();

// Only allow admins and supervisors to access this page
if (!in_array($_SESSION['role'] ?? '', ['admin', 'supervisor'])) {
    header('Location: dashboard.php');
    exit();
}

require_once 'includes/db.php';

// Add new fuel type
if (isset($_POST['add_fuel'])) {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $stock = floatval($_POST['stock']);
    if ($name && $price >= 0 && $stock >= 0) {
        $stmt = $pdo->prepare("INSERT INTO fuel_types (name, price, stock) VALUES (?, ?, ?)");
        $stmt->execute([$name, $price, $stock]);
        header("Location: fuel.php");
        exit();
    }
}

// Update fuel type
if (isset($_POST['update_fuel'])) {
    $id = intval($_POST['id']);
    $price = floatval($_POST['price']);
    $stock = floatval($_POST['stock']);
    if ($id && $price >= 0 && $stock >= 0) {
        $stmt = $pdo->prepare("UPDATE fuel_types SET price = ?, stock = ? WHERE id = ?");
        $stmt->execute([$price, $stock, $id]);
        header("Location: fuel.php");
        exit();
    }
}

// Fetch all fuel types
$stmt = $pdo->query("SELECT * FROM fuel_types ORDER BY id ASC");
$fuel_types = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fuel Management</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="content">
        <h2>Fuel Management</h2>
    <h3>Add New Fuel Type</h3>
    <form method="post" class="fuel-form">
        <label>Name:</label>
        <input type="text" name="name" required>
        <label>Price (per liter):</label>
        <input type="number" name="price" step="0.01" min="0" required>
        <label>Stock (liters):</label>
        <input type="number" name="stock" step="0.01" min="0" required>
        <button type="submit" name="add_fuel">Add Fuel</button>
    </form>

    <h3>Existing Fuel Types</h3>
    <table>
        <tr>
            <th>Name</th>
            <th>Price (per liter)</th>
            <th>Stock (liters)</th>
            <th>Update</th>
        </tr>
        <?php if (empty($fuel_types)): ?>
            <tr><td colspan="4">No fuel types found.</td></tr>
        <?php else: ?>
            <?php foreach ($fuel_types as $fuel): ?>
                <tr>
                    <form method="post">
                        <td><?php echo htmlspecialchars($fuel['name']); ?></td>
                        <td>
                            <input type="number" name="price" value="<?php echo $fuel['price']; ?>" step="0.01" min="0" required>
                        </td>
                        <td>
                            <input type="number" name="stock" value="<?php echo $fuel['stock']; ?>" step="0.01" min="0" required>
                        </td>
                        <td>
                            <input type="hidden" name="id" value="<?php echo $fuel['id']; ?>">
                            <button type="submit" name="update_fuel">Update</button>
                        </td>
                    </form>
                </tr>
                    <?php endforeach; ?>
    <?php endif; ?>
</table>
    </div>
</div>
</body>
</html>
