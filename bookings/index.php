<?php
require_once __DIR__ . '/../config/database.php';

$sql = "SELECT
b.booking_id,
c.groom_name,
c.bride_name,
v.name,
b.booking_date,
b.amount,
b.status
FROM bookings b
JOIN couples c ON b.couple_id=c.couple_id
JOIN vendors v ON b.vendor_id=v.vendor_id";

$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bookings</title>
<link rel="stylesheet" href="../public/css/style.css">
</head>
<body>

<main class="page-container">
<div class="page-heading">
    <h1>Bookings</h1>
    <a class="button" href="create.php">Add Booking</a>
</div>
<div class="table-wrapper">
<table class="data-table">
<tr>
<th>ID</th>
<th>Couple</th>
<th>Vendor</th>
<th>Date</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>

<tr>

<td><?= (int)$row['booking_id']; ?></td>

<td>
<?= htmlspecialchars($row['groom_name'] . ' & ' . $row['bride_name'], ENT_QUOTES, 'UTF-8'); ?>
</td>

<td><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></td>

<td><?= htmlspecialchars($row['booking_date'], ENT_QUOTES, 'UTF-8'); ?></td>

<td><?= htmlspecialchars($row['amount'], ENT_QUOTES, 'UTF-8'); ?></td>

<td><?= htmlspecialchars(ucfirst($row['status']), ENT_QUOTES, 'UTF-8'); ?></td>
<td>
    <a href="show.php?id=<?= (int)$row['booking_id']; ?>">View</a>
    <a href="edit.php?id=<?= (int)$row['booking_id']; ?>">Edit</a>
    <a href="delete.php?id=<?= (int)$row['booking_id']; ?>"
       onclick="return confirm('Delete booking?')">Delete</a>
</td>
</tr>

<?php endwhile; ?>

</table>
</div>
</main>

</body>
</html>