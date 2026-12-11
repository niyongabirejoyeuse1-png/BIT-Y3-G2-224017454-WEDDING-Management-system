<?php

if (!isset($_SESSION['user_id'])) {
    setFlash('Please log in first.', 'error');
    redirect(BASE_URL . 'login.php');
}

?>