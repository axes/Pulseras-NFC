<h1 class="h4 mb-3">Información de emergencia</h1>

<div class="card">
  <div class="card-body">

    <p>
      <strong>Nombre:</strong><br>
      <?= htmlspecialchars($ficha['full_name']) ?>
    </p>

    <?php if (!empty($ficha['birthdate'])): ?>
      <p>
        <strong>Fecha de nacimiento:</strong><br>
        <?= htmlspecialchars($ficha['birthdate']) ?>
      </p>
    <?php endif; ?>

    <p>
      <strong>Contacto de emergencia:</strong><br>
      <?= htmlspecialchars($ficha['contact_name']) ?><br>
      <a href="tel:<?= htmlspecialchars($ficha['emergency_phone']) ?>">
        <?= htmlspecialchars($ficha['emergency_phone']) ?>
      </a>
    </p>

    <?php if (!empty($ficha['allergies'])): ?>
      <div class="alert alert-warning">
        <strong>Alergias:</strong><br>
        <?= nl2br(htmlspecialchars($ficha['allergies'])) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($ficha['notes'])): ?>
      <p>
        <strong>Observaciones:</strong><br>
        <?= nl2br(htmlspecialchars($ficha['notes'])) ?>
      </p>
    <?php endif; ?>

  </div>
</div>
