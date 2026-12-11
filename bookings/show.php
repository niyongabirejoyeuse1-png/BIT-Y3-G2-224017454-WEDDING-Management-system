<?php
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('A valid booking ID is required.');
}

$stmt = $pdo->prepare(
    'SELECT b.booking_id, b.booking_date, b.amount, b.status,
            c.groom_name, c.bride_name, v.name AS vendor_name
     FROM bookings b
     INNER JOIN couples c ON b.couple_id = c.couple_id
     INNER JOIN vendors v ON b.vendor_id = v.vendor_id
     WHERE b.booking_id = ?'
);
$stmt->execute([$id]);
$booking = $stmt->fetch();

if (!$booking) {
    http_response_code(404);
    exit('Booking not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="detail-card">
        <div class="page-heading">
            <h1>Booking Details</h1>
            <a class="button button-secondary" href="index.php">Back to Bookings</a>
        </div>
        <dl class="detail-list">
            <div><dt>Booking ID</dt><dd><?= (int)$booking['booking_id'] ?></dd></div>
            <div>
                <dt>Couple</dt>
                <dd><?= htmlspecialchars($booking['groom_name'] . ' & ' . $booking['bride_name'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>
            <div><dt>Vendor</dt><dd><?= htmlspecialchars($booking['vendor_name'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Date</dt><dd><?= htmlspecialchars($booking['booking_date'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Amount</dt><dd><?= htmlspecialchars($booking['amount'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Status</dt><dd><span class="status-badge"><?= htmlspecialchars(ucfirst($booking['status']), ENT_QUOTES, 'UTF-8') ?></span></dd></div>
        </dl>
        <div class="form-actions">
            <a class="button" href="edit.php?id=<?= (int)$booking['booking_id'] ?>">Edit Booking</a>
        </div>
    </section>
</main>
</body>
</html>
