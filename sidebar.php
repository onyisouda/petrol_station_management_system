<?php
// Get current page name for active state
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>

<!-- Mobile Menu Toggle -->
<button class="menu-toggle" onclick="toggleSidebar()">☰</button>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>Petrol Station</h2>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
            📊 Dashboard
        </a>
        <a href="transactions.php" class="<?php echo $current_page == 'transactions' ? 'active' : ''; ?>">
            ⛽ Record Transaction
        </a>
        <?php if (in_array($_SESSION['role'] ?? '', ['admin', 'supervisor'])): ?>
        <a href="fuel.php" class="<?php echo $current_page == 'fuel' ? 'active' : ''; ?>">
            🔋 Fuel Management
        </a>
        <a href="pumps.php" class="<?php echo $current_page == 'pumps' ? 'active' : ''; ?>">
            🚰 Pump Management
        </a>
        <?php endif; ?>
        <?php if (in_array($_SESSION['role'] ?? '', ['admin', 'supervisor'])): ?>
        <a href="reports.php" class="<?php echo $current_page == 'reports' ? 'active' : ''; ?>">
            📈 Sales Reports
        </a>
        <a href="audit.php" class="<?php echo $current_page == 'audit' ? 'active' : ''; ?>">
            🧾 Audit Logs
        </a>
        <?php endif; ?>
        <?php if ($_SESSION['role'] == 'admin'): ?>
        <a href="users.php" class="<?php echo $current_page == 'users' ? 'active' : ''; ?>">
            👥 User Management
        </a>
        <?php endif; ?>
        <a href="logout.php">
            🚪 Logout
        </a>
    </nav>
</div>

<!-- Main Content Wrapper -->
<div class="main-content">
    <!-- Content will be placed here --> 