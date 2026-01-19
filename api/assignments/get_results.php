<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../config/database.php';

echo "PHP file loaded successfully<br>";

$db = Database::connect();

echo "Database connected successfully<br>";

$date = $_GET['date'] ?? date('Y-m-d');

$stmt = $db->prepare("
    SELECT 
        assignment_id,
        order_id,
        courier_id,
        status,
        assignment_date
    FROM order_assignments
    WHERE DATE(assignment_date) = ?
");

$stmt->execute([$date]);

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($result);
echo "</pre>";
