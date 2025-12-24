<h1 class="h4 mb-2">
  <i class="bi bi-grid me-2"></i>Dashboard
</h1>

<p class="text-muted mb-4">
  Vista general del sistema de Pulseras NFC.
</p>

<!-- ========================= -->
<!-- Métricas -->
<!-- ========================= -->
<div class="row g-3 mb-4">

  <div class="col-12 col-md-6 col-lg-3">
    <div class="card">
      <div class="card-body">
        <div class="kpi">
          <div class="icon">
            <i class="bi bi-person-vcard"></i>
          </div>
          <div>
            <div class="text-muted small">Fichas registradas</div>
            <div class="h4 mb-0"><?= (int)($stats['fichas'] ?? 0) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-lg-3">
    <div class="card">
      <div class="card-body">
        <div class="kpi">
          <div class="icon">
            <i class="bi bi-eye"></i>
          </div>
          <div>
            <div class="text-muted small">Visitas registradas</div>
            <div class="h4 mb-0"><?= (int)($stats['visitas'] ?? 0) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-lg-3">
    <div class="card">
      <div class="card-body">
        <div class="kpi">
          <div class="icon">
            <i class="bi bi-people"></i>
          </div>
          <div>
            <div class="text-muted small">Usuarios activos</div>
            <div class="h4 mb-0"><?= (int)($stats['usuarios'] ?? 3) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-lg-3">
    <div class="card">
      <div class="card-body">
        <div class="kpi">
          <div class="icon">
            <i class="bi bi-broadcast"></i>
          </div>
          <div>
            <div class="text-muted small">Pulseras activas</div>
            <div class="h4 mb-0"><?= (int)($stats['pulseras'] ?? $stats['fichas'] ?? 0) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- ========================= -->
<!-- Accesos rápidos -->
<!-- ========================= -->
<hr class="my-4">

<h2 class="h6 text-muted mb-3">
  Acciones del sistema
</h2>

<div class="row g-3 mb-4">

  <!-- Gestión de fichas -->
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card border-primary bg-light h-100">
      <div class="card-body d-flex flex-column">
        <h3 class="h6 text-primary mb-2">
          <i class="bi bi-person-vcard me-1"></i>Gestión de fichas
        </h3>

        <p class="text-muted small mb-3">
          Crear, editar y visualizar fichas de emergencia.
        </p>

        <div class="mt-auto">
          <a href="/pulseras_nfc/public/fichas" class="btn btn-primary btn-sm w-100">
            Ir a gestión de fichas
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Reportes -->
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card border-secondary bg-light h-100">
      <div class="card-body d-flex flex-column">
        <h3 class="h6 mb-2">
          <i class="bi bi-bar-chart me-1"></i>Reportes
        </h3>

        <p class="text-muted small mb-3">
          Visualización básica de uso y accesos del sistema.
        </p>

        <div class="mt-auto">
          <a href="/pulseras_nfc/public/reportes" class="btn btn-outline-secondary btn-sm w-100">
            Ver reportes
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Tienda simulada -->
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card border-warning bg-light h-100">
      <div class="card-body d-flex flex-column">
        <h3 class="h6 mb-2">
          <i class="bi bi-bag me-1"></i>Tienda simulada
        </h3>

        <p class="text-muted small mb-3">
          Compra demostrativa de pulseras NFC (sin pagos reales).
        </p>

        <div class="mt-auto">
          <a href="/pulseras_nfc/public/tienda" class="btn btn-outline-warning btn-sm w-100">
            Ir a la tienda
          </a>
        </div>
      </div>
    </div>
  </div>

</div>


<p class="text-muted small">
  Dashboard correspondiente a un prototipo académico funcional.  
  Los valores presentados son referenciales.
</p>
