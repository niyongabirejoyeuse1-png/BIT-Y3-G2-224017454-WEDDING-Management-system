<?php
require_once __DIR__ . '/../config/database.php';

$vendors = $pdo->query('SELECT vendor_id, name, service_type, price, contact_email FROM vendors ORDER BY name')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendors</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <div class="page-heading">
        <h1>Vendors</h1>
        <a class="button" href="create.php">Add Vendor</a>
    </div>

    <?php if ($vendors): ?>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Service</th>
                        <th>Price</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vendors as $vendor): ?>
                        <tr>
                            <td><?= (int)$vendor['vendor_id'] ?></td>
                            <td><?= htmlspecialchars($vendor['name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($vendor['service_type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($vendor['price'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($vendor['contact_email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="table-actions">
                                <a href="show.php?id=<?= (int)$vendor['vendor_id'] ?>">View</a>
                                <a href="edit.php?id=<?= (int)$vendor['vendor_id'] ?>">Edit</a>
                                <a class="action-danger" href="delete.php?id=<?= (int)$vendor['vendor_id'] ?>"
                                   onclick="return confirm('Delete this vendor?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p>No vendors have been added yet.</p>
            <a class="button" href="create.php">Add the first vendor</a>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
