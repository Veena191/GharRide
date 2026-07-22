<?php
require_once __DIR__ . '/../lib/response.php';

$config = require __DIR__ . '/../config/config.php';
$razorpay = $config['razorpay'] ?? [];
$keySecret = trim((string) ($razorpay['key_secret'] ?? ''));

if ($keySecret === '') {
    json_response(['success' => false, 'message' => 'Payment gateway is not configured.'], 500);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true) ?: [];
$orderId = trim((string) ($data['razorpay_order_id'] ?? ''));
$paymentId = trim((string) ($data['razorpay_payment_id'] ?? ''));
$signature = trim((string) ($data['razorpay_signature'] ?? ''));

if ($orderId === '' || $paymentId === '' || $signature === '') {
    json_response(['success' => false, 'message' => 'Missing payment verification details.'], 422);
}

$payload = $orderId . '|' . $paymentId;
$expected = hash_hmac('sha256', $payload, $keySecret);

if (!hash_equals($expected, $signature)) {
    json_response(['success' => false, 'message' => 'Payment verification failed.'], 400);
}

json_response(['success' => true]);
