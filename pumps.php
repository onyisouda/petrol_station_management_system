<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';

// Only allow admins and supervisors to access this page
if (!in_array($_SESSION['role'] ?? '', ['admin', 'supervisor'])) {
    header('Location: dashboard.php');
    exit();
}

// Handle add pump
if (isset($_POST['add_pump'])) {
    $name = trim($_POST['name']);
    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO pumps (name) VALUES (?)");
        $stmt->execute([$name]);
        header("Location: pumps.php");
        exit();
    }
}

// Fetch all pumps
$pumps = $pdo->query("SELECT * FROM pumps ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pump Management</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="content">
        <h2>Pump Management</h2>
    <h3>Add New Pump</h3>
    <form method="post" class="fuel-form">
        <label>Pump Name/Number:</label>
        <input type="text" name="name" required>
        <button type="submit" name="add_pump">Add Pump</button>
    </form>

    <h3>Existing Pumps</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name/Number</th>
        </tr>
        <?php foreach ($pumps as $pump): ?>
        <tr>
            <td><?php echo $pump['id']; ?></td>
            <td><?php echo htmlspecialchars($pump['name']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>
</div>
</body>
</html>
