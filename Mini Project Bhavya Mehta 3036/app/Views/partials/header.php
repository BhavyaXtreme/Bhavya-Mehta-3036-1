<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>College Voting System</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <script defer src="assets/js/app.js"></script>
</head>
<body>
  <header>
    <div class="wrap">
      <h1><a href="?route=login" style="color:white;text-decoration:none;">College Voting System</a></h1>
      <nav>
        <?php if (!empty($_SESSION['user_id'])): ?>
          <span>👤 <?= htmlspecialchars($_SESSION['name']) ?> (<?= htmlspecialchars($_SESSION['role']) ?>)</span>
          <a href="?route=logout" class="logout">Logout</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main>
