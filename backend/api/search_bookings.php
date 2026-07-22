<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth('owner');
$db = db_connect();

$q = trim($_GET['q'] ?? '');

$sql = 'SELECT b.booking_id, u.first_name, u.last_name, l.title, b.check_in, b.check_out, b.status, b.total_amount FROM bookings b JOIN users u ON b.customer_id = u.user_id JOIN listings l ON b.listing_id = l.listing_id WHERE l.owner_id = :owner';
$params = ['owner' => $_SESSION['user_id']];
if ($q !== '') {
    $sql .= ' AND (u.first_name LIKE :q OR u.last_name LIKE :q OR l.title LIKE :q)';
    $params['q'] = '%' . $q . '%';
}
$sql .= ' ORDER BY b.created_at DESC LIMIT 50';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

json_response(['success' => true, 'results' => $results]);
