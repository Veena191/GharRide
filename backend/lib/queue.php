<?php
// Nested FIFO queue: FIFO across groups, and FIFO within each group.

function queue_get_group_id(PDO $db, $queueName, $groupKey) {
    $stmt = $db->prepare('SELECT group_id FROM queue_groups WHERE queue_name = :queue AND group_key = :gkey');
    $stmt->execute(['queue' => $queueName, 'gkey' => $groupKey]);
    $row = $stmt->fetch();
    if ($row) {
        return (int) $row['group_id'];
    }

    $insert = $db->prepare('INSERT INTO queue_groups (queue_name, group_key) VALUES (:queue, :gkey)');
    $insert->execute(['queue' => $queueName, 'gkey' => $groupKey]);
    return (int) $db->lastInsertId();
}

function queue_enqueue(PDO $db, $queueName, $groupKey, array $payload) {
    $db->beginTransaction();
    $groupId = queue_get_group_id($db, $queueName, $groupKey);
    $stmt = $db->prepare('INSERT INTO queue_items (group_id, payload_json) VALUES (:gid, :payload)');
    $stmt->execute([
        'gid' => $groupId,
        'payload' => json_encode($payload),
    ]);
    $db->commit();
}

function queue_dequeue(PDO $db, $queueName) {
    // Pick oldest group and oldest item in that group
    $groupStmt = $db->prepare('SELECT group_id FROM queue_groups WHERE queue_name = :queue ORDER BY created_at ASC LIMIT 1');
    $groupStmt->execute(['queue' => $queueName]);
    $group = $groupStmt->fetch();
    if (!$group) {
        return null;
    }

    $itemStmt = $db->prepare('SELECT * FROM queue_items WHERE group_id = :gid AND status = "pending" ORDER BY created_at ASC LIMIT 1');
    $itemStmt->execute(['gid' => $group['group_id']]);
    $item = $itemStmt->fetch();
    if (!$item) {
        return null;
    }

    $update = $db->prepare('UPDATE queue_items SET status = "processing", processed_at = NOW() WHERE item_id = :id');
    $update->execute(['id' => $item['item_id']]);
    $item['payload'] = json_decode($item['payload_json'], true);
    return $item;
}
