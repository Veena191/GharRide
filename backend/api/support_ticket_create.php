<?php
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/response.php';
require_once __DIR__ . '/../lib/session.php';

require_auth();
$db = db_connect();

// Simple support storage table creation can be added later
json_response(['success' => true, 'message' => 'Support ticket received.']);
