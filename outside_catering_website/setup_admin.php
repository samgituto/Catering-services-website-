<?php
declare(strict_types=1);

require_once 'config/database.php';

$defaultEmail = 'admin@savannafeast.co.ke';
$defaultPassword = 'Admin@123';
$defaultName = 'Website Administrator';

$exists = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
$exists->execute([$defaultEmail]);

if ($exists->fetch()) {
    exit('Admin account already exists. Delete setup_admin.php for security.');
}

$stmt = $pdo->prepare("INSERT INTO admins (full_name, email, password_hash) VALUES (?, ?, ?)");
$stmt->execute([$defaultName, $defaultEmail, password_hash($defaultPassword, PASSWORD_DEFAULT)]);

echo '<h1>Admin account created</h1>';
echo '<p>Email: admin@savannafeast.co.ke</p>';
echo '<p>Password: Admin@123</p>';
echo '<p><strong>Delete setup_admin.php immediately, then change the password in the database or extend the admin module with a password-change page.</strong></p>';
echo '<p><a href="admin/login.php">Open Admin Login</a></p>';
