<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-box-seam text-success me-2"></i>Inventario y Despensa del Hogar</h1>
        <p class="text-muted small mb-0">Ajusta tus existencias con <code>-</code> / <code>+</code> antes de salir a mercar</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/inventario/listaCompras" class="btn btn-warning fw-semibold">
            <i class="bi bi-list-check me-1"></i> Lista de Mercado
            <span class="badge bg-dark ms-1" id="badge-lista-faltantes"><?= $resumen['agotados'] + $resumen['bajos'] ?></span>
        </a>
        <a href="<?= BASE_URL ?>/producto/index" class="btn btn-outline-success">
            <i class="bi bi-plus-circle me-1"></i> Nuevo Producto
        </a>
    </div>
</div>

<!-- Tarjetas KPI de Estado de Stock -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="<?= BASE_URL ?>/inventario/index?estado=TODOS" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 <?= $estado === 'TODOS' ? 'border-start border-4 border-primary' : '' ?>">
                <div class="card-body py-3">
                    <div class="text-muted small">Total Ítems</div>
                    <div class="h4 fw-bold text-dark mb-0" id="kpi-total"><?= $resumen['total'] ?></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= BASE_URL ?>/inventario/index?estado=AGOTADO" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 <?= $estado === 'AGOTADO' ? 'border-start border-4 border-danger' : '' ?>">
                <div class="card-body py-3">
                    <div class="text-danger small fw-semibold"><i class="bi bi-x-circle-fill me-1"></i>Agotados</div>
                    <div class="h4 fw-bold text-danger mb-0" id="kpi-agotados"><?= $resumen['agotados'] ?></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= BASE_URL ?>/inventario/index?estado=STOCK_BAJO" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 <?= $estado === 'STOCK_BAJO' ? 'border-start border-4 border-warning' : '' ?>">
                <div class="card-body py-3">
                    <div class="text-warning-emphasis small fw-semibold"><i class="bi bi-exclamation-triangle-fill me-1"></i>Stock Bajo</div>
                    <div class="h4 fw-bold text-warning-emphasis mb-0" id="kpi-bajos"><?= $resumen['bajos'] ?></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="<?= BASE_URL ?>/inventario/index?estado=OPTIMO" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 <?= $estado === 'OPTIMO' ? 'border-start border-4 border-success' : '' ?>">
                <div class="card-body py-3">
                    <div class="text-success small fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Óptimo</div>
                    <div class="h4 fw-bold text-success mb-0" id="kpi-optimos"><?= $resumen['optimos'] ?></div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Barra de Búsqueda y Filtros -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" action="<?= BASE_URL ?>/inventario/index" class="row g-2 align-items-center">
            <input type="hidden" name="estado" value="<?= htmlspecialchars($estado) ?>">
            <div class="col-12 col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" value="<?= htmlspecialchars($busqueda) ?>"
                           class="form-control border-start-0" placeholder="Buscar por producto, marca o ubicación (Alacena, Nevera)...">
                </div>
            </div>
            <div class="col-6 col-md-2 d-grid">
                <button type="submit" class="btn btn-success">Filtrar</button>
            </div>
            <div class="col-6 col-md-2 d-grid">
                <a href="<?= BASE_URL ?>/inventario/index" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Listado Responsivo (Tarjetas táctiles en móvil / Tabla limpia en escritorio) -->
