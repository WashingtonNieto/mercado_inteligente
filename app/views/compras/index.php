<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-receipt-cutoff text-success me-2"></i>Compras y Comparativa de Precios</h1>
        <p class="text-muted small mb-0">Productos destacados con mejor precio histórico e historial de facturas</p>
    </div>
    <a href="<?= BASE_URL ?>/compra/crear" class="btn btn-success fw-semibold">
        <i class="bi bi-cart-plus-fill me-1"></i> Registrar Compra / Mercado
    </a>
</div>

<!-- Sección 1: Vitrina de Productos Destacados y Mejor Precio -->
<?php if (!empty($destacados)): ?>
<div class="mb-4">
    <h2 class="h6 fw-bold text-uppercase text-muted mb-3">
        <i class="bi bi-star-fill text-warning me-1"></i>Productos Destacados — Referencia de Mejor Precio
    </h2>
    <div class="row g-3">
        <?php foreach ($destacados as $d): ?>
            <?php
                $stockFmt = rtrim(rtrim(number_format((float)$d['stock_actual'], 3, '.', ''), '0'), '.');
                if ($stockFmt === '') $stockFmt = '0';
            ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="<?= BASE_URL ?>/<?= htmlspecialchars($d['ruta_imagen']) ?>"
                                 onerror="this.src='https://placehold.co/44x44?text=Item'"
                                 class="rounded border object-fit-cover" width="42" height="42" alt="">
                            <div class="overflow-hidden">
                                <div class="fw-bold text-truncate"><?= htmlspecialchars($d['nombre_estandar']) ?></div>
                                <div class="text-muted small text-truncate"><?= htmlspecialchars($d['marca']) ?></div>
                            </div>
                        </div>

                        <?php if (!empty($d['mejor_precio'])): ?>
                            <div class="bg-success-subtle text-success-emphasis rounded p-2 mb-2">
                                <div class="small">Mejor precio registrado:</div>
                                <div class="fs-5 fw-bold text-success">$<?= number_format((float)$d['mejor_precio'], 0, ',', '.') ?></div>
                                <div class="small fw-semibold"><i class="bi bi-shop me-1"></i><?= htmlspecialchars($d['mejor_tienda']) ?></div>
                            </div>
                        <?php else: ?>
                            <div class="bg-light text-muted rounded p-2 mb-2 small text-center">
                                Sin compras registradas aún
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between align-items-center small text-muted">
                            <span>Stock en casa:</span>
                            <span class="badge <?= (float)$d['stock_actual'] <= (float)$d['stock_minimo'] ? 'bg-warning text-dark' : 'bg-secondary' ?>">
                                <?= $stockFmt ?> und
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Sección 2: Historial de Compras / Tirillas -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history text-success me-1"></i>Historial de Compras del Hogar</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Establecimiento</th>
                    <th>N° Factura</th>
                    <th class="text-center">Ítems</th>
                    <th class="text-end" title="Valor informativo discriminado en tirilla">Imp. Info.</th>
                    <th class="text-end">Total Tirilla</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($compras)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Aún no has registrado compras. Haz clic en <strong>Registrar Compra / Mercado</strong> para comenzar.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($compras as $c): ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($c['fecha_compra']) ?></td>
                    <td>
                        <div class="fw-semibold"><?= htmlspecialchars($c['tienda_nombre']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($c['sucursal_zona'] ?? '') ?></div>
                    </td>
                    <td class="small font-monospace text-muted"><?= htmlspecialchars($c['numero_factura'] ?? '—') ?></td>
                    <td class="text-center"><span class="badge bg-light text-dark border"><?= (int)$c['total_items'] ?></span></td>
                    <td class="text-end text-muted small">$<?= number_format((float)($c['total_impuestos'] ?? 0), 0, ',', '.') ?></td>
                    <td class="text-end fw-bold text-success">$<?= number_format((float)$c['total_compra'], 0, ',', '.') ?></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-secondary btn-ver-detalle" data-id="<?= (int)$c['id_compra'] ?>" title="Ver detalle">
                            <i class="bi bi-eye"></i>
                        </button>
                        <a href="<?= BASE_URL ?>/compra/editar/<?= (int)$c['id_compra'] ?>" class="btn btn-sm btn-outline-primary" title="Editar ítems / impuestos">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="<?= BASE_URL ?>/compra/delete" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Eliminar esta compra y descontar sus artículos del inventario?');">
                            <?= Security::csrfField() ?>
                            <input type="hidden" name="id_compra" value="<?= (int)$c['id_compra'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar compra">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detalle de Factura -->
<div class="modal fade" id="modalDetalleCompra" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="detTitulo">Detalle de Compra</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detCuerpo">
                <p class="text-muted">Cargando...</p>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.btn-ver-detalle').forEach(btn => {
    btn.addEventListener('click', async () => {
        const id = btn.dataset.id;
        const cuerpo = document.getElementById('detCuerpo');
        cuerpo.innerHTML = '<p class="text-muted">Cargando detalle...</p>';
        new bootstrap.Modal(document.getElementById('modalDetalleCompra')).show();

        const res = await fetch(`${BASE_URL}/compra/detalle/${id}`);
        const json = await res.json();
        if (!json.ok) {
            cuerpo.innerHTML = '<div class="alert alert-danger">No se pudo cargar el detalle.</div>';
            return;
        }

        const c = json.compra;
        const impuestos = Number(c.total_impuestos || 0);
        const total = Number(c.total_compra || 0);

        document.getElementById('detTitulo').textContent = `${c.tienda_nombre} — ${c.fecha_compra}`;

        const rows = c.items.map(it => {
            const cantNum = parseFloat(it.cantidad);
            return `
                <tr>
                    <td>
                        <div class="fw-semibold">${it.nombre_estandar}</div>
                        <div class="text-muted small">${it.marca} (${parseFloat(it.contenido_neto)} ${it.unidad_base})</div>
                    </td>
                    <td class="text-center">${cantNum}</td>
                    <td class="text-end">$${Number(it.precio_unitario).toLocaleString('es-CO')}</td>
                    <td class="text-end text-muted small">$${Number(it.precio_unidad_base).toFixed(2)} / ${it.unidad_base}</td>
                    <td class="text-end fw-bold">$${Number(it.subtotal).toLocaleString('es-CO')}</td>
                </tr>
            `;
        }).join('');

        cuerpo.innerHTML = `
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Cant. / Peso</th>
                            <th class="text-end">Precio Unit.</th>
                            <th class="text-end">Costo Base</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end text-muted">Impuestos discriminados en tirilla (Informativo):</td>
                            <td class="text-end text-muted">$${impuestos.toLocaleString('es-CO')}</td>
                        </tr>
                        <tr class="table-success">
                            <th colspan="4" class="text-end">TOTAL FACTURA / TIRILLA:</th>
                            <th class="text-end fs-5">$${total.toLocaleString('es-CO')}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        `;
    });
});
</script>
