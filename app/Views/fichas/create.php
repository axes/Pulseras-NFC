<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h4 mb-0">
        <i class="bi bi-person-plus me-2"></i>Nueva ficha
      </h1>
    </div>

    <form method="post" action="../fichas">
      <?php require __DIR__ . '/form.php'; ?>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-success">
          <i class="bi bi-check-circle me-1"></i>Guardar
        </button>

        <a href="../fichas" class="btn btn-outline-secondary">
          Cancelar
        </a>
      </div>
    </form>

  </div>
</div>


<p class="text-muted small mt-4">
  Esta interfaz corresponde a un prototipo funcional con fines académicos.
</p>