<div class="row g-3">
    <?php if (empty($items)): ?>
        <div class="col-12">
            <div class="alert alert-light border text-center py-4">
                No hay productos que coincidan con el filtro seleccionado.
            </div>
        </div>
    <?php endif; ?>

    <?php foreach ($items as $item): ?>
        <?php
            $badgeClass = match ($item['estado_stock']) {
                'AGOTADO'    => 'bg-danger',
                'STOCK_BAJO' => 'bg-warning text-dark',
                default      => 'bg-success'
            };
            $badgeText = match ($item['estado_stock']) {
                'AGOTADO'    => 'AGOTADO',
                'STOCK_BAJO' => 'STOCK BAJO',
                default      => 'ÓPTIMO'
            };
            $stockFmt = rtrim(rtrim(number_format((float)$item['stock_actual'], 2, '.', ''), '0'), '.');
            if ($stockFmt === '') $stockFmt = '0';
            $minFmt = rtrim(rtrim(number_format((float)$item['stock_minimo'], 2, '.', ''), '0'), '.');
            if ($minFmt === '') $minFmt = '0';
        ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100" id="card-inv-<?= (int)$item['id_inventario'] ?>">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= BASE_URL ?>/<?= htmlspecialchars($item['ruta_imagen']) ?>"
                                     onerror="this.src='https://placehold.co/48x48?text=Item'"
                                     class="rounded border object-fit-cover" width="46" height="46" alt="">
                                <div>
                                    <h2 class="h6 fw-bold mb-0"><?= htmlspecialchars($item['nombre_estandar']) ?></h2>
                                    <div class="text-muted small">
                                        <?= htmlspecialchars($item['marca']) ?> &bull;
                                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($item['ubicacion_casa']) ?>
                                    </div>
                                </div>
                            </div>
                            <span class="badge <?= $badgeClass ?> estado-badge"><?= $badgeText ?></span>
                        </div>

                        <?php if (!empty($item['mejor_precio'])): ?>
                            <div class="small text-success bg-success-subtle px-2 py-1 rounded mb-2">
                                <i class="bi bi-tag-fill me-1"></i>Mejor precio: <strong>$<?= number_format((float)$item['mejor_precio'], 0, ',', '.') ?></strong> en <?= htmlspecialchars($item['mejor_tienda']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Controles Rápidos de Ajuste (+/-) -->
                    <div class="border-top pt-3 mt-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Mínimo alerta: <strong><?= $minFmt ?></strong></span>
                            <button class="btn btn-link btn-sm text-secondary p-0 btn-config-inv"
                                    data-id="<?= (int)$item['id_inventario'] ?>"
                                    data-nombre="<?= htmlspecialchars($item['nombre_estandar']) ?>"
                                    data-minimo="<?= $minFmt ?>"
                                    data-ubicacion="<?= htmlspecialchars($item['ubicacion_casa']) ?>"
                                    title="Configurar mínimo y ubicación">
                                <i class="bi bi-gear"></i> Configurar
                            </button>
                        </div>

                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-danger fw-bold px-3 btn-step-stock"
                                        data-id="<?= (int)$item['id_inventario'] ?>" data-delta="-1">
                                    -1
                                </button>
                                <button type="button" class="btn btn-outline-danger small px-2 btn-step-stock"
                                        data-id="<?= (int)$item['id_inventario'] ?>" data-delta="-0.5">
                                    -0.5
                                </button>
                            </div>

                            <div class="text-center">
                                <div class="fs-4 fw-bold lh-1 stock-valor"><?= $stockFmt ?></div>
                                <span class="text-muted" style="font-size: 0.72rem;">en casa</span>
                            </div>

                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-success small px-2 btn-step-stock"
                                        data-id="<?= (int)$item['id_inventario'] ?>" data-delta="0.5">
                                    +0.5
                                </button>
                                <button type="button" class="btn btn-outline-success fw-bold px-3 btn-step-stock"
                                        data-id="<?= (int)$item['id_inventario'] ?>" data-delta="1">
                                    +1
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Modal Configurar Stock Mínimo y Ubicación -->
<div class="modal fade" id="modalConfigInv" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form action="<?= BASE_URL ?>/inventario/updateConfig" method="POST" class="modal-content">
            <?= Security::csrfField() ?>
            <input type="hidden" name="id_inventario" id="cfg_id_inventario">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="cfg_titulo">Configurar Alerta</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Stock mínimo para alerta</label>
                    <input type="number" step="0.5" min="0" name="stock_minimo" id="cfg_minimo" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Ubicación en casa</label>
                    <input type="text" name="ubicacion_casa" id="cfg_ubicacion" class="form-control" placeholder="Alacena, Nevera...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success btn-sm w-100">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Ajuste rápido AJAX (+1, -1, +0.5, -0.5)
    document.querySelectorAll('.btn-step-stock').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const delta = btn.dataset.delta;
            btn.disabled = true;

            try {
                const body = new URLSearchParams({ id_inventario: id, delta: delta });
                const res = await fetch(`${BASE_URL}/inventario/ajustar`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: body.toString()
                });
                const data = await res.json();

                if (data.ok) {
                    const card = document.getElementById(`card-inv-${id}`);
                    const stockNum = parseFloat(data.item.stock_actual);
                    card.querySelector('.stock-valor').textContent = Number.isInteger(stockNum) ? stockNum : stockNum.toFixed(1);

                    const badge = card.querySelector('.estado-badge');
                    if (data.item.estado_stock === 'AGOTADO') {
                        badge.className = 'badge bg-danger estado-badge';
                        badge.textContent = 'AGOTADO';
                    } else if (data.item.estado_stock === 'STOCK_BAJO') {
                        badge.className = 'badge bg-warning text-dark estado-badge';
                        badge.textContent = 'STOCK BAJO';
                    } else {
                        badge.className = 'badge bg-success estado-badge';
                        badge.textContent = 'ÓPTIMO';
                    }

                    // Actualizar KPIs superiores
                    document.getElementById('kpi-agotados').textContent = data.resumen.agotados;
                    document.getElementById('kpi-bajos').textContent = data.resumen.bajos;
                    document.getElementById('kpi-optimos').textContent = data.resumen.optimos;
                    document.getElementById('badge-lista-faltantes').textContent = data.resumen.agotados + data.resumen.bajos;
                }
            } finally {
                btn.disabled = false;
            }
        });
    });

    // Abrir modal de configuración
    document.querySelectorAll('.btn-config-inv').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('cfg_id_inventario').value = btn.dataset.id;
            document.getElementById('cfg_titulo').textContent = btn.dataset.nombre;
            document.getElementById('cfg_minimo').value = btn.dataset.minimo;
            document.getElementById('cfg_ubicacion').value = btn.dataset.ubicacion;
            new bootstrap.Modal(document.getElementById('modalConfigInv')).show();
        });
    });
});
</script>
