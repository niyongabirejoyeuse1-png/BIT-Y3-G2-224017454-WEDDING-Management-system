<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../models/Couple.php';

$error = '';
$formData = [
    'groom_name' => '',
    'bride_name' => '',
    'wedding_date' => '',
    'budget' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRFToken($_POST['csrf_token'] ?? '');

    foreach ($formData as $field => $value) {
        $formData[$field] = trim((string)($_POST[$field] ?? ''));
    }

    $weddingDate = DateTime::createFromFormat('!Y-m-d', $formData['wedding_date']);
    $dateErrors = DateTime::getLastErrors();
    $validWeddingDate = $weddingDate !== false
        && $weddingDate->format('Y-m-d') === $formData['wedding_date']
        && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0));

    if ($formData['groom_name'] === '' || $formData['bride_name'] === '' || $formData['budget'] === '') {
        $error = 'Please complete all fields.';
    } elseif (strlen($formData['groom_name']) > 100 || strlen($formData['bride_name']) > 100) {
        $error = 'Names must not exceed 100 characters.';
    } elseif (!$validWeddingDate) {
        $error = 'Please enter a valid wedding date.';
    } elseif (!is_numeric($formData['budget']) || (float)$formData['budget'] < 0) {
        $error = 'Please enter a valid budget greater than or equal to zero.';
    } else {
        $couple = new Couple($pdo);

        try {
            $couple->create($formData, (int)$_SESSION['user_id']);
            redirect(APP_URL . 'couples/index.php');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062
                ? 'A couple profile already exists for your account.'
                : 'The couple could not be saved. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Couple</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
<main class="page-container">
    <section class="form-card">
        <h1>Add New Couple</h1>

        <?php if ($error !== ''): ?>
            <div class="form-message form-message-error" role="alert">
                <?= clean($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="create.php">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= clean(generateCSRFToken()) ?>"
            >

            <label for="groom_name">Groom Name</label>
            <input
                type="text"
                id="groom_name"
                name="groom_name"
                maxlength="100"
                value="<?= clean($formData['groom_name']) ?>"
                required
            >

            <label for="bride_name">Bride Name</label>
            <input
                type="text"
                id="bride_name"
                name="bride_name"
                maxlength="100"
                value="<?= clean($formData['bride_name']) ?>"
                required
            >

            <label for="wedding_date">Wedding Date</label>
            <input
                type="date"
                id="wedding_date"
                name="wedding_date"
                value="<?= clean($formData['wedding_date']) ?>"
                required
            >

            <label for="budget">Budget</label>
            <input
                type="number"
                id="budget"
                name="budget"
                step="0.01"
                min="0"
                value="<?= clean($formData['budget']) ?>"
                required
            >

            <div class="form-actions">
                <button type="submit" class="button">Save Couple</button>
                <a class="button button-secondary" href="index.php">Cancel</a>
            </div>
        </form>
    </section>
</main>
</body>
</html>
