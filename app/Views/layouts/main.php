<!doctype html>
<html lang="es">

<head>
  <?php require __DIR__ . '/../partials/head.php'; ?>
</head>

<body class="bg-light">

  <?php require __DIR__ . '/../partials/navbar.php'; ?>

  <?php if (\App\Core\Auth::check()): ?>
    <?php $user = \App\Core\Auth::user(); ?>

    <div class="container mt-2">
      <div class="text-muted small d-flex align-items-center gap-2">
        <i class="bi bi-person-circle"></i>
        Logueado como
        <strong><?= htmlspecialchars($user['username']) ?></strong>
        <span class="badge text-bg-light border">
          <?= htmlspecialchars($user['role']) ?>
        </span>
      </div>
    </div>
  <?php endif; ?>

  <main class="container py-4">
    <?= $content ?>
  </main>

  <footer class="text-center text-muted small py-3">
    Prototipo académico · MVC PHP · AIEP
  </footer>

  <?php require __DIR__ . '/../partials/scripts.php'; ?>

  <?php if (!empty($_SESSION['flash'])): ?>
    <script>
      Swal.fire({
        icon: '<?= $_SESSION['flash']['type'] ?>',
        text: '<?= addslashes($_SESSION['flash']['message']) ?>',
        timer: 2000,
        showConfirmButton: false
      });
    </script>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>
</body>

</html>