<!-- ========================= -->
<!-- Información del niño/a -->
<!-- ========================= -->
<div class="card mb-3">
  <div class="card-header">
    <i class="bi bi-person me-1"></i> Datos del niño/a
  </div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12 col-md-8">
        <label class="form-label">Nombre completo</label>
        <input
          type="text"
          name="full_name"
          class="form-control"
          value="<?= htmlspecialchars($ficha['full_name'] ?? '') ?>"
          required
        >
      </div>

      <div class="col-12 col-md-4">
        <label class="form-label">Fecha de nacimiento</label>
        <input
          type="date"
          name="birthdate"
          class="form-control"
          value="<?= htmlspecialchars($ficha['birthdate'] ?? '') ?>"
        >
      </div>

    </div>
  </div>
</div>

<!-- ========================= -->
<!-- Contacto de emergencia -->
<!-- ========================= -->
<div class="card mb-3">
  <div class="card-header">
    <i class="bi bi-telephone me-1"></i> Contacto de emergencia
  </div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12 col-md-6">
        <label class="form-label">Nombre del contacto</label>
        <input
          type="text"
          name="contact_name"
          class="form-control"
          value="<?= htmlspecialchars($ficha['contact_name'] ?? '') ?>"
          required
        >
      </div>

      <div class="col-12 col-md-4">
        <label class="form-label">Teléfono</label>
        <input
          type="text"
          name="emergency_phone"
          class="form-control"
          value="<?= htmlspecialchars($ficha['emergency_phone'] ?? '') ?>"
          required
        >
      </div>

      <div class="col-12 col-md-2">
        <label class="form-label">Relación</label>
        <input
          type="text"
          name="relationship"
          class="form-control"
          value="<?= htmlspecialchars($ficha['relationship'] ?? '') ?>"
          placeholder="Padre, madre, tutor"
        >
      </div>

    </div>
  </div>
</div>

<!-- ========================= -->
<!-- Información médica -->
<!-- ========================= -->
<div class="card mb-3">
  <div class="card-header">
    <i class="bi bi-heart-pulse me-1"></i> Información médica
  </div>
  <div class="card-body">
    <div class="row g-3">

      <div class="col-12">
        <label class="form-label">Alergias</label>
        <input
          type="text"
          name="allergies"
          class="form-control"
          value="<?= htmlspecialchars($ficha['allergies'] ?? '') ?>"
        >
      </div>

    </div>
  </div>
</div>

<!-- ========================= -->
<!-- Observaciones -->
<!-- ========================= -->
<div class="card mb-3">
  <div class="card-header">
    <i class="bi bi-chat-left-text me-1"></i> Observaciones adicionales
  </div>
  <div class="card-body">
    <textarea
      name="notes"
      rows="3"
      class="form-control"
      placeholder="Información adicional relevante en caso de emergencia"
    ><?= htmlspecialchars($ficha['notes'] ?? '') ?></textarea>
  </div>
</div>
