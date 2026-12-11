<?php
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO vendors (name, service_type, price, contact_email)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['service_type'],
        $_POST['price'],
        $_POST['contact_email']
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
    <title>Add Vendor</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="form-card">
        <h1>Add Vendor</h1>
        <form method="POST">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" maxlength="150" required>

            <label for="service_type">Service Type</label>
            <input id="service_type" type="text" name="service_type" maxlength="100" required>

            <label for="price">Price</label>
            <input id="price" type="number" name="price" step="0.01" min="0" required>

            <label for="contact_email">Email</label>
            <input id="contact_email" type="email" name="contact_email" maxlength="150" required>

            <div class="form-actions">
                <button type="submit" class="button">Save Vendor</button>
                <a class="button button-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>
