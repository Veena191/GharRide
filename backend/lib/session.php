<?php
function start_secure_session() {
    $config = require __DIR__ . '/../config/config.php';
    $app = $config['app'];

    if (session_status() === PHP_SESSION_NONE) {
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_name($app['session_name']);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    }

    if (time() - $_SESSION['created'] > $app['session_ttl']) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

function require_auth($role = null) {
    start_secure_session();
    if (empty($_SESSION['user_id'])) {
        json_response(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    if ($role && (!isset($_SESSION['role']) || $_SESSION['role'] !== $role)) {
        json_response(['success' => false, 'message' => 'Forbidden'], 403);
    }
}
