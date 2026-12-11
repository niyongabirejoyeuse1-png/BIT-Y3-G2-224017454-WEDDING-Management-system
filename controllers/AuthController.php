<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $user;

    public function __construct(PDO $pdo)
    {
        $this->user = new User($pdo);
    }

    public function register(array $data)
    {
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';

        if ($username === '' || $email === '' || $password === '' || $confirmPassword === '') {
            return ['success' => false, 'message' => 'All fields are required.'];
        }
        if (strlen($username) < 3 || strlen($username) > 100) {
            return ['success' => false, 'message' => 'Username must be 3 to 100 characters.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            return ['success' => false, 'message' => 'Enter a valid email address.'];
        }
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Password must have at least 8 characters.'];
        }
        if ($password !== $confirmPassword) {
            return ['success' => false, 'message' => 'Passwords do not match.'];
        }
        if ($this->user->findByEmail($email)) {
            return ['success' => false, 'message' => 'Email already exists.'];
        }
        if ($this->user->findByUsername($username)) {
            return ['success' => false, 'message' => 'Username already exists.'];
        }

        try {
            $this->user->register($username, $email, $password);
            return ['success' => true, 'message' => 'Registration successful. Please log in.'];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return ['success' => false, 'message' => 'Registration failed. Check that the username and email are unique.'];
        }
    }

    public function login($email, $password)
    {
        $email = trim((string)$email);
        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify((string)$password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Incorrect email or password.'];
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        unset($_SESSION['csrf_token']);

        return ['success' => true, 'message' => 'Login successful.'];
    }

    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
