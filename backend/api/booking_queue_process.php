<?php
// Example processor for booking queue (nested FIFO)
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/queue.php';

$db = db_connect();
$item = queue_dequeue($db, 'booking');
if (!$item) {
    json_response(['success' => true, 'message' => 'Queue empty.']);
}

json_response([
    'success' => true,
    'item_id' => $item['item_id'],
    'payload' => $item['payload'],
]);
