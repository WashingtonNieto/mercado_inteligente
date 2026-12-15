<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-file-earmark-bar-graph text-success me-2"></i>Reportes Mensuales de Mercado</h1>
        <p class="text-muted small mb-0">Consolidado de facturas, ranking de productos más comprados y exportación a Excel</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/reporte/exportarCsv?periodo=<?= htmlspecialchars($periodo) ?>&id_tienda=<?= $idTienda ?>"
           class="btn btn-success btn-sm fw-semibold">
            <i class="bi bi-file-earmark-excel me-1"></i> Exportar CSV / Excel
        </a>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-printer me-1"></i> Imprimir
        </button>
    </div>
</div>

<!-- Filtros del Reporte -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <form method="GET" action="<?= BASE_URL ?>/reporte/index" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold">Mes / Año</label>
                <input type="month" name="periodo" value="<?= htmlspecialchars($periodo) ?>" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label small fw-semibold">Establecimiento</label>
                <select name="id_tienda" class="form-select form-select-sm">
                    <option value="0">Todas las tiendas</option>
                    <?php foreach ($tiendas as $t): ?>
                        <option value="<?= (int)$t['id_tienda'] ?>" <?= $idTienda === (int)$t['id_tienda'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button type="submit" class="btn btn-primary btn-sm">Generar Reporte</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla 1: Ranking de Productos Más Comprados en el Mes -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-trophy text-warning me-1"></i>Top Productos por Gasto en <?= htmlspecialchars($periodo) ?></h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th class="text-center">Cant. Adquirida</th>
                    <th class="text-end">Precio Mín.</th>
                    <th class="text-end">Precio Máx.</th>
                    <th class="text-end">Gasto Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($topProductos)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Sin datos para el filtro seleccionado.</td></tr>
                <?php endif; ?>
                <?php foreach ($topProductos as $tp): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= htmlspecialchars($tp['nombre_estandar']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($tp['marca']) ?></div>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($tp['categoria']) ?></span></td>
                    <td class="text-center fw-semibold"><?= rtrim(rtrim(number_format((float)$tp['cantidad_total'], 3, '.', ''), '0'), '.') ?></td>
                    <td class="text-end text-success">$<?= number_format((float)$tp['precio_min'], 0, ',', '.') ?></td>
                    <td class="text-end text-danger">$<?= number_format((float)$tp['precio_max'], 0, ',', '.') ?></td>
                    <td class="text-end fw-bold">$<?= number_format((float)$tp['gasto_total'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tabla 2: Relación de Facturas / Tirillas del Mes -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-receipt text-success me-1"></i>Detalle de Compras del Periodo</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fecha</th>
                    <th>Tienda</th>
                    <th>N° Factura</th>
                    <th>Registrado por</th>
                    <th class="text-end">Impuestos Info.</th>
                    <th class="text-end">Total Tirilla</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $granTotalMes = 0.0;
                    foreach ($comprasMes as $cm):
                        $granTotalMes += (float) $cm['total_compra'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($cm['fecha_compra']) ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($cm['tienda']) ?></td>
                    <td class="small font-monospace text-muted"><?= htmlspecialchars($cm['numero_factura'] ?? '—') ?></td>
                    <td class="small"><?= htmlspecialchars($cm['comprador']) ?></td>
                    <td class="text-end text-muted small">$<?= number_format((float)$cm['total_impuestos'], 0, ',', '.') ?></td>
                    <td class="text-end fw-bold text-success">$<?= number_format((float)$cm['total_compra'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <?php if (!empty($comprasMes)): ?>
            <tfoot class="table-success">
                <tr>
                    <th colspan="5" class="text-end">TOTAL CONSOLIDADO DEL MES:</th>
                    <th class="text-end fs-5">$<?= number_format($granTotalMes, 0, ',', '.') ?></th>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
