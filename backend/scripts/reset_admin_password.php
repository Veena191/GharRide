<?php
// CLI utility to create or reset the admin user password.
// Usage: php reset_admin_password.php [email] [password]

if (php_sapi_name() !== 'cli') {
    echo "This script must be run from the command line for safety.\n";
    exit(1);
}

require_once __DIR__ . '/../lib/db.php';

$email = $argv[1] ?? 'gharride@gmail.com';
$password = $argv[2] ?? 'gharride@123';

$db = db_connect();
try {
    $db->beginTransaction();

    // Ensure admin role exists
    $roleStmt = $db->prepare("SELECT role_id FROM roles WHERE role_name = 'admin' LIMIT 1");
    $roleStmt->execute();
    $role = $roleStmt->fetch(PDO::FETCH_ASSOC);
    if (!$role) {
        $insRole = $db->prepare("INSERT INTO roles (role_name) VALUES ('admin')");
        $insRole->execute();
        $roleId = $db->lastInsertId();
        echo "Inserted admin role (id: $roleId)\n";
    } else {
        $roleId = $role['role_id'];
        echo "Found admin role (id: $roleId)\n";
    }

    // Create or update admin user
    $check = $db->prepare('SELECT user_id FROM users WHERE email = :email LIMIT 1');
    $check->execute(['email' => $email]);
    $user = $check->fetch(PDO::FETCH_ASSOC);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    if ($user) {
        $upd = $db->prepare('UPDATE users SET password_hash = :hash, role_id = :role WHERE user_id = :id');
        $upd->execute(['hash' => $hash, 'role' => $roleId, 'id' => $user['user_id']]);
        echo "Updated password for user_id={$user['user_id']}\n";
    } else {
        $ins = $db->prepare('INSERT INTO users (role_id, first_name, last_name, email, phone, city, password_hash) VALUES (:role, :fn, :ln, :email, :phone, :city, :hash)');
        $ins->execute([
            'role' => $roleId,
            'fn' => 'Admin',
            'ln' => 'User',
            'email' => $email,
            'phone' => '+91-0000000000',
            'city' => 'India',
            'hash' => $hash,
        ]);
        echo "Inserted admin user (email={$email})\n";
    }

    $db->commit();
    echo "Done. Login with: {$email} / {$password}\n";
} catch (Exception $e) {
    $db->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
