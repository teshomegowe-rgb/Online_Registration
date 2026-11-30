<?php
require_once "database.php";

$full_name = "System Administrator";
$username = "admin";
$password = password_hash("Admin@123", PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT INTO admins (full_name, username, password)
     VALUES (?, ?, ?)"
);

$stmt->execute([$full_name, $username, $password]);

echo "Admin account created successfully!";
?>
