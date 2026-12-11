<?php
require_once __DIR__ . '/../config/database.php';

$users = $pdo->query(
"SELECT COUNT(*) FROM users"
)->fetchColumn();

$couples = $pdo->query(
"SELECT COUNT(*) FROM couples"
)->fetchColumn();

$vendors = $pdo->query(
"SELECT COUNT(*) FROM vendors"
)->fetchColumn();

$bookings = $pdo->query(
"SELECT COUNT(*) FROM bookings"
)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../public/css/dashboard.css">
</head>
<body>
<header class="dashboard-header">
    <h1>Wedding Management System</h1>
</header>
<main class="dashboard">
    <h2 class="dashboard-title">Overview</h2>
    <section class="cards" aria-label="System statistics">
        <article class="card">
            <p class="card-label">Users</p>
            <h2><?= (int)$users ?></h2>
        </article>
        <article class="card">
            <p class="card-label">Couples</p>
            <h2><?= (int)$couples ?></h2>
        </article>
        <article class="card">
            <p class="card-label">Vendors</p>
            <h2><?= (int)$vendors ?></h2>
        </article>
        <article class="card">
            <p class="card-label">Bookings</p>
            <h2><?= (int)$bookings ?></h2>
        </article>
    </section>
    <nav class="menu" aria-label="Management">
        <a href="../couples/index.php">Manage Couples</a>
        <a href="../vendors/index.php">Manage Vendors</a>
        <a href="../bookings/index.php">Manage Bookings</a>
    </nav>
</main>
</body>
</html>
