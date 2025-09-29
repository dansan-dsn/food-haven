<?php
require_once 'db.php';

class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Create a new user (with hashed password)
    public function create($full_name, $email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (email, full_name, password) VALUES (:email, :full_name, :password)");
        return $stmt->execute(['email' => $email, 'full_name' => $full_name, 'password' => $hash]);
    }

    // Verify login credentials
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            return true;
        }
        return false;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function logout() {
        session_unset();
        session_destroy();
    }
}
?>