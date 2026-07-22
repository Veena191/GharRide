<?php
require_once __DIR__ . '/../lib/response.php';

$config = require __DIR__ . '/../config/config.php';
$razorpay = $config['razorpay'] ?? [];
$keyId = trim((string) ($razorpay['key_id'] ?? ''));
$keySecret = trim((string) ($razorpay['key_secret'] ?? ''));
$currency = trim((string) ($razorpay['currency'] ?? 'INR'));

if ($keyId === '' || $keySecret === '') {
    json_response(['success' => false, 'message' => 'Payment gateway is not configured.'], 500);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true) ?: [];
$amount = (int) ($data['amount'] ?? 0);
$receipt = trim((string) ($data['receipt'] ?? ''));
$notes = $data['notes'] ?? [];

if ($amount <= 0) {
    json_response(['success' => false, 'message' => 'Invalid amount.'], 422);
}

if ($receipt === '') {
    $receipt = 'ghr_' . time();
}

$payload = [
    'amount' => $amount,
    'currency' => $currency,
    'receipt' => $receipt,
    'payment_capture' => 1,
    'notes' => is_array($notes) ? $notes : [],
];

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
    CURLOPT_USERPWD => $keyId . ':' . $keySecret,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_TIMEOUT => 20,
]);

$response = curl_exec($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($response === false || $httpCode >= 400) {
    $message = $curlError ?: 'Unable to create Razorpay order.';
    json_response(['success' => false, 'message' => $message], 500);
}

$result = json_decode($response, true) ?: [];
if (empty($result['id'])) {
    json_response(['success' => false, 'message' => 'Invalid order response.'], 500);
}

json_response([
    'success' => true,
    'key_id' => $keyId,
    'order_id' => $result['id'],
    'amount' => $result['amount'],
    'currency' => $result['currency'],
]);
