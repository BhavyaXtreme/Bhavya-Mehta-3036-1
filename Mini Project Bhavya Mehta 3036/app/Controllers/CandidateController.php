<?php
// ==========================================
// app/Controllers/CandidateController.php
// ==========================================
// This controller can serve as a helper for 
// listing candidates or extending admin features.
// Currently, it provides a JSON endpoint
// for retrieving all candidates (optional use).
// ==========================================

class CandidateController {
    private $pdo;
    private $config;

    public function __construct($pdo, $config) {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    // -----------------------------
    // Return all candidates as JSON (optional)
    // Example: ?route=candidates/json
    // -----------------------------
    public function listAll() {
        $candidateModel = new Candidate($this->pdo);
        $candidates = $candidateModel->all();

        header('Content-Type: application/json');
        echo json_encode($candidates);
    }
}
