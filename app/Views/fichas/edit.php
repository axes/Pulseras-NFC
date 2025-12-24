<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h4 mb-0">
        <i class="bi bi-pencil-square me-2"></i>Editar ficha
      </h1>
    </div>

    <form method="post" action="../<?= $ficha['id'] ?>/update">
      <?php require __DIR__ . '/form.php'; ?>

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">
          <i class="bi bi-save me-1"></i>Actualizar
        </button>

        <a href="../../fichas" class="btn btn-outline-secondary">
          Volver
        </a>
      </div>
    </form>

  </div>
</div>

<p class="text-muted small mt-4">
  Esta interfaz corresponde a un prototipo funcional con fines académicos.
</p>
