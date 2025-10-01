<?php
require_once 'includes/auth.php';
require_login();

// Only allow admins and supervisors to access this page
if (!in_array($_SESSION['role'] ?? '', ['admin', 'supervisor'])) {
    header('Location: dashboard.php');
    exit();
}

require_once 'includes/db.php';

// Fetch fuel types for the filter dropdown
$fuel_types = $pdo->query("SELECT * FROM fuel_types ORDER BY name ASC")->fetchAll();

// Handle filters
$where = [];
$params = [];

$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';
$fuel_type_id = $_GET['fuel_type_id'] ?? '';

if ($start_date) {
    $where[] = "DATE(t.timestamp) >= ?";
    $params[] = $start_date;
}
if ($end_date) {
    $where[] = "DATE(t.timestamp) <= ?";
    $params[] = $end_date;
}
if ($fuel_type_id) {
    $where[] = "t.fuel_type_id = ?";
    $params[] = $fuel_type_id;
}

$where_sql = $where ? "WHERE " . implode(" AND ", $where) : "";

$stmt = $pdo->prepare(
    "SELECT t.*, p.name AS pump_name, f.name AS fuel_name, u.username AS attendant
     FROM transactions t
     JOIN pumps p ON t.pump_id = p.id
     JOIN fuel_types f ON t.fuel_type_id = f.id
     JOIN users u ON t.attendant_id = u.id
     $where_sql
     ORDER BY t.timestamp DESC"
);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

// Calculate summary totals
$total_quantity = 0;
$total_revenue = 0;
$transaction_count = count($transactions);

// Prepare chart data
$fuel_sales = [];
$fuel_quantities = [];

foreach ($transactions as $t) {
    $total_quantity += $t['quantity'];
    $total_revenue += $t['total_cost'];
    
    // Group by fuel type for chart
    $fuel_name = $t['fuel_name'];
    if (!isset($fuel_sales[$fuel_name])) {
        $fuel_sales[$fuel_name] = 0;
        $fuel_quantities[$fuel_name] = 0;
    }
    $fuel_sales[$fuel_name] += $t['total_cost'];
    $fuel_quantities[$fuel_name] += $t['quantity'];
}

// Handle CSV Export
if (isset($_GET['export_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="sales_report_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // CSV Headers
    fputcsv($output, ['Date/Time', 'Pump', 'Fuel', 'Quantity', 'Total Cost', 'Attendant']);
    
    // CSV Data
    foreach ($transactions as $t) {
        fputcsv($output, [
            $t['timestamp'],
            $t['pump_name'],
            $t['fuel_name'],
            $t['quantity'],
            $t['total_cost'],
            $t['attendant']
        ]);
    }
    
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Reports</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/script.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="content">
        <h2>Sales Reports</h2>
    
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <h3>Total Transactions</h3>
            <p><?php echo $transaction_count; ?></p>
        </div>
        <div class="summary-card">
            <h3>Total Quantity Sold</h3>
            <p><?php echo number_format($total_quantity, 2); ?> liters</p>
        </div>
        <div class="summary-card">
            <h3>Total Revenue</h3>
            <p>₦<?php echo number_format($total_revenue, 2); ?></p>
        </div>
    </div>
    
    <!-- Chart -->
    <?php if (!empty($fuel_sales)): ?>
        <div class="chart-container">
            <h3>Sales by Fuel Type</h3>
            <canvas id="salesChart" width="400" height="200"></canvas>
        </div>
    <?php endif; ?>
    
    <form method="get" class="fuel-form" style="max-width:600px;">
        <label>Start Date:</label>
        <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
        <label>End Date:</label>
        <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
        <label>Fuel Type:</label>
        <select name="fuel_type_id">
            <option value="">All</option>
            <?php foreach ($fuel_types as $fuel): ?>
                <option value="<?php echo $fuel['id']; ?>" <?php if ($fuel_type_id == $fuel['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($fuel['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
    </form>
    
    <!-- Export Button -->
    <?php if (!empty($transactions)): ?>
        <div style="text-align: center; margin: 20px 0;">
            <a href="?<?php echo http_build_query($_GET); ?>&export_csv=1" class="export-btn">Export to CSV</a>
        </div>
    <?php endif; ?>

    <h3>Transactions</h3>
    <table>
        <tr>
            <th>Date/Time</th>
            <th>Pump</th>
            <th>Fuel</th>
            <th>Quantity</th>
            <th>Total Cost</th>
            <th>Attendant</th>
        </tr>
        <?php if (empty($transactions)): ?>
            <tr><td colspan="6">No transactions found for this filter.</td></tr>
        <?php else: ?>
            <?php foreach ($transactions as $t): ?>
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

    <!-- Chart JavaScript -->
    <?php if (!empty($fuel_sales)): ?>
    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($fuel_sales)); ?>,
                datasets: [{
                    label: 'Revenue (₦)',
                    data: <?php echo json_encode(array_values($fuel_sales)); ?>,
                    backgroundColor: [
                        'rgba(52, 152, 219, 0.8)',
                        'rgba(46, 204, 113, 0.8)',
                        'rgba(155, 89, 182, 0.8)',
                        'rgba(241, 196, 15, 0.8)'
                    ],
                    borderColor: [
                        'rgba(52, 152, 219, 1)',
                        'rgba(46, 204, 113, 1)',
                        'rgba(155, 89, 182, 1)',
                        'rgba(241, 196, 15, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₦' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
    <?php endif; ?>
    </div>
</div>
</body>
</html>
