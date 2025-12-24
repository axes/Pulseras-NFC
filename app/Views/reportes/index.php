<h1 class="h4 mb-2">
  <i class="bi bi-bar-chart me-2"></i>Reportes
</h1>

<p class="text-muted mb-4">
  Visualización básica de métricas del sistema Pulseras NFC.
</p>


<!-- ========================= -->
<!-- Cards resumen -->
<!-- ========================= -->
<div class="row g-3 mb-4">

  <div class="col-12 col-md-6">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6 mb-1">
          <i class="bi bi-eye me-1"></i>Visitas registradas
        </h2>
        <div class="fs-4 fw-bold">
          <?= $totalVisitas ?? 0 ?>
        </div>
        <p class="text-muted small mb-0">
          Accesos a fichas públicas vía QR/NFC.
        </p>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6">
    <div class="card h-100">
      <div class="card-body">
        <h2 class="h6 mb-1">
          <i class="bi bi-person-vcard me-1"></i>Fichas activas
        </h2>
        <div class="fs-4 fw-bold">
          <?= $totalFichas ?? 0 ?>
        </div>
        <p class="text-muted small mb-0">
          Fichas de emergencia creadas en el sistema.
        </p>
      </div>
    </div>
  </div>

</div>



<hr class="my-4">


<!-- ========================= -->
<!-- Accesos a reportes -->
<!-- ========================= -->
<h2 class="h6 text-muted mb-3">
  Acciones disponibles
</h2>

<div class="row g-3 mb-4">

  <div class="col-12 col-md-6 col-lg-4">
    <div class="card border-secondary bg-light h-100">
      <div class="card-body d-flex flex-column">
        <h3 class="h6 mb-2">
          <i class="bi bi-list-ul me-1"></i>Detalle de visitas
        </h3>

        <p class="text-muted small mb-3">
          Registro de accesos a fichas públicas.
        </p>

        <div class="mt-auto">
          <a href="/pulseras_nfc/public/reportes/visitas"
             class="btn btn-outline-secondary btn-sm w-100">
            Ver detalle de visitas
          </a>
        </div>
      </div>
    </div>
  </div>

</div>


<p class="text-muted small mt-4">
  Los reportes presentados corresponden a un prototipo académico funcional.
  Los datos tienen fines demostrativos.
</p>