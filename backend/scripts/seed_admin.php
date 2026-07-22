<?php
require_once __DIR__ . '/../lib/db.php';

$db = db_connect();

$adminEmail = 'gharride@gmail.com';
$adminPassword = 'gharride@123';

// lookup admin role
$roleStmt = $db->prepare('SELECT role_id FROM roles WHERE role_name = "admin" LIMIT 1');
$roleStmt->execute();
$role = $roleStmt->fetch();
if (!$role) {
    echo "Admin role not found. Run schema.sql first.\n";
    exit(1);
}

// check if user exists
$check = $db->prepare('SELECT user_id FROM users WHERE email = :email');
$check->execute(['email' => $adminEmail]);
if ($check->fetch()) {
    echo "Admin user already exists.\n";
    exit(0);
}

$hash = password_hash($adminPassword, PASSWORD_DEFAULT);
$insert = $db->prepare('INSERT INTO users (role_id, first_name, last_name, email, phone, city, password_hash) VALUES (:role, :fn, :ln, :email, :phone, :city, :hash)');
$insert->execute([
    'role' => $role['role_id'],
    'fn' => 'Admin',
    'ln' => 'User',
    'email' => $adminEmail,
    'phone' => '+91-0000000000',
    'city' => 'India',
    'hash' => $hash,
]);

echo "Admin user created.\n";
