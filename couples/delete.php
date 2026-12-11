<?php

require_once '../config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare(
    "DELETE FROM couples WHERE couple_id = ?"
);

$stmt->execute([$id]);

header("Location: index.php");
exit;