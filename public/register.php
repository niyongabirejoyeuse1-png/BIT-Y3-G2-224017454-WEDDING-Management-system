<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$auth = new AuthController($pdo);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCSRFToken($_POST['csrf_token'] ?? '');

    $result = $auth->register($_POST);

    if ($result['success']) {

        setFlash($result['message'], 'success');

        redirect(BASE_URL . 'login.php');

    } else {

        $error = $result['message'];

    }
}

require_once __DIR__ . '/../views/auth/register.php';

?>