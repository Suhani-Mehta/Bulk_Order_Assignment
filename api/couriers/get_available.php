<?php
require_once '../../config/database.php';

$city = $_GET['city'];
$zone = $_GET['zone'];

$db = Database::connect();

$stmt = $db->prepare("
    SELECT c.courier_id, c.name,
    (c.daily_capacity - c.current_assigned_count) AS remaining_capacity
    FROM couriers c
    JOIN courier_serviceable_locations l
    ON c.courier_id = l.courier_id
    WHERE l.city=? AND l.zone=?
    AND c.is_active=1
");

$stmt->execute([$city, $zone]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
