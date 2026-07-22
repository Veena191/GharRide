<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';

$db = db_connect();
$data = $_POST;
if (empty($data)) {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true) ?: [];
}

$userId = $data['user_id'] ?? null;
$emailType = $data['email_type'] ?? 'generic';
$toEmail = $data['to_email'] ?? '';
$subject = $data['subject'] ?? '';
$status = $data['status'] ?? 'sent';
$error = $data['error_message'] ?? null;

$stmt = $db->prepare('INSERT INTO email_logs (user_id, email_type, to_email, subject, status, error_message) VALUES (:uid, :etype, :to, :subject, :status, :error)');
$stmt->execute([
    'uid' => $userId,
    'etype' => $emailType,
    'to' => $toEmail,
    'subject' => $subject,
    'status' => $status,
    'error' => $error,
]);

json_response(['success' => true]);
