<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="h4 fw-bold text-dark mb-1">
                        Hola, <?= htmlspecialchars($_SESSION['user_nombre']) ?>
                    </h1>
                    <p class="text-muted mb-0">
                        Hogar activo: <strong><?= htmlspecialchars($_SESSION['nombre_hogar']) ?></strong>
                        <span class="badge bg-secondary ms-1">ID Hogar #<?= (int) $_SESSION['id_hogar'] ?></span>
                        <span class="badge bg-success-subtle text-success border border-success ms-1 text-uppercase">
                            <?= htmlspecialchars($_SESSION['user_rol']) ?>
                        </span>
                    </p>
                </div>
                <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                    <i class="bi bi-shop fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Tiendas del Hogar</div>
                    <div class="h3 fw-bold mb-0"><?= $stats['tiendas'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                    <i class="bi bi-basket2-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Productos Registrados</div>
                    <div class="h3 fw-bold mb-0"><?= $stats['productos'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3">
                    <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Alertas de Stock</div>
                    <div class="h3 fw-bold mb-0"><?= $stats['alertas'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>