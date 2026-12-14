<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-basket2 text-success me-2"></i>Catálogo Maestro de Productos</h1>
        <p class="text-muted small mb-0">Estandarización por unidad base (g / ml / u) y homologación de tirillas</p>
    </div>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalProducto" id="btnNuevoProducto">
        <i class="bi bi-plus-circle me-1"></i> Nuevo Producto
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Presentación</th>
                    <th>Código Barras</th>
                    <th>Alias POS</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?= BASE_URL ?>/<?= htmlspecialchars($p['ruta_imagen']) ?>"
                                 onerror="this.src='https://placehold.co/48x48?text=Item'"
                                 class="rounded border object-fit-cover" width="44" height="44" alt="">
                            <div>
                                <div class="fw-semibold">
                                    <?= htmlspecialchars($p['nombre_estandar']) ?>
                                    <?php if ((int)$p['es_destacado'] === 1): ?>
                                        <i class="bi bi-star-fill text-warning ms-1" title="Producto Destacado"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted small"><?= htmlspecialchars($p['marca']) ?> &bull; <?= htmlspecialchars($p['ubicacion_casa']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['categoria_nombre']) ?></span></td>
                    <td class="fw-semibold"><?= rtrim(rtrim((string)$p['contenido_neto'], '0'), '.') ?> <?= htmlspecialchars($p['unidad_base']) ?></td>
                    <td class="small font-monospace text-muted"><?= htmlspecialchars($p['codigo_barras'] ?? 'Sin código') ?></td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary btn-alias"
                                data-id="<?= (int)$p['id_producto'] ?>"
                                data-nombre="<?= htmlspecialchars($p['nombre_estandar']) ?>">
                            <i class="bi bi-receipt me-1"></i><?= (int)$p['total_alias'] ?> alias
                        </button>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary btn-edit-prod"
                                data-prod='<?= htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8') ?>'>
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="<?= BASE_URL ?>/producto/delete" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Retirar este producto del catálogo?');">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id_producto" value="<?= (int)$p['id_producto'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Crear / Editar Producto -->
<div class="modal fade" id="modalProducto" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="formProducto" action="<?= BASE_URL ?>/producto/store" method="POST" enctype="multipart/form-data" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id_producto" id="prod_id">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalProductoTitle">Nuevo Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nombre estándar *</label>
                        <input type="text" name="nombre_estandar" id="prod_nombre" class="form-control"
                               placeholder="Ej. Aceite Vegetal 900ml" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Marca</label>
                        <input type="text" name="marca" id="prod_marca" class="form-control" placeholder="Ej. Girasoli">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Categoría *</label>
                        <select name="id_categoria" id="prod_categoria" class="form-select" required>
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?= (int)$c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Código de barras (EAN/UPC)</label>
                        <input type="text" name="codigo_barras" id="prod_barras" class="form-control" placeholder="770...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Contenido Neto *</label>
                        <input type="number" step="0.01" min="0.01" name="contenido_neto" id="prod_contenido" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Unidad Base *</label>
                        <select name="unidad_base" id="prod_unidad" class="form-select">
                            <option value="u">Unidad (u)</option>
                            <option value="g">Gramos (g)</option>
                            <option value="ml">Mililitros (ml)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Stock Mínimo Alerta</label>
                        <input type="number" step="0.5" min="0" name="stock_minimo" id="prod_minimo" class="form-control" value="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ubicación en casa</label>
                        <input type="text" name="ubicacion_casa" id="prod_ubicacion" class="form-control" value="Alacena">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Foto de referencia (JPG/PNG/WEBP)</label>
                        <input type="file" name="imagen" class="form-control" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="es_destacado" id="prod_destacado" value="1">
                            <label class="form-check-label fw-semibold" for="prod_destacado">
                                Marcar como producto destacado / compra frecuente
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Guardar Producto</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Alias de Tirilla POS -->
<div class="modal fade" id="modalAlias" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Alias en Tirillas: <span id="aliasProdNombre" class="text-success"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="<?= BASE_URL ?>/producto/storeAlias" method="POST" class="row g-2 mb-3">
                    <?= Security::csrfField() ?>
                    <input type="hidden" name="id_producto" id="alias_id_producto">
                    <div class="col-12">
                        <input type="text" name="texto_tirilla" class="form-control"
                               placeholder="Texto exacto del recibo (ej. ARR DIANA 500G)" required>
                    </div>
                    <div class="col-8">
                        <select name="id_tienda" class="form-select form-select-sm">
                            <option value="0">Cualquier tienda</option>
                            <?php foreach ($tiendas as $t): ?>
                                <option value="<?= (int)$t['id_tienda'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-4 d-grid">
                        <button type="submit" class="btn btn-success btn-sm">Añadir Alias</button>
                    </div>
                </form>
                <ul id="listaAliases" class="list-group list-group-flush small"></ul>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btnNuevoProducto').addEventListener('click', () => {
    const form = document.getElementById('formProducto');
    form.action = `${BASE_URL}/producto/store`;
    form.reset();
    document.getElementById('prod_id').value = '';
    document.getElementById('modalProductoTitle').textContent = 'Nuevo Producto';
});

document.querySelectorAll('.btn-edit-prod').forEach(btn => {
    btn.addEventListener('click', () => {
        const p = JSON.parse(btn.dataset.prod);
        const form = document.getElementById('formProducto');
        form.action = `${BASE_URL}/producto/update`;
        document.getElementById('modalProductoTitle').textContent = 'Editar Producto';
        document.getElementById('prod_id').value = p.id_producto;
        document.getElementById('prod_nombre').value = p.nombre_estandar;
        document.getElementById('prod_marca').value = p.marca || '';
        document.getElementById('prod_categoria').value = p.id_categoria;
        document.getElementById('prod_barras').value = p.codigo_barras || '';
        document.getElementById('prod_contenido').value = p.contenido_neto;
        document.getElementById('prod_unidad').value = p.unidad_base;
        document.getElementById('prod_minimo').value = p.stock_minimo;
        document.getElementById('prod_ubicacion').value = p.ubicacion_casa || 'Alacena';
        document.getElementById('prod_destacado').checked = parseInt(p.es_destacado) === 1;
        new bootstrap.Modal(document.getElementById('modalProducto')).show();
    });
});

document.querySelectorAll('.btn-alias').forEach(btn => {
    btn.addEventListener('click', async () => {
        const id = btn.dataset.id;
        document.getElementById('alias_id_producto').value = id;
        document.getElementById('aliasProdNombre').textContent = btn.dataset.nombre;
        const lista = document.getElementById('listaAliases');
        lista.innerHTML = '<li class="list-group-item text-muted">Cargando...</li>';
        new bootstrap.Modal(document.getElementById('modalAlias')).show();

        const res = await fetch(`${BASE_URL}/producto/aliases/${id}`);
        const data = await res.json();
        if (!data.aliases || data.aliases.length === 0) {
            lista.innerHTML = '<li class="list-group-item text-muted">Sin alias registrados aún.</li>';
            return;
        }
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        lista.innerHTML = data.aliases.map(a => `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <code class="text-dark fw-bold">${a.texto_tirilla}</code>
                    <span class="text-muted ms-1">(${a.tienda_nombre || 'General'})</span>
                </div>
                <form action="${BASE_URL}/producto/deleteAlias" method="POST" class="d-inline">
                    <input type="hidden" name="csrf_token" value="${csrf}">
                    <input type="hidden" name="id_alias" value="${a.id_alias}">
                    <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-x-circle"></i></button>
                </form>
            </li>
        `).join('');
    });
});
</script>
