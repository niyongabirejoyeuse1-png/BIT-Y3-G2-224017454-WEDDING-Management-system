<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Login</h2>
        <p>Sign in to your Online Wedding Planning System account</p>

        <?php if (!empty($error)): ?>
            <div class="error-message">
                <?= clean($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>login.php">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= clean(generateCSRFToken()) ?>"
            >

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= clean($_POST['email'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="auth-link">
            Don't have an account?
            <a href="<?= BASE_URL ?>register.php">Register</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
