<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Fetch user from DB
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Login success
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Audit log: login
        try {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, username, role, action, ip_address, user_agent) VALUES (?, ?, ?, 'login', ?, ?)");
            $stmt->execute([$user['id'], $user['username'], $user['role'], $ip, $ua]);
        } catch (Throwable $e) {
            // swallow errors to not block login
        }

        header('Location: dashboard.php');
        exit();
    } else {
        // Login failed
        header('Location: index.php?error=Invalid+username+or+password');
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>
