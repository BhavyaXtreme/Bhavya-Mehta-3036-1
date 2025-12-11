<?php if (!empty($_SESSION['flash'])): ?>
  <?php $f = $_SESSION['flash']; ?>
  <div class="flash <?= htmlspecialchars($f['type']) ?>">
    <?= htmlspecialchars($f['msg']) ?>
  </div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
