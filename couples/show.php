<?php
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('A valid couple ID is required.');
}

$stmt = $pdo->prepare(
    'SELECT couple_id, groom_name, bride_name, wedding_date, budget
     FROM couples WHERE couple_id = ?'
);
$stmt->execute([$id]);
$couple = $stmt->fetch();

if (!$couple) {
    http_response_code(404);
    exit('Couple not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Couple Details</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="detail-card">
        <div class="page-heading">
            <h1>Couple Details</h1>
            <a class="button button-secondary" href="index.php">Back to Couples</a>
        </div>
        <dl class="detail-list">
            <div><dt>Couple ID</dt><dd><?= (int)$couple['couple_id'] ?></dd></div>
            <div><dt>Groom</dt><dd><?= htmlspecialchars($couple['groom_name'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Bride</dt><dd><?= htmlspecialchars($couple['bride_name'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Wedding Date</dt><dd><?= htmlspecialchars($couple['wedding_date'], ENT_QUOTES, 'UTF-8') ?></dd></div>
            <div><dt>Budget</dt><dd><?= htmlspecialchars($couple['budget'], ENT_QUOTES, 'UTF-8') ?></dd></div>
        </dl>
        <div class="form-actions">
            <a class="button" href="edit.php?id=<?= (int)$couple['couple_id'] ?>">Edit Couple</a>
        </div>
    </section>
</main>
</body>
</html>
