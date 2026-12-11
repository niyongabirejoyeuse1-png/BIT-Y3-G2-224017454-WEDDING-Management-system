<?php

require_once '../config/config.php';
require_once '../includes/functions.php';

?>

<?php require_once '../includes/header.php'; ?>

<?php require_once '../includes/navbar.php'; ?>

<main class="hero">

    <h1>Welcome to Our Wedding Planner</h1>

    <p>
        Plan your dream wedding with us.
        Discover vendors, manage your budget
        and book wedding services easily.
    </p>

    <div class="hero-buttons">

        <a href="<?= BASE_URL ?>register.php">
            Get Started
        </a>

        <a href="<?= BASE_URL ?>login.php">
            Login
        </a>

    </div>

</main>

<?php require_once '../includes/footer.php'; ?>