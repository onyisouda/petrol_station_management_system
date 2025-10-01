<?php
session_start();

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: index.php');
        exit();
    }
}

require_once 'includes/db.php';

// Total fuel types
$stmt = $pdo->query("SELECT COUNT(*) AS count FROM fuel_types");
$fuel_types_count = $stmt->fetch()['count'];

// Total fuel stock
$stmt = $pdo->query("SELECT SUM(stock) AS total_stock FROM fuel_types");
$total_stock = $stmt->fetch()['total_stock'];

// Today's sales
$stmt = $pdo->prepare("SELECT SUM(quantity) AS total_sold, SUM(total_cost) AS total_revenue FROM transactions WHERE DATE(timestamp) = CURDATE()");
$stmt->execute();
$sales = $stmt->fetch();
$total_sold = $sales['total_sold'] ?? 0;
$total_revenue = $sales['total_revenue'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Petrol Station</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
        <div class="content">
        <img src="assets/logo.jpg" alt="Petrol Station Logo" class="login-logo">
        <h3>Dashboard</h3>
        <ul>
            <li><strong>Total Fuel Types:</strong> <?php echo $fuel_types_count; ?></li>
            <li><strong>Total Fuel Stock (all types):</strong> <?php echo $total_stock; ?></li>
            <li><strong>Today's Fuel Sold (liters):</strong> <?php echo $total_sold; ?></li>
            <li><strong>Today's Revenue:</strong> <?php echo number_format($total_revenue, 2); ?></li>
        </ul>
    </div>
</div>
</body>
</html>
