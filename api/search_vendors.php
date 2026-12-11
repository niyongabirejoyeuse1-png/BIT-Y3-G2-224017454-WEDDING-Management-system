<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

$stmt = $pdo->prepare("
    SELECT *
    FROM vendors
    WHERE name LIKE ?
       OR service LIKE ?
");

$stmt->execute([
    "%$keyword%",
    "%$keyword%"
]);

$vendors = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($vendors);