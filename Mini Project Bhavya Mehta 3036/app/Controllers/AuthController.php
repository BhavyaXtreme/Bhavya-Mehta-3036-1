<?php
// ==========================================
// app/Controllers/AuthController.php
// ==========================================
// Handles login and logout for all users.
// - Uses password_verify() for hashed passwords
// - Redirects based on role (admin/student)
// ==========================================

class AuthController {
    private $pdo;
    private $config;

    public function __construct($pdo, $config) {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    // -----------------------------
    // Show login page
    // -----------------------------
    public function showLogin() {
        // If already logged in, redirect based on role
        if (!empty($_SESSION['role'])) {
            if ($_SESSION['role'] === 'admin') {
                header('Location: ?route=admin');
                exit;
            } else {
                header('Location: ?route=student');
                exit;
            }
        }

        require __DIR__ . '/../Views/auth/login.php';
    }

    // -----------------------------
    // Handle login POST request
    // -----------------------------
    public function login() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$username || !$password) {
            $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Enter both username and password.'];
            header('Location: ?route=login');
            exit;
        }

        $userModel = new User($this->pdo);
        $user = $userModel->findByUsername($username);

        // If user not found or password invalid
        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Invalid username or password'];
            header('Location: ?route=login');
            exit;
        }

        // Store session data
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'] ?? $user['username'];

        // Redirect to proper dashboard
        if ($user['role'] === 'admin') {
            header('Location: ?route=admin');
        } else {
            header('Location: ?route=student');
        }
        exit;
    }

    // -----------------------------
    // Logout user
    // -----------------------------
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ?route=login');
        exit;
    }
}
