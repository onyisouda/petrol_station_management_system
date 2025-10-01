<?php
require_once 'includes/auth.php';
require_login();
require_once 'includes/db.php';

// Fetch pumps
$pumps = $pdo->query("SELECT * FROM pumps ORDER BY id ASC")->fetchAll();

// Fetch fuel types
$fuel_types = $pdo->query("SELECT * FROM fuel_types ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Record Pump Transaction</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="content">
        <h2>Record Pump Transaction</h2>
    <?php if (!empty($success)): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="login-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post" class="fuel-form">
        <label>Pump:</label>
        <select name="pump_id" required>
            <option value="">Select Pump</option>
            <?php foreach ($pumps as $pump): ?>
                <option value="<?php echo $pump['id']; ?>"><?php echo htmlspecialchars($pump['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <label>Fuel Type:</label>
        <select name="fuel_type_id" required>
            <option value="">Select Fuel</option>
            <?php foreach ($fuel_types as $fuel): ?>
                <option value="<?php echo $fuel['id']; ?>"><?php echo htmlspecialchars($fuel['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <label>Quantity (liters):</label>
        <input type="number" name="quantity" step="0.01" min="0.01" required>
        <button type="submit" name="record_transaction">Record Transaction</button>
    </form>

    <h3>Recent Transactions</h3>
    <table>
        <tr>
            <th>Date/Time</th>
            <th>Pump</th>
            <th>Fuel</th>
            <th>Quantity</th>
            <th>Total Cost</th>
            <th>Attendant</th>
        </tr>
        <?php
        try {
            $recent_transactions = $pdo->query(
                "SELECT t.*, p.name AS pump_name, f.name AS fuel_name, u.username AS attendant
                 FROM transactions t
                 JOIN pumps p ON t.pump_id = p.id
                 JOIN fuel_types f ON t.fuel_type_id = f.id
                 JOIN users u ON t.attendant_id = u.id
                 ORDER BY t.timestamp DESC
                 LIMIT 10"
            )->fetchAll();
        } catch (Exception $e) {
            $recent_transactions = [];
            // Optionally log or display the error for debugging:
            // echo "Error: " . $e->getMessage();
        }
        ?>
        <?php if (empty($recent_transactions)): ?>
            <tr><td colspan="6">No transactions found.</td></tr>
        <?php else: ?>
            <?php foreach ($recent_transactions as $t): ?>
            <tr>
                <td><?php echo $t['timestamp']; ?></td>
                <td><?php echo htmlspecialchars($t['pump_name']); ?></td>
                <td><?php echo htmlspecialchars($t['fuel_name']); ?></td>
                <td><?php echo $t['quantity']; ?></td>
                <td><?php echo number_format($t['total_cost'], 2); ?></td>
                <td><?php echo htmlspecialchars($t['attendant']); ?></td>
            </tr>
                    <?php endforeach; ?>
    <?php endif; ?>
    </table>
    </div>
</div>
</body>
</html>
