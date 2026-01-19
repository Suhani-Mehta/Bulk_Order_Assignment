<?php
require_once '../../config/database.php';

$db = Database::connect();
$db->beginTransaction();

$orders = $db->query("
    SELECT * FROM orders
    WHERE status='NEW'
    LIMIT 500
")->fetchAll(PDO::FETCH_ASSOC);

foreach ($orders as $order) {

    $stmt = $db->prepare("
        SELECT c.courier_id
        FROM couriers c
        JOIN courier_serviceable_locations l
        ON c.courier_id = l.courier_id
        WHERE l.city=? AND l.zone=?
        AND c.current_assigned_count < c.daily_capacity
        LIMIT 1
    ");

    $stmt->execute([
        $order['delivery_city'],
        $order['delivery_zone']
    ]);

    $courier = $stmt->fetch();

    if ($courier) {

        $db->prepare("
            INSERT INTO order_assignments (order_id, courier_id, status)
            VALUES (?, ?, 'SUCCESS')
        ")->execute([$order['order_id'], $courier['courier_id']]);

        $db->prepare("
            UPDATE orders SET status='ASSIGNED'
            WHERE order_id=?
        ")->execute([$order['order_id']]);

        $db->prepare("
            UPDATE couriers
            SET current_assigned_count = current_assigned_count + 1
            WHERE courier_id=?
        ")->execute([$courier['courier_id']]);

    } else {

        $db->prepare("
            UPDATE orders SET status='UNASSIGNED'
            WHERE order_id=?
        ")->execute([$order['order_id']]);
    }
}

$db->commit();

echo json_encode(["message" => "Bulk assignment completed"]);
