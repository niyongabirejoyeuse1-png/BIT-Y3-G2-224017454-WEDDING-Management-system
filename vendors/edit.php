<?php
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('A valid vendor ID is required.');
}

$stmt = $pdo->prepare('SELECT * FROM vendors WHERE vendor_id = ?');
$stmt->execute([$id]);
$vendor = $stmt->fetch();
if (!$vendor) {
    http_response_code(404);
    exit('Vendor not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update = $pdo->prepare(
        'UPDATE vendors
         SET name = ?, service_type = ?, price = ?, contact_email = ?
         WHERE vendor_id = ?'
    );
    $update->execute([
        $_POST['name'],
        $_POST['service_type'],
        $_POST['price'],
        $_POST['contact_email'],
        $id
    ]);

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vendor</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="form-card">
        <h1>Edit Vendor</h1>
        <form method="POST">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" maxlength="150"
                   value="<?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="service_type">Service Type</label>
            <input id="service_type" type="text" name="service_type" maxlength="100"
                   value="<?= htmlspecialchars($vendor['service_type'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="price">Price</label>
            <input id="price" type="number" name="price" step="0.01" min="0"
                   value="<?= htmlspecialchars($vendor['price'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="contact_email">Email</label>
            <input id="contact_email" type="email" name="contact_email" maxlength="150"
                   value="<?= htmlspecialchars($vendor['contact_email'], ENT_QUOTES, 'UTF-8') ?>" required>

            <div class="form-actions">
                <button type="submit" class="button">Save Changes</button>
                <a class="button button-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>
