<?php
// ==========================================
// app/Controllers/StudentController.php
// ==========================================
// Controls the student dashboard and voting logic.
// Ensures each student can vote only once.
// ==========================================

class StudentController {
    private $pdo;
    private $config;

    public function __construct($pdo, $config) {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    // -----------------------------
    // Access control
    // -----------------------------
    private function ensureStudent() {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Please login as a student.'];
            header('Location: ?route=login');
            exit;
        }
    }

    // -----------------------------
    // Student Dashboard (GET)
    // -----------------------------
    public function dashboard() {
        $this->ensureStudent();

        $candidateModel = new Candidate($this->pdo);
        $voteModel = new Vote($this->pdo);

        $candidates = $candidateModel->all();
        $hasVoted = $voteModel->hasVoted($_SESSION['user_id']);

        require __DIR__ . '/../Views/student/dashboard.php';
    }

    // -----------------------------
    // Handle vote submission (POST)
    // -----------------------------
    public function vote() {
        $this->ensureStudent();

        $candidate_id = (int)($_POST['candidate_id'] ?? 0);

        if (!$candidate_id) {
            $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Please select a candidate before voting.'];
            header('Location: ?route=student');
            exit;
        }

        $voteModel = new Vote($this->pdo);

        // Prevent double voting
        if ($voteModel->hasVoted($_SESSION['user_id'])) {
            $_SESSION['flash'] = ['type'=>'info', 'msg'=>'You have already voted!'];
            header('Location: ?route=student');
            exit;
        }

        try {
            $voteModel->cast($_SESSION['user_id'], $candidate_id);
            $_SESSION['flash'] = ['type'=>'success', 'msg'=>'✅ Vote submitted successfully!'];
        } catch (Exception $e) {
            $_SESSION['flash'] = ['type'=>'danger', 'msg'=>'Error submitting vote.'];
        }

        header('Location: ?route=student');
        exit;
    }
}
