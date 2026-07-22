<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth();
$db = db_connect();

$data = $_POST;
if (empty($data)) {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?: [];
}

$first = trim($data['first_name'] ?? '');
$last = trim($data['last_name'] ?? '');
$phone = trim($data['phone'] ?? '');
$city = trim($data['city'] ?? '');

if (!$first || !$last || !$phone) {
    json_response(['success' => false, 'message' => 'Missing data'], 422);
}

$stmt = $db->prepare('UPDATE users SET first_name = :first, last_name = :last, phone = :phone, city = :city WHERE user_id = :uid');
$stmt->execute([
    'first' => $first,
    'last' => $last,
    'phone' => $phone,
    'city' => $city,
    'uid' => $_SESSION['user_id'],
]);

json_response(['success' => true, 'message' => 'Profile updated.']);
