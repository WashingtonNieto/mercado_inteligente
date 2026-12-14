<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-tags text-success me-2"></i>Categorías de Productos</h1>
        <p class="text-muted small mb-0">Clasificación para estadísticas de gasto por rubro</p>
    </div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalNuevaCat">
        <i class="bi bi-plus-circle me-1"></i> Nueva Categoría
    </button>
</div>

<div class="row g-3">
    <?php foreach ($categorias as $c): ?>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                        <i class="bi <?= htmlspecialchars($c['icono']) ?> fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars($c['nombre']) ?></div>
                        <div class="text-muted small"><?= (int)$c['total_productos'] ?> productos</div>
                    </div>
                </div>
                <form action="<?= BASE_URL ?>/categoria/delete" method="POST"
                      onsubmit="return confirm('¿Eliminar esta categoría?');">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="id_categoria" value="<?= (int)$c['id_categoria'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="modal fade" id="modalNuevaCat" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= BASE_URL ?>/categoria/store" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Nueva Categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre de categoría *</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej. Panadería y Repostería" required>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold">Ícono</label>
                    <select name="icono" class="form-select">
                        <option value="bi-basket">Canasta (bi-basket)</option>
                        <option value="bi-box-seam">Despensa (bi-box-seam)</option>
                        <option value="bi-egg-fried">Lácteos y Huevos (bi-egg-fried)</option>
                        <option value="bi-apple">Frutas y Verduras (bi-apple)</option>
                        <option value="bi-stars">Aseo Hogar (bi-stars)</option>
                        <option value="bi-droplet">Aseo Personal (bi-droplet)</option>
                        <option value="bi-cup-straw">Bebidas (bi-cup-straw)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Guardar</button>
            </div>
        </form>
    </div>
</div>
