<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="container">
  <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
  <?php require __DIR__ . '/../partials/flash.php'; ?>

  <div class="grid">
    <?php foreach ($candidates as $c): ?>
      <div class="card">
        <h3><?= htmlspecialchars($c['name']) ?></h3>
        <?php if (!empty($c['description'])): ?>
          <p><?= htmlspecialchars($c['description']) ?></p>
        <?php endif; ?>
        <p><strong>Current Votes:</strong> <?= (int)$c['votes'] ?></p>
      </div>
    <?php endforeach; ?>
  </div>

  <hr>

  <?php if (!$hasVoted): ?>
    <form method="POST" action="?route=vote">
      <h3>Cast Your Vote</h3>
      <?php foreach ($candidates as $c): ?>
        <div style="margin: 8px 0;">
          <input type="radio" name="candidate_id" value="<?= (int)$c['id'] ?>" required>
          <?= htmlspecialchars($c['name']) ?>
        </div>
      <?php endforeach; ?>
      <button type="submit" style="margin-top: 10px;">Vote</button>
    </form>
  <?php else: ?>
    <p><strong>You have already voted. Thank you for participating!</strong></p>
  <?php endif; ?>

  <p><a href="?route=logout">Logout</a></p>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
