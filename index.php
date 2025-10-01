<?php
// index.php
$error = '';
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Petrol Station Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-container animated-fadein">
        <img src="assets/logo.jpg" alt="Petrol Station Logo" class="login-logo">
        <h2>Login</h2>
        <?php if ($error): ?>
            <div class="login-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="login.php" method="post" autocomplete="off">
            <label>Username:</label>
            <input type="text" name="username" required autofocus>
            <label>Password:</label>
            <input type="password" name="password" id="password" required>
            <label style="display:flex;align-items:center;gap:8px;margin-top:6px;">
                <input type="checkbox" id="togglePassword">
                <span>Show password</span>
            </label>
            <button type="submit">Login</button>
        </form>
    </div>
<script>
(function(){
    var pwd = document.getElementById('password');
    var toggle = document.getElementById('togglePassword');
    if (pwd && toggle) {
        toggle.addEventListener('change', function(){
            pwd.type = this.checked ? 'text' : 'password';
        });
    }
})();
</script>
</body>
</html>