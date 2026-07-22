<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';
require_once __DIR__ . '/../lib/mail.php';

ob_start();
try {
    start_secure_session();
    $db = db_connect();

    $data = $_POST;
    if (empty($data)) {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true) ?: [];
    }

    $first = trim($data['first_name'] ?? '');
    $last = trim($data['last_name'] ?? '');
    $email = strtolower(trim($data['email'] ?? ''));
    $phone = trim($data['phone'] ?? '');
    $city = trim($data['city'] ?? '');
    $role = trim($data['role'] ?? '');
    $password = $data['password'] ?? '';

    if (!$first || !$last || !$email || !$phone || !$role || !$password) {
        json_response(['success' => false, 'message' => 'All fields are required.'], 422);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_response(['success' => false, 'message' => 'Invalid email address.'], 422);
    }

    if (!in_array($role, ['customer', 'owner'], true)) {
        json_response(['success' => false, 'message' => 'Invalid role.'], 422);
    }

    if (strlen($password) < 8 || !preg_match('/[0-9]/', $password)) {
        json_response(['success' => false, 'message' => 'Password must be at least 8 characters and include a number.'], 422);
    }

    $digits = preg_replace('/\D+/', '', $phone);
    if (strlen($digits) < 7) {
        json_response(['success' => false, 'message' => 'Invalid phone number.'], 422);
    }

    $check = $db->prepare('SELECT user_id FROM users WHERE email = :email');
    $check->execute(['email' => $email]);
    if ($check->fetch()) {
        json_response(['success' => false, 'message' => 'Email already registered.'], 409);
    }

    $roleStmt = $db->prepare('SELECT role_id FROM roles WHERE role_name = :role LIMIT 1');
    $roleStmt->execute(['role' => $role]);
    $roleRow = $roleStmt->fetch();
    if (!$roleRow) {
        $insertRole = $db->prepare('INSERT INTO roles (role_name) VALUES (:role)');
        $insertRole->execute(['role' => $role]);
        $roleStmt->execute(['role' => $role]);
        $roleRow = $roleStmt->fetch();
    }
    if (!$roleRow) {
        json_response(['success' => false, 'message' => 'Role not found. Please contact support.'], 500);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $db->prepare('INSERT INTO users (role_id, first_name, last_name, email, phone, city, password_hash) VALUES (:role_id, :first, :last, :email, :phone, :city, :hash)');
    $insert->execute([
        'role_id' => $roleRow['role_id'],
        'first' => $first,
        'last' => $last,
        'email' => $email,
        'phone' => $phone,
        'city' => $city,
        'hash' => $hash,
    ]);

    $userId = (int) $db->lastInsertId();
    $_SESSION['user_id'] = $userId;
    $_SESSION['role'] = $role;
    $_SESSION['email'] = $email;

    try {
        $body = '<p>Hi ' . htmlspecialchars($first, ENT_QUOTES, 'UTF-8') . ',</p>'
            . '<p>Welcome to GharRide — your account has been created successfully. You can now book trips, manage listings, and access your dashboard.</p>'
            . '<p style="margin-top:12px">If you need help, reply to this email or visit our support page.</p>';
        $emailBody = render_email_template('Welcome to GharRide', $body);
        $res = send_email($email, 'Welcome to GharRide', $emailBody);
        if (!empty($res['success']) === false) {
            error_log('[mail][signup] failed to send to ' . $email . ' error: ' . ($res['error'] ?? '')); 
        }
    } catch (Throwable $e) {
        error_log('[mail][signup] ' . $e->getMessage());
    }

    @ob_end_clean();

    json_response([
        'success' => true,
        'message' => 'Signup successful.',
        'role' => $role,
        'redirect' => $role === 'owner' ? 'owner/index.php' : 'customer/index.php',
    ]);
} catch (Throwable $ex) {
    @ob_end_clean();
    error_log('[auth_signup] ' . $ex->getMessage());
    json_response(['success' => false, 'message' => 'Server error. Please try again.'], 500);
}
