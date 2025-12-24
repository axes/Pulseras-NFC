<h1 class="h4 mb-2">
  <i class="bi bi-bag me-2"></i>Tienda de Pulseras NFC
</h1>

<p class="text-muted mb-4">
  Módulo demostrativo para la compra de pulseras NFC.
  Esta tienda forma parte de un prototipo académico y no realiza ventas reales.
</p>

<!-- Aviso prototipo -->
<div class="alert alert-warning d-flex align-items-start">
  <i class="bi bi-exclamation-circle me-2 mt-1"></i>
  <div>
    <strong>Compra simulada</strong><br>
    Este módulo no procesa pagos ni genera órdenes reales.
    Su objetivo es mostrar la experiencia de usuario propuesta.
  </div>
</div>

<!-- ========================= -->
<!-- Productos -->
<!-- ========================= -->
<div class="row g-3">

  <!-- Producto 1 -->
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card h-100">
      <div class="card-body d-flex flex-column">
        <h2 class="h6 mb-1">Pulsera NFC Infantil</h2>
        <p class="text-muted small mb-2">
          Pulsera con chip NFC para acceso a ficha de emergencia.
        </p>

        <ul class="small mb-3">
          <li>Material resistente al agua</li>
          <li>Uso infantil</li>
          <li>Acceso vía celular</li>
        </ul>

        <div class="mt-auto">
          <p class="fw-semibold mb-2">$9.990 CLP</p>
          <button
            class="btn btn-primary w-100"
            onclick="simularCompra()"
          >
            <i class="bi bi-cart-plus me-1"></i>Simular compra
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Producto 2 -->
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card h-100">
      <div class="card-body d-flex flex-column">
        <h2 class="h6 mb-1">Pulsera NFC Adulto Mayor</h2>
        <p class="text-muted small mb-2">
          Pulsera NFC orientada a personas mayores o con condiciones médicas.
        </p>

        <ul class="small mb-3">
          <li>Diseño discreto</li>
          <li>Alta durabilidad</li>
          <li>Ficha médica accesible</li>
        </ul>

        <div class="mt-auto">
          <p class="fw-semibold mb-2">$11.990 CLP</p>
          <button
            class="btn btn-primary w-100"
            onclick="simularCompra()"
          >
            <i class="bi bi-cart-plus me-1"></i>Simular compra
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Producto 3 -->
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card h-100">
      <div class="card-body d-flex flex-column">
        <h2 class="h6 mb-1">Pack Familiar NFC</h2>
        <p class="text-muted small mb-2">
          Pack de pulseras NFC para grupos familiares.
        </p>

        <ul class="small mb-3">
          <li>3 pulseras NFC</li>
          <li>Fichas individuales</li>
          <li>Descuento demostrativo</li>
        </ul>

        <div class="mt-auto">
          <p class="fw-semibold mb-2">$24.990 CLP</p>
          <button
            class="btn btn-primary w-100"
            onclick="simularCompra()"
          >
            <i class="bi bi-cart-plus me-1"></i>Simular compra
          </button>
        </div>
      </div>
    </div>
  </div>

</div>

<p class="text-muted small mt-4">
  Los precios, productos y funcionalidades mostradas son referenciales
  y forman parte de un prototipo académico.
</p>

<script>
function simularCompra() {
  Swal.fire({
    icon: 'info',
    title: 'Compra simulada',
    text: 'Este módulo no realiza compras reales. Funcionalidad demostrativa.',
    confirmButtonText: 'Entendido'
  });
}
</script>
