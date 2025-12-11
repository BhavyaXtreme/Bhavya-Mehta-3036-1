<?php
// ==========================================
// app/Models/Candidate.php
// ==========================================
// Handles CRUD operations for candidates.
// Used by both Student and Admin controllers.
// ==========================================

require_once __DIR__ . '/Database.php';

class Candidate {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Get all candidates with vote count
    public function all() {
        $stmt = $this->pdo->query("
            SELECT c.*, 
                   (SELECT COUNT(*) FROM votes v WHERE v.candidate_id = c.id) AS votes 
            FROM candidates c 
            ORDER BY c.id
        ");
        return $stmt->fetchAll();
    }

    // Get single candidate
    public function get($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM candidates WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Add new candidate
    public function create($name, $description = null, $photo = null) {
        $stmt = $this->pdo->prepare("INSERT INTO candidates (name, description, photo) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $description, $photo]);
    }

    // Delete candidate
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM candidates WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
