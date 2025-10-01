<?php
// Change these values as needed
$username = 'souda';
$password = '12345678'; // Plain password
$role = 'admin';

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Output the SQL statement
echo "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role');";
?>
