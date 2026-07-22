<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

start_secure_session();
$db = db_connect();

$data = $_POST;
if (empty($data)) {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?: [];
}

$email = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

if (!$email || !$password) {
    json_response(['success' => false, 'message' => 'Email and password are required.'], 422);
}

$stmt = $db->prepare('SELECT u.user_id, u.password_hash FROM users u JOIN roles r ON u.role_id = r.role_id WHERE r.role_name = "admin" AND u.email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

// If the admin user is missing, allow a safe local-only auto-create using the known seed credentials.
if (!$user) {
    $remote = $_SERVER['REMOTE_ADDR'] ?? '';
    $isLocal = in_array($remote, ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true);
    $defaultEmail = 'gharride@gmail.com';
    $defaultPass = 'gharride@123';

    if ($isLocal && $email === $defaultEmail && $password === $defaultPass) {
        // ensure admin role exists
        $roleStmt = $db->prepare("SELECT role_id FROM roles WHERE role_name = 'admin' LIMIT 1");
        $roleStmt->execute();
        $role = $roleStmt->fetch();
        if (!$role) {
            $insRole = $db->prepare("INSERT INTO roles (role_name) VALUES ('admin')");
            $insRole->execute();
            $roleId = (int) $db->lastInsertId();
        } else {
            $roleId = (int) $role['role_id'];
        }

        // create admin user with the provided seed password
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insUser = $db->prepare('INSERT INTO users (role_id, first_name, last_name, email, phone, city, password_hash) VALUES (:role, :fn, :ln, :email, :phone, :city, :hash)');
        $insUser->execute([
            'role' => $roleId,
            'fn' => 'Admin',
            'ln' => 'User',
            'email' => $email,
            'phone' => '+91-0000000000',
            'city' => 'India',
            'hash' => $hash
        ]);

        // re-fetch the newly-created user
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        error_log('[admin_login] auto-created admin for email: ' . $email . ' from ' . $remote);
    } else {
        error_log('[admin_login] no admin user found for email: ' . $email);
        json_response(['success' => false, 'message' => 'Invalid admin credentials.'], 401);
    }
}

if (!password_verify($password, $user['password_hash'])) {
    error_log('[admin_login] password verification failed for admin email: ' . $email);
    json_response(['success' => false, 'message' => 'Invalid admin credentials.'], 401);
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['user_id'];
$_SESSION['role'] = 'admin';
$_SESSION['email'] = $email;

json_response(['success' => true, 'message' => 'Admin login successful.', 'redirect' => 'admin/index.php']);
