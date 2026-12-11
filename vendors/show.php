<?php
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('A valid vendor ID is required.');
}

$stmt = $pdo->prepare(
    'SELECT vendor_id, name, service_type, price, contact_email
     FROM vendors WHERE vendor_id = ?'
);
$stmt->execute([$id]);
$vendor = $stmt->fetch();

if (!$vendor) {
    http_response_code(404);
    exit('Vendor not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Details</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="detail-card">
        <div class="page-heading">
            <h1>Vendor Details</h1>
            <a class="button button-secondary" href="index.php">Back to Vendors</a>
        </div>
        <dl class="detail-list">
            <div><dt>Vendor ID</dt><dd><?= (int)$vendor['vendor_id'] ?></dd></div>
            <div><dt>Name</dt><dd><?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Service</dt><dd><?= htmlspecialchars($vendor['service_type'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Price</dt><dd><?= htmlspecialchars($vendor['price'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Email</dt><dd><?= htmlspecialchars($vendor['contact_email'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        </dl>
        <div class="form-actions">
            <a class="button" href="edit.php?id=<?= (int)$vendor['vendor_id'] ?>">Edit Vendor</a>
        </div>
    </section>
</main>
</body>
</html>
