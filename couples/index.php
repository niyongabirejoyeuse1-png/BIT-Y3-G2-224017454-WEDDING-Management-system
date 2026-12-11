<?php
require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT couple_id, groom_name, bride_name, wedding_date, budget FROM couples ORDER BY wedding_date');
$couples = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Couples</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <div class="page-heading">
        <h1>Couples</h1>
        <a class="button" href="create.php">Add Couple</a>
    </div>

    <?php if ($couples): ?>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Groom</th>
                        <th>Bride</th>
                        <th>Wedding Date</th>
                        <th>Budget</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($couples as $couple): ?>
                        <tr>
                            <td><?= (int)$couple['couple_id'] ?></td>
                            <td><?= htmlspecialchars($couple['groom_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($couple['bride_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($couple['wedding_date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($couple['budget'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="table-actions">
                                <a href="show.php?id=<?= (int)$couple['couple_id'] ?>">View</a>
                                <a href="edit.php?id=<?= (int)$couple['couple_id'] ?>">Edit</a>
                                <a class="action-danger" href="delete.php?id=<?= (int)$couple['couple_id'] ?>"
                                   onclick="return confirm('Delete this couple?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p>No couples have been added yet.</p>
            <a class="button" href="create.php">Add the first couple</a>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
