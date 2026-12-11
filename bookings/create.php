<?php
require_once __DIR__ . '/../config/database.php';

$couples = $pdo->query("SELECT * FROM couples")->fetchAll();
$vendors = $pdo->query("SELECT * FROM vendors")->fetchAll();

if (isset($_POST['save'])) {
    $stmt = $pdo->prepare(
        "INSERT INTO bookings (couple_id, vendor_id, booking_date, amount, status)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $_POST['couple_id'],
        $_POST['vendor_id'],
        $_POST['booking_date'],
        $_POST['amount'],
        $_POST['status']
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Booking</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="form-card">
        <h1>Create Booking</h1>
        <form method="POST">
            <label for="couple_id">Couple</label>
            <select id="couple_id" name="couple_id" required>
                <?php foreach ($couples as $couple): ?>
                    <option value="<?= (int)$couple['couple_id'] ?>">
                        <?= htmlspecialchars($couple['groom_name'] . ' & ' . $couple['bride_name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="vendor_id">Vendor</label>
            <select id="vendor_id" name="vendor_id" required>
                <?php foreach ($vendors as $vendor): ?>
                    <option value="<?= (int)$vendor['vendor_id'] ?>">
                        <?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="booking_date">Date</label>
            <input id="booking_date" type="date" name="booking_date" required>

            <label for="amount">Amount</label>
            <input id="amount" type="number" name="amount" step="0.01" min="0" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
                <option value="completed">Completed</option>
            </select>

            <div class="form-actions">
                <button type="submit" name="save" class="button">Save Booking</button>
                <a class="button button-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>
