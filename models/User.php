<?php

class User {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Register a new user
    public function register($username, $email, $password) {

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
                (username, email, password_hash)
                VALUES (:username, :email, :password_hash)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $passwordHash
        ]);
    }

    // Find user by email
    public function findByEmail($email) {

        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch();
    }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare(
            "SELECT user_id FROM users WHERE username = :username"
        );
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }

    public function findById($userId) {
        $stmt = $this->pdo->prepare(
            "SELECT user_id, username, email, role, created_at FROM users WHERE user_id = :user_id"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch();
    }

}

?>