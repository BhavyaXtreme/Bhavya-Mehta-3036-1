<?php
// Test script to verify login credentials
require_once __DIR__ . '/app/Models/Database.php';
require_once __DIR__ . '/app/Models/User.php';

$config = require __DIR__ . '/config/config.php';
$pdo = Database::getInstance($config['db']);
$userModel = new User($pdo);

// Test credentials
$test_users = [
    ['username' => 's1', 'password' => 'password'],
    ['username' => 's2', 'password' => 'password'],
    ['username' => 's3', 'password' => 'password'],
    ['username' => 'admin', 'password' => 'admin@123']
];

echo "Testing login credentials:\n\n";

foreach ($test_users as $test) {
    echo "Testing {$test['username']} with password '{$test['password']}':\n";

    $user = $userModel->findByUsername($test['username']);

    if (!$user) {
        echo "  ❌ User not found\n";
    } else {
        echo "  ✅ User found: ID={$user['id']}, Role={$user['role']}\n";

        if (password_verify($test['password'], $user['password'])) {
            echo "  ✅ Password verification: SUCCESS\n";
        } else {
            echo "  ❌ Password verification: FAILED\n";
            echo "  Stored hash: {$user['password']}\n";
        }
    }
    echo "\n";
}
