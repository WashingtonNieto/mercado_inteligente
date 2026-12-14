<div class="row g-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h1 class="h4 fw-bold text-dark mb-1">Verificación de Entorno — Fase 2</h1>
                        <p class="text-muted mb-0">Estructura MVC, conexión PDO segura y capacidades PWA instalables.</p>
                    </div>
                    <?php if ($dbStatus): ?>
                        <span class="badge bg-success-subtle text-success border border-success px-3 py-2 fs-6">
                            <i class="bi bi-database-check me-1"></i> PDO MySQL Conectado
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 fs-6">
                            <i class="bi bi-database-x me-1"></i> Error de Conexión BD
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjetas de diagnóstico con datos semilla de Fase 1 -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                    <i class="bi bi-tags-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Categorías Cargadas</div>
                    <div class="h3 fw-bold mb-0"><?= $stats['categorias'] ?></div>
                </div>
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
                    <div class="text-muted small">Tiendas Registradas</div>
                    <div class="h3 fw-bold mb-0"><?= $stats['tiendas'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                    <i class="bi bi-basket2-fill fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Productos en Catálogo</div>
                    <div class="h3 fw-bold mb-0"><?= $stats['productos'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estado del Service Worker -->
    <div class="col-12">
        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3 mb-0" role="alert">
            <i class="bi bi-phone-flip fs-3"></i>
            <div>
                <strong>Estado PWA (Escritorio &amp; Móvil):</strong>
                <span id="sw-status-text">Verificando registro de Service Worker...</span>
            </div>
        </div>
    </div>
</div>
