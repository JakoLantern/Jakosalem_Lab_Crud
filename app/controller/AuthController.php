<?php

class AuthController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function showLogin() {
        $title = 'Login';
        $content = __DIR__ . '/../view/auth/login.php';
        require __DIR__ . '/../view/layout.php';
    }

    public function showRegister() {
        $title = 'Register';
        $content = __DIR__ . '/../view/auth/register.php';
        require __DIR__ . '/../view/layout.php';
    }

    public function login($email, $password) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM students WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['student_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                return true;
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function register($username, $email, $password) {
        $username = trim($username);
        $email = trim($email);
        $password = trim($password);
        if (empty($username) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required.'];
        }
        try {
            // Check if email or username already exists
            $stmt = $this->pdo->prepare("SELECT id FROM students WHERE email = ? OR username = ?");
            $stmt->execute([$email, $username]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'Email or username already exists.'];
            }
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("INSERT INTO students (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword]);
            return ['success' => true, 'message' => 'Successfully registered!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Registration failed. Please try again.'];
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }

    public function isLoggedIn() {
        return isset($_SESSION['student_id']);
    }
}
