<h1 class="h4 mb-2">
  <i class="bi bi-list-ul me-2"></i>Detalle de visitas
</h1>

<p class="text-muted mb-4">
  Registro de accesos a fichas públicas mediante QR o NFC.
</p>


<div class="card mb-4">
  <div class="card-body">

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle" id="tabla-visitas">
        <thead class="table-light">
          <tr>
            <th>Fecha</th>
            <th>Ficha</th>
            <th>IP</th>
            <th>Dispositivo</th>
          </tr>
        </thead>
        <tbody>

        <?php if (!empty($visitas)): ?>
          <?php foreach ($visitas as $v): ?>
            <tr>
              <td>
                <?= htmlspecialchars(date('d-m-Y H:i', strtotime($v['visited_at']))) ?>
              </td>

              <td>
                <span class="badge text-bg-light border">
                  <?= htmlspecialchars($v['ficha_id']) ?>
                </span>
              </td>

              <td>
                <?= htmlspecialchars($v['ip'] ?? '-') ?>
              </td>

              <td>
                <?php if ((int)$v['is_mobile'] === 1): ?>
                  <span class="badge text-bg-secondary">
                    <i class="bi bi-phone"></i> Móvil
                  </span>
                <?php else: ?>
                  <span class="badge text-bg-light border">
                    <i class="bi bi-display"></i> Escritorio
                  </span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" class="text-center text-muted">
              No existen registros de visitas.
            </td>
          </tr>
        <?php endif; ?>

        </tbody>
      </table>
    </div>

  </div>
</div>

<a href="/pulseras_nfc/public/reportes" class="btn btn-outline-secondary btn-sm">
  <i class="bi bi-arrow-left me-1"></i>Volver a reportes
</a>

<script>
document.addEventListener('DOMContentLoaded', function () {
  new DataTable('#tabla-visitas', {
    order: [[0, 'desc']],
    pageLength: 10,
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/es-CL.json'
    }
  });
});
</script>
