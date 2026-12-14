<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-shop text-success me-2"></i>Tiendas y Establecimientos</h1>
        <p class="text-muted small mb-0">Lugares donde realizas tus compras y comparas precios</p>
    </div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalNuevaTienda">
        <i class="bi bi-plus-circle me-1"></i> Nueva Tienda
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Establecimiento</th>
                    <th>Tipo</th>
                    <th>Sucursal / Zona</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($t['nombre']) ?></td>
                    <td><span class="badge bg-info-subtle text-dark border"><?= htmlspecialchars($t['tipo_tienda']) ?></span></td>
                    <td class="text-muted small"><?= htmlspecialchars($t['sucursal_zona'] ?? '—') ?></td>
                    <td>
                        <?= (int)$t['activo'] === 1
                            ? '<span class="badge bg-success">Activa</span>'
                            : '<span class="badge bg-secondary">Inactiva</span>' ?>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary btn-edit-tienda"
                                data-tienda='<?= htmlspecialchars(json_encode($t), ENT_QUOTES, 'UTF-8') ?>'>
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="<?= BASE_URL ?>/tienda/delete" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar o desactivar esta tienda?');">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id_tienda" value="<?= (int)$t['id_tienda'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Crear Tienda -->
<div class="modal fade" id="modalNuevaTienda" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= BASE_URL ?>/tienda/store" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Registrar Tienda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej. Tiendas D1, Ara, Éxito" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo de establecimiento</label>
                    <select name="tipo_tienda" class="form-select">
                        <option value="Hard Discount">Hard Discount (D1, Ara, Ísimo)</option>
                        <option value="Supermercado">Supermercado</option>
                        <option value="Plaza/Fruver">Plaza / Fruver</option>
                        <option value="Tienda Barrio">Tienda de Barrio</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sucursal o Barrio</label>
                    <input type="text" name="sucursal_zona" class="form-control" placeholder="Ej. Ciudad Verde">
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold">Dirección (Opcional)</label>
                    <input type="text" name="direccion" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Guardar Tienda</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Tienda -->
<div class="modal fade" id="modalEditarTienda" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= BASE_URL ?>/tienda/update" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id_tienda" id="edit_id_tienda">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Editar Tienda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo</label>
                    <select name="tipo_tienda" id="edit_tipo_tienda" class="form-select">
                        <option value="Hard Discount">Hard Discount</option>
                        <option value="Supermercado">Supermercado</option>
                        <option value="Plaza/Fruver">Plaza / Fruver</option>
                        <option value="Tienda Barrio">Tienda de Barrio</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Sucursal / Zona</label>
                    <input type="text" name="sucursal_zona" id="edit_sucursal_zona" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Dirección</label>
                    <input type="text" name="direccion" id="edit_direccion" class="form-control">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="activo" id="edit_activo" value="1">
                    <label class="form-check-label" for="edit_activo">Tienda activa</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.btn-edit-tienda').forEach(btn => {
    btn.addEventListener('click', () => {
        const t = JSON.parse(btn.dataset.tienda);
        document.getElementById('edit_id_tienda').value = t.id_tienda;
        document.getElementById('edit_nombre').value = t.nombre;
        document.getElementById('edit_tipo_tienda').value = t.tipo_tienda;
        document.getElementById('edit_sucursal_zona').value = t.sucursal_zona || '';
        document.getElementById('edit_direccion').value = t.direccion || '';
        document.getElementById('edit_activo').checked = parseInt(t.activo) === 1;
        new bootstrap.Modal(document.getElementById('modalEditarTienda')).show();
    });
});
</script>
