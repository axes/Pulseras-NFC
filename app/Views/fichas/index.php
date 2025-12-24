<div class="d-flex justify-content-between align-items-center mb-3">

  <div>
    <h1 class="h4 mb-2">
      <i class="bi bi-grid me-2"></i>Fichas de emergencia
    </h1>
    <p class="text-muted mb-0">
      Vista general del sistema de Pulseras NFC.
    </p>
  </div>

  <a href="fichas/create" class="btn btn-success">
    <i class="bi bi-plus-circle me-1"></i>Nueva ficha
  </a>
</div>

<div class="card">
  <div class="card-body">

    <div class="table-responsive">
      <table id="tablaFichas" class="table table-striped align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Contacto</th>
            <th>Teléfono</th>
            <th class="text-end">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($fichas as $f): ?>
            <tr>
              <td><?= htmlspecialchars($f['id']) ?></td>
              <td><?= htmlspecialchars($f['full_name']) ?></td>
              <td><?= htmlspecialchars($f['birthdate']) ?></td>
              <td><?= htmlspecialchars($f['contact_name']) ?></td>
              <td><?= htmlspecialchars($f['emergency_phone']) ?></td>
              <td class="text-end">

                <a
                  href="fichas/<?= $f['id'] ?>/edit"
                  class="btn btn-sm btn-outline-primary"
                  title="Editar ficha">
                  <i class="bi bi-pencil"></i>
                </a>

                <a
                  href="user/<?= $f['id'] ?>"
                  target="_blank"
                  class="btn btn-sm btn-outline-secondary"
                  title="Ver ficha pública">
                  <i class="bi bi-box-arrow-up-right"></i>
                </a>

                <button
                  type="button"
                  class="btn btn-sm btn-outline-secondary"
                  title="Ver QR / URL pública"
                  onclick="verQR('<?= htmlspecialchars($f['id']) ?>')">
                  <i class="bi bi-qr-code"></i>
                </button>

              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<p class="text-muted small mt-3">
  Listado correspondiente a un prototipo funcional.
  Las fichas públicas pueden ser accedidas mediante código QR o NFC.
</p>

<script>
function verQR(id) {
  const url = `${window.location.origin}/pulseras_nfc/public/user/${id}`;

  Swal.fire({
    title: 'Acceso vía QR / NFC',
    html: `
      <p class="mb-2">
        Esta es la URL pública asociada a la pulsera:
      </p>

      <div class="d-flex justify-content-center mb-3">
        <canvas id="qrCanvas"></canvas>
      </div>

      <input type="text"
             class="form-control text-center mb-2"
             value="${url}"
             readonly
             onclick="this.select()">

      <p class="text-muted small mb-0">
        En el producto final, este QR estaría impreso en la pulsera o asociado a un chip NFC.
      </p>
    `,
    icon: 'info',
    confirmButtonText: 'Cerrar',
    didOpen: () => {
      new QRious({
        element: document.getElementById('qrCanvas'),
        value: url,
        size: 200
      });
    }
  });
}
</script>
