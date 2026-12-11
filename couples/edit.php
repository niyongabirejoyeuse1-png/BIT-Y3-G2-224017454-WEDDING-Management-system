<?php
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('A valid couple ID is required.');
}

$stmt = $pdo->prepare('SELECT couple_id, groom_name, bride_name, wedding_date, budget FROM couples WHERE couple_id = ?');
$stmt->execute([$id]);
$couple = $stmt->fetch();
if (!$couple) {
    http_response_code(404);
    exit('Couple not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update = $pdo->prepare(
        'UPDATE couples
         SET groom_name = ?, bride_name = ?, wedding_date = ?, budget = ?
         WHERE couple_id = ?'
    );
    $update->execute([
        $_POST['groom_name'],
        $_POST['bride_name'],
        $_POST['wedding_date'],
        $_POST['budget'],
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
    <title>Edit Couple</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="form-card">
        <h1>Edit Couple</h1>
        <form method="POST">
            <label for="groom_name">Groom Name</label>
            <input id="groom_name" type="text" name="groom_name" maxlength="100"
                   value="<?= htmlspecialchars($couple['groom_name'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="bride_name">Bride Name</label>
            <input id="bride_name" type="text" name="bride_name" maxlength="100"
                   value="<?= htmlspecialchars($couple['bride_name'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="wedding_date">Wedding Date</label>
            <input id="wedding_date" type="date" name="wedding_date"
                   value="<?= htmlspecialchars($couple['wedding_date'], ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="budget">Budget</label>
            <input id="budget" type="number" name="budget" step="0.01" min="0"
                   value="<?= htmlspecialchars($couple['budget'], ENT_QUOTES, 'UTF-8') ?>" required>

            <div class="form-actions">
                <button type="submit" class="button">Save Changes</button>
                <a class="button button-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>
