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

    $email = strtolower(trim($data['email'] ?? ''));
    $password = $data['password'] ?? '';

    if (!$email || !$password) {
        json_response(['success' => false, 'message' => 'Email and password are required.'], 422);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        json_response(['success' => false, 'message' => 'Invalid email address.'], 422);
    }

    $stmt = $db->prepare('SELECT u.user_id, u.password_hash, r.role_name FROM users u JOIN roles r ON u.role_id = r.role_id WHERE u.email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password_hash'])) {
        json_response(['success' => false, 'message' => 'Invalid credentials.'], 401);
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['role'] = $user['role_name'];
    $_SESSION['email'] = $email;

    $insertSession = $db->prepare('INSERT INTO user_sessions (session_id, user_id, ip_address, user_agent, last_seen, expires_at) VALUES (:sid, :uid, :ip, :ua, NOW(), DATE_ADD(NOW(), INTERVAL 30 MINUTE))');
    $insertSession->execute([
        'sid' => session_id(),
        'uid' => $user['user_id'],
        'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        'ua' => $_SERVER['HTTP_USER_AGENT'] ?? null,
    ]);

    try {
        $body = '<p>Hi,</p><p>We noticed a sign-in to your GharRide account. If this was you, you can safely ignore this message. If you did not sign in, please reset your password immediately or contact support.</p>';
        $emailBody = render_email_template('GharRide login confirmation', $body);
        $res = send_email($email, 'GharRide login confirmation', $emailBody);
        if (!empty($res['success']) === false) {
            error_log('[mail][login] failed to send to ' . $email . ' error: ' . ($res['error'] ?? ''));
        }
    } catch (Throwable $e) {
        error_log('[mail][login] ' . $e->getMessage());
    }

    @ob_end_clean();

    $role = $user['role_name'];
    json_response([
        'success' => true,
        'message' => 'Login successful.',
        'role' => $role,
        'redirect' => $role === 'owner' ? 'owner/index.php' : ($role === 'customer' ? 'customer/index.php' : 'admin/index.php'),
    ]);
} catch (Throwable $ex) {
    @ob_end_clean();
    error_log('[auth_login] ' . $ex->getMessage());
    json_response(['success' => false, 'message' => 'Server error. Please try again.'], 500);
}
