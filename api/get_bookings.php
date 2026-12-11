<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$stmt = $pdo->query("
    SELECT b.id,
           b.event_date,
           b.status,
           c.groom_name,
           c.bride_name,
           v.name AS vendor_name
    FROM bookings b
    LEFT JOIN couples c ON b.couple_id = c.id
    LEFT JOIN vendors v ON b.vendor_id = v.id
    ORDER BY b.id DESC
");

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($bookings);