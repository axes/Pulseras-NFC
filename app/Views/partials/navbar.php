<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/pulseras_nfc/public">
            <i class="bi bi-rss me-1"></i> Pulseras NFC
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/pulseras_nfc/public"><i class="bi bi-grid me-1"></i>Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/pulseras_nfc/public/fichas"><i class="bi bi-person-vcard me-1"></i>Fichas</a></li>
                <li class="nav-item"><a class="nav-link" href="/pulseras_nfc/public/reportes"><i class="bi bi-bar-chart me-1"></i>Reportes</a></li>
                <li class="nav-item"><a class="nav-link" href="/pulseras_nfc/public/tienda"><i class="bi bi-bag me-1"></i>Tienda</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <?php if (\App\Core\Auth::check()): ?>
                    <?php $user = \App\Core\Auth::user(); ?>

                    <span class="badge text-bg-light border">
                        <i class="bi bi-shield-lock me-1"></i>
                        <?= htmlspecialchars($user['role']) ?>
                    </span>

                    <a class="btn btn-outline-secondary btn-sm" href="/pulseras_nfc/public/logout">
                        <i class="bi bi-box-arrow-right me-1"></i>Salir
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>