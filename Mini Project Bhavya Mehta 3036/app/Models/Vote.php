<?php
// ==========================================
// app/Models/Vote.php
// ==========================================
// Handles all vote-related database actions.
// Prevents double voting via UNIQUE constraint.
// ==========================================

require_once __DIR__ . '/Database.php';

class Vote
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Check if a student already voted
    public function hasVoted($student_id)
    {
        $stmt = $this->pdo->prepare("SELECT id FROM votes WHERE student_id = ? LIMIT 1");
        $stmt->execute([$student_id]);
        return (bool)$stmt->fetch();
    }

    // Cast a vote (one per student)
    public function cast($student_id, $candidate_id)
    {
        $stmt = $this->pdo->prepare("INSERT INTO votes (student_id, candidate_id) VALUES (?, ?)");
        return $stmt->execute([$student_id, $candidate_id]);
    }

    // Get vote counts per candidate
    public function counts()
    {
        $stmt = $this->pdo->query("
            SELECT c.id, c.name, COUNT(v.id) AS votes
            FROM candidates c
            LEFT JOIN votes v ON v.candidate_id = c.id
            GROUP BY c.id
            ORDER BY votes DESC
        ");
        return $stmt->fetchAll();
    }

    // Reset all votes (delete all vote records)
    public function resetAllVotes()
    {
        $stmt = $this->pdo->prepare("DELETE FROM votes");
        return $stmt->execute();
    }
}
