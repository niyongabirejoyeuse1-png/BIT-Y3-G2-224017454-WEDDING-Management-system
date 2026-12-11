<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Create Your Account</h2>
        <p>Join our Online Wedding Planning System</p>

        <?php if (!empty($error)): ?>
            <div class="error-message">
                <?= clean($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>register.php">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= clean(generateCSRFToken()) ?>"
            >

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= clean($_POST['username'] ?? '') ?>"
                    minlength="3"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= clean($_POST['email'] ?? '') ?>"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    required
                >
            </div>

            <button type="submit">Create Account</button>
        </form>

        <p class="auth-link">
            Already have an account?
            <a href="<?= BASE_URL ?>login.php">Login here</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
