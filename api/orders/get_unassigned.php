<?php
require_once '../../config/database.php';

$db = Database::connect();

$data = $db->query("SELECT * FROM orders WHERE status='NEW'");

echo json_encode($data->fetchAll(PDO::FETCH_ASSOC));
