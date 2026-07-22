<?php
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

start_secure_session();
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    json_response(['success' => false, 'message' => 'Admin unauthorized.'], 401);
}
