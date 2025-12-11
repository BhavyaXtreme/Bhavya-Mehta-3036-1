<?php
// ============================================
// app/Controllers/AdminController.php
// ============================================
// Handles all admin-side operations:
// - Viewing vote summary (dashboard)
// - Managing candidates (add/delete)
// ============================================

class AdminController
{
    private $pdo;
    private $config;

    public function __construct($pdo, $config)
    {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    // Ensure only admin can access this page
    private function ensureAdmin()
    {
        if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Please login as admin'];
            header('Location: ?route=login');
            exit;
        }
    }

    // -------------------------
    // Admin Dashboard: vote summary
    // -------------------------
    public function dashboard()
    {
        $this->ensureAdmin();

        $voteModel = new Vote($this->pdo);
        $counts = $voteModel->counts();  // array of [candidate, votes]

        // find max votes
        $max = 0;
        foreach ($counts as $c) {
            $max = max($max, (int)$c['votes']);
        }

        // find all winners (in case of tie)
        $winners = array_filter($counts, fn($c) => (int)$c['votes'] === $max);

        require __DIR__ . '/../Views/admin/dashboard.php';
    }

    // -------------------------
    // Manage candidates page
    // -------------------------
    public function candidates()
    {
        $this->ensureAdmin();

        $candidateModel = new Candidate($this->pdo);
        $candidates = $candidateModel->all();

        require __DIR__ . '/../Views/admin/candidates.php';
    }

    // -------------------------
    // Add candidate
    // -------------------------
    public function addCandidate()
    {
        $this->ensureAdmin();

        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');

        if (!$name) {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Candidate name is required'];
            header('Location: ?route=admin/candidates');
            exit;
        }

        $candidateModel = new Candidate($this->pdo);
        $candidateModel->create($name, $desc, null);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Candidate added successfully'];
        header('Location: ?route=admin/candidates');
        exit;
    }

    // -------------------------
    // Delete candidate
    // -------------------------
    public function deleteCandidate()
    {
        $this->ensureAdmin();

        $id = (int)($_POST['id'] ?? 0);
        if (!$id) {
            header('Location: ?route=admin/candidates');
            exit;
        }

        $candidateModel = new Candidate($this->pdo);
        $candidateModel->delete($id);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Candidate removed'];
        header('Location: ?route=admin/candidates');
        exit;
    }

    // -------------------------
    // Reset all votes
    // -------------------------
    public function resetVotes()
    {
        $this->ensureAdmin();

        $voteModel = new Vote($this->pdo);
        $success = $voteModel->resetAllVotes();

        if ($success) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'All votes have been reset successfully. Vote counts are now 0 for all candidates.'];
        } else {
            $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Failed to reset votes. Please try again.'];
        }

        header('Location: ?route=admin');
        exit;
    }
}
