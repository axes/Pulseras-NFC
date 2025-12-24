<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-6">

    <div class="card">
      <div class="card-body text-center p-4">

        <div class="mb-3">
          <i class="bi bi-exclamation-triangle" style="font-size:3rem;"></i>
        </div>

        <h1 class="h4 mb-2">
          Página no encontrada
        </h1>

        <p class="mb-3">
          La dirección que intentas acceder no existe o no está disponible.
        </p>

        <p class="text-muted small mb-4">
          Esto puede ocurrir si el enlace es incorrecto o si la funcionalidad
          no forma parte del alcance del prototipo académico.
        </p>

        <div class="d-flex justify-content-center gap-2">
          <a href="/pulseras_nfc/public/" class="btn btn-primary">
            <i class="bi bi-house me-1"></i>Ir al inicio
          </a>

          <?php if (!empty($_SESSION['user'])): ?>
            <a href="/pulseras_nfc/public/dashboard" class="btn btn-outline-secondary">
              Dashboard
            </a>
          <?php endif; ?>
        </div>

      </div>
    </div>

  </div>
</div>
