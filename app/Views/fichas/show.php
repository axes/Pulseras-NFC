<div class="row justify-content-center">
  <div class="col-12 col-md-8 col-lg-6">

    <!-- Header emergencia -->
    <div class="card mb-3 border-danger">
      <div class="card-body text-center">
        <span class="badge bg-danger mb-2">
          <i class="bi bi-exclamation-triangle-fill me-1"></i>Emergencia
        </span>

        <h1 class="h4 mb-1">
          <?= htmlspecialchars($ficha['nombre']) ?>
        </h1>

        <?php if (!empty($ficha['edad'])): ?>
          <p class="text-muted mb-0">
            Edad: <?= htmlspecialchars($ficha['edad']) ?> años
          </p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Acciones principales -->
    <div class="d-grid gap-2 mb-3">
      <?php if (!empty($ficha['contacto_telefono'])): ?>
        <a
          href="tel:<?= htmlspecialchars($ficha['contacto_telefono']) ?>"
          class="btn btn-danger btn-lg"
        >
          <i class="bi bi-telephone-fill me-2"></i>Llamar a contacto de emergencia
        </a>

        <a
          target="_blank"
          href="https://wa.me/56<?= preg_replace('/\D+/', '', $ficha['contacto_telefono']) ?>"
          class="btn btn-success btn-lg"
        >
          <i class="bi bi-whatsapp me-2"></i>Enviar WhatsApp
        </a>
      <?php endif; ?>
    </div>

    <!-- Contacto -->
    <div class="card mb-3">
      <div class="card-header">
        <i class="bi bi-person-lines-fill me-1"></i> Contacto responsable
      </div>
      <div class="card-body">
        <p class="mb-1">
          <strong>Nombre:</strong>
          <?= htmlspecialchars($ficha['contacto_nombre'] ?? '-') ?>
        </p>
        <p class="mb-0">
          <strong>Teléfono:</strong>
          <?= htmlspecialchars($ficha['contacto_telefono'] ?? '-') ?>
        </p>
      </div>
    </div>

    <!-- Información médica -->
    <div class="card mb-3">
      <div class="card-header">
        <i class="bi bi-heart-pulse me-1"></i> Información médica
      </div>
      <div class="card-body">
        <p class="mb-1">
          <strong>Alergias:</strong>
          <?= htmlspecialchars($ficha['alergias'] ?: 'No registradas') ?>
        </p>
        <p class="mb-0">
          <strong>Medicamentos:</strong>
          <?= htmlspecialchars($ficha['medicamentos'] ?: 'No registrados') ?>
        </p>
      </div>
    </div>

    <!-- Observaciones -->
    <?php if (!empty($ficha['observaciones'])): ?>
      <div class="card mb-3">
        <div class="card-header">
          <i class="bi bi-chat-left-text me-1"></i> Observaciones
        </div>
        <div class="card-body">
          <?= nl2br(htmlspecialchars($ficha['observaciones'])) ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Nota legal / académica -->
    <p class="text-muted small text-center mt-4">
      Información proporcionada mediante pulsera NFC / código QR.  
      Prototipo académico desarrollado para Taller de Sistemas (AIEP).
    </p>

  </div>
</div>
