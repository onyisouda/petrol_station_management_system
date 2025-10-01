<?php
require_once 'includes/auth.php';
require_login();

// Only allow admins and supervisors to access this page
if (!in_array($_SESSION['role'] ?? '', ['admin', 'supervisor'])) {
    header('Location: dashboard.php');
    exit();
}

require_once 'includes/db.php';

// Fetch recent audit logs
$logs = [];
try {
    $stmt = $pdo->query("SELECT id, timestamp, username, role, action, ip_address, user_agent FROM audit_logs ORDER BY timestamp DESC LIMIT 200");
    $logs = $stmt->fetchAll();
} catch (Throwable $e) {
    $logs = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Audit Logs</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="content">
        <h2>Audit Logs</h2>
        <p>Showing recent login and logout activities.</p>
        <table>
            <tr>
                <th>Date/Time</th>
                <th>User</th>
                <th>Role</th>
                <th>Action</th>
                <th>IP</th>
                <th>User Agent</th>
            </tr>
            <?php if (empty($logs)): ?>
                <tr><td colspan="6">No audit records found.</td></tr>
            <?php else: ?>
                <?php foreach ($logs as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['timestamp']); ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                    <td><?php echo htmlspecialchars($row['action']); ?></td>
                    <td><?php echo htmlspecialchars($row['ip_address']); ?></td>
                    <td><?php echo htmlspecialchars($row['user_agent']); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>
</body>
</html> 