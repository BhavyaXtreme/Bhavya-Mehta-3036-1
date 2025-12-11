<?php
// ==========================================
// app/Models/User.php
// ==========================================
// Handles all user-related queries:
// - findByUsername() for login
// - findById() for fetching user info
// ==========================================

require_once __DIR__ . '/Database.php';

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Find user by username (used during login)
    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    // Find user by ID (optional utility)
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
