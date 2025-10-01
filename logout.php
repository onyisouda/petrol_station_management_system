<?php
session_start();

// Audit log: logout (best-effort)
try {
    if (isset($_SESSION['user_id'])) {
        require_once 'includes/db.php';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, username, role, action, ip_address, user_agent) VALUES (?, ?, ?, 'logout', ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $_SESSION['username'] ?? '', $_SESSION['role'] ?? '', $ip, $ua]);
    }
} catch (Throwable $e) {
    // ignore audit failures
}

// Destroy all session data
session_destroy();

// Redirect to login page
header('Location: index.php');
exit();
?>
