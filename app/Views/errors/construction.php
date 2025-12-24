<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-6">

    <div class="card">
      <div class="card-body text-center p-4">

        <div class="mb-3">
          <i class="bi bi-cone-striped" style="font-size:3rem;"></i>
        </div>

        <h1 class="h4 mb-2">
          En construcción
        </h1>

        <?php if (!empty($message)): ?>
          <p class="mb-3">
            <?= htmlspecialchars($message) ?>
          </p>
        <?php endif; ?>

        <p class="text-muted small mb-4">
          Esta funcionalidad no forma parte del alcance del prototipo académico
          desarrollado para el módulo Taller de Sistemas (AIEP).
        </p>

        <a href="/pulseras_nfc/public/dashboard" class="btn btn-outline-primary">
          <i class="bi bi-arrow-left me-1"></i>Volver al dashboard
        </a>

      </div>
    </div>

  </div>
</div>
