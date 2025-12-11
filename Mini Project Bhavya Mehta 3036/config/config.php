<?php
// ===============================
// config/config.php
// ===============================
// Database and base URL configuration for the MVC app.
// Change credentials below if needed (e.g., if your MySQL has a password).
// ===============================

return [
    'db' => [
        'host' => '127.0.0.1',      // or 'localhost'
        'dbname' => 'college_vote', // database name
        'user' => 'root',           // default XAMPP MySQL user
        'pass' => '',               // leave empty if no password
        'charset' => 'utf8mb4'      // recommended charset
    ],

    // Base URL for all redirects and links (adjust if your folder name differs)
    'base_url' => '/college-vote/public'
];
