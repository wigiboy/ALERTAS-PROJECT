<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">🚨 ALERTAS</a>

    <div>
      <?php if (isset($_SESSION['user'])): ?>
        <span class="text-white me-3">
          <?= htmlspecialchars($_SESSION['user']['name']) ?>
        </span>
        <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
