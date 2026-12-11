<?php
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('A valid booking ID is required.');
}

$bookingQuery = $pdo->prepare('SELECT * FROM bookings WHERE booking_id = ?');
$bookingQuery->execute([$id]);
$booking = $bookingQuery->fetch();

if (!$booking) {
    http_response_code(404);
    exit('Booking not found.');
}

$couples = $pdo->query('SELECT couple_id, groom_name, bride_name FROM couples')->fetchAll();
$vendors = $pdo->query('SELECT vendor_id, name FROM vendors')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update = $pdo->prepare(
        'UPDATE bookings
         SET couple_id = ?, vendor_id = ?, booking_date = ?, amount = ?, status = ?
         WHERE booking_id = ?'
    );
    $update->execute([
        $_POST['couple_id'],
        $_POST['vendor_id'],
        $_POST['booking_date'],
        $_POST['amount'],
        $_POST['status'],
        $id
    ]);

    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="form-card">
        <h1>Edit Booking</h1>
        <form method="POST">
            <label for="couple_id">Couple</label>
            <select id="couple_id" name="couple_id" required>
                <?php foreach ($couples as $couple): ?>
                    <option value="<?= (int)$couple['couple_id'] ?>"
                        <?= (int)$booking['couple_id'] === (int)$couple['couple_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($couple['groom_name'] . ' & ' . $couple['bride_name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="vendor_id">Vendor</label>
            <select id="vendor_id" name="vendor_id" required>
                <?php foreach ($vendors as $vendor): ?>
                    <option value="<?= (int)$vendor['vendor_id'] ?>"
                        <?= (int)$booking['vendor_id'] === (int)$vendor['vendor_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="booking_date">Date</label>
            <input id="booking_date" type="date" name="booking_date"
                   value="<?= htmlspecialchars($booking['booking_date'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="amount">Amount</label>
            <input id="amount" type="number" name="amount" step="0.01" min="0"
                   value="<?= htmlspecialchars($booking['amount'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <?php foreach (['pending', 'confirmed', 'cancelled', 'completed'] as $status): ?>
                    <option value="<?= $status ?>"
                        <?= $booking['status'] === $status ? 'selected' : '' ?>>
                        <?= ucfirst($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="form-actions">
                <button type="submit" class="button">Save Changes</button>
                <a class="button button-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>
