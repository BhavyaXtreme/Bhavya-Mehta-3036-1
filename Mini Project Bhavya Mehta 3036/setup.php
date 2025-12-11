<?php
require __DIR__ . '/app/Models/Database.php';
$config = require __DIR__ . '/config/config.php';
$pdo = Database::getInstance($config['db']);


// Create Admin (check if already exists first)
$username = 'admin';
$password = password_hash('admin@123', PASSWORD_DEFAULT);
$name = 'Administrator';

$checkStmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
$checkStmt->execute([$username]);
$exists = $checkStmt->fetchColumn();

if (!$exists) {
    $stmt = $pdo->prepare('INSERT INTO users (username, password, role, name) VALUES (?, ?, "admin", ?)');
    $stmt->execute([$username, $password, $name]);
    echo "Admin user created successfully\n";
} else {
    echo "Admin user already exists, skipping\n";
}


// Create Students (check if they already exist first)
$students = [['s1', 'Student One'], ['s2', 'Student Two'], ['s3', 'Student Three']];
foreach ($students as $s) {
    $checkStmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
    $checkStmt->execute([$s[0]]);
    $exists = $checkStmt->fetchColumn();

    if (!$exists) {
        $stmt = $pdo->prepare('INSERT INTO users (username, password, role, name) VALUES (?, ?, "student", ?)');
        $stmt->execute([$s[0], password_hash('password', PASSWORD_DEFAULT), $s[1]]);
        echo "Created student: {$s[0]}\n";
    } else {
        echo "Student {$s[0]} already exists, skipping\n";
    }
}


// Create Candidates (check if they already exist first)
$candidates = [['Alice', 'Excellent leader'], ['Bob', 'Organized and reliable'], ['Carol', 'Creative and approachable']];
foreach ($candidates as $c) {
    // Check if candidate already exists
    $checkStmt = $pdo->prepare('SELECT COUNT(*) FROM candidates WHERE name = ?');
    $checkStmt->execute([$c[0]]);
    $exists = $checkStmt->fetchColumn();

    if (!$exists) {
        $stmt = $pdo->prepare('INSERT INTO candidates (name, description) VALUES (?, ?)');
        $stmt->execute([$c[0], $c[1]]);
        echo "Created candidate: {$c[0]}\n";
    } else {
        echo "Candidate {$c[0]} already exists, skipping\n";
    }
}


echo "Setup complete!\n";
