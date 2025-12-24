<div class="row justify-content-center">
  <div class="col-12 col-md-6 col-lg-4">

    <div class="card">
      <div class="card-body p-4">

        <h1 class="h4 mb-2 text-center">
          <i class="bi bi-shield-lock me-2"></i>Ingreso al sistema
        </h1>

        <p class="text-muted small text-center mb-4">
          Prototipo académico · Taller de Sistemas (AIEP)
        </p>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger">
            <?= $error ?>
          </div>
        <?php endif; ?>

        <form method="post" action="login">
          <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input
              type="text"
              name="username"
              class="form-control"
              placeholder="Ej: admin"
              required
            >
          </div>

          <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input
              type="password"
              name="password"
              class="form-control"
              placeholder="Contraseña"
              required
            >
          </div>

          <button class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar
          </button>
        </form>
      </div>
    </div>

    <!-- usuarios de prueba -->
    <div class="card mt-3">
      <div class="card-body">
        <p class="mb-2 fw-semibold">
          <i class="bi bi-info-circle me-1"></i>Usuarios de prueba
        </p>

        <ul class="list-unstyled small mb-0">
          <li><strong>admin</strong> / admin123 <span class="badge bg-secondary ms-1">Administrador</span></li>
          <li><strong>tutor1</strong> / tutor123 <span class="badge bg-secondary ms-1">Tutor</span></li>
          <li><strong>invitado</strong> / invitado123 <span class="badge bg-secondary ms-1">Invitado</span></li>
        </ul>
      </div>
    </div>

  </div>
</div>


<p class="text-muted small mt-4">
  Esta interfaz corresponde a un prototipo funcional con fines académicos.
</p>