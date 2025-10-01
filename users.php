<?php
require_once 'includes/auth.php';
require_login();

// Only allow admins to access this page
if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

require_once 'includes/db.php';

// Add new user
if (isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if ($username && $password && in_array($role, ['admin', 'staff', 'supervisor', 'cashier', 'attendant'])) {
        // Check if username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if (!$stmt->fetch()) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hashed_password, $role]);
            $success = "User added successfully!";
        } else {
            $error = "Username already exists!";
        }
    } else {
        $error = "Please fill all fields correctly!";
    }
}

// Update user
if (isset($_POST['update_user'])) {
    $id = intval($_POST['id']);
    $role = $_POST['role'];
    
    if ($id && in_array($role, ['admin', 'staff', 'supervisor', 'cashier', 'attendant'])) {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $id]);
        $success = "User updated successfully!";
    }
}

// Delete user
if (isset($_POST['delete_user'])) {
    $id = intval($_POST['id']);
    
    // Prevent deleting yourself
    if ($id == $_SESSION['user_id']) {
        $error = "You cannot delete your own account!";
    } elseif ($id) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $success = "User deleted successfully!";
    }
}

// Fetch all users
$users = $pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="content">
        <h2>User Management</h2>
        
        <?php if (!empty($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="login-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <h3>Add New User</h3>
        <form method="post" class="fuel-form">
            <label>Username:</label>
            <input type="text" name="username" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <label>Role:</label>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="attendant">Attendant</option>
                <option value="cashier">Cashier</option>
                <option value="supervisor">Supervisor</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="add_user">Add User</button>
        </form>

        <h3>Existing Users</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($users as $user): ?>
            <tr>
                <form method="post">
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td>
                        <select name="role" <?php echo ($user['id'] == $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                            <option value="attendant" <?php echo $user['role'] == 'attendant' ? 'selected' : ''; ?>>Attendant</option>
                            <option value="cashier" <?php echo $user['role'] == 'cashier' ? 'selected' : ''; ?>>Cashier</option>
                            <option value="supervisor" <?php echo $user['role'] == 'supervisor' ? 'selected' : ''; ?>>Supervisor</option>
                            <option value="staff" <?php echo $user['role'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </td>
                    <td>
                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <button type="submit" name="update_user" style="margin-right: 5px;">Update</button>
                            <button type="submit" name="delete_user" onclick="return confirm('Are you sure you want to delete this user?')" style="background: #e74c3c;">Delete</button>
                        <?php else: ?>
                            <span style="color: #7f8c8d;">Current User</span>
                        <?php endif; ?>
                    </td>
                </form>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>
