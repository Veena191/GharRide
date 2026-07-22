<?php
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

start_secure_session();
if (empty($_SESSION['user_id'])) {
    json_response(['success' => false, 'message' => 'Not logged in'], 401);
}

json_response([
    'success' => true,
    'user_id' => $_SESSION['user_id'],
    'role' => $_SESSION['role'] ?? null,
    'email' => $_SESSION['email'] ?? null,
]);
