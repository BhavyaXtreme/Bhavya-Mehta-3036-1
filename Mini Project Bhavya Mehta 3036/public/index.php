<?php
// ==========================================
// public/index.php
// ==========================================
// Acts as the front controller and simple router.
// All requests (via ?route=...) come through here.
// ==========================================

// Start session for authentication
session_start();

// Load database config
require_once __DIR__ . '/../app/Models/Database.php';
$config = require __DIR__ . '/../config/config.php';

// Initialize PDO connection
$pdo = Database::getInstance($config['db']);

// Autoload all controllers and models automatically
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/Controllers/',
        __DIR__ . '/../app/Models/'
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Get current route and request method
$route = $_GET['route'] ?? 'login';
$method = $_SERVER['REQUEST_METHOD'];

// Create controller objects
$authController = new AuthController($pdo, $config);
$studentController = new StudentController($pdo, $config);
$adminController = new AdminController($pdo, $config);
$candidateController = new CandidateController($pdo, $config);

// Routing table — maps routes to controller actions
switch ("$method $route") {
    // Default route
    case 'GET /':
    case 'GET login':
        $authController->showLogin();
        break;

    case 'POST login':
        $authController->login();
        break;

    case 'GET logout':
        $authController->logout();
        break;

    // Student routes
    case 'GET student':
        $studentController->dashboard();
        break;

    case 'POST vote':
        $studentController->vote();
        break;

    // Admin routes
    case 'GET admin':
        $adminController->dashboard();
        break;

    case 'GET admin/candidates':
        $adminController->candidates();
        break;

    case 'POST admin/candidates/add':
        $adminController->addCandidate();
        break;

    case 'POST admin/candidates/delete':
        $adminController->deleteCandidate();
        break;

    case 'POST admin/votes/reset':
        $adminController->resetVotes();
        break;

    // Optional: JSON endpoint
    case 'GET candidates/json':
        $candidateController->listAll();
        break;

    // 404 fallback
    default:
        http_response_code(404);
        echo "<h2>404 - Page Not Found</h2>";
        echo "<p>Route: <code>$route</code></p>";
        break;
}
