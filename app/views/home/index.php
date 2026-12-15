<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0">
            Dashboard — <?= htmlspecialchars($_SESSION['nombre_hogar']) ?>
        </h1>
        <p class="text-muted small mb-0">
            Resumen estadístico de compras, distribución por tienda y evolución de precios
        </p>
    </div>

    <form method="GET" action="<?= BASE_URL ?>/home/index" class="d-flex align-items-center gap-2">
        <label for="periodo" class="small fw-semibold text-muted mb-0">Mes:</label>
        <input type="month" id="periodo" name="periodo" value="<?= htmlspecialchars($periodo) ?>"
               class="form-control form-control-sm" onchange="this.form.submit()">
        <a href="<?= BASE_URL ?>/reporte/index?periodo=<?= htmlspecialchars($periodo) ?>" class="btn btn-outline-success btn-sm text-nowrap">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Reporte Detallado
        </a>
    </form>
</div>

<!-- 4 Tarjetas KPI Principales -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
            <div class="card-body">
                <div class="text-muted small">Gasto del Mes (<?= htmlspecialchars($periodo) ?>)</div>
                <div class="h4 fw-bold text-success mb-0">$<?= number_format($kpis['gasto_total'], 0, ',', '.') ?></div>
                <div class="small text-muted mt-1"><?= $kpis['total_compras'] ?> compra(s) registrada(s)</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
            <div class="card-body">
                <div class="text-muted small">Ticket Promedio</div>
                <div class="h4 fw-bold text-dark mb-0">$<?= number_format($kpis['ticket_promedio'], 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Por visita al supermercado</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-info">
            <div class="card-body">
                <div class="text-muted small">Impuestos Info. Mes</div>
                <div class="h4 fw-bold text-dark mb-0">$<?= number_format($kpis['impuestos_info'], 0, ',', '.') ?></div>
                <div class="small text-muted mt-1">Discriminados en tirillas</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger position-relative">
            <div class="card-body">
                <div class="text-muted small">Alertas de Despensa</div>
                <div class="h4 fw-bold text-danger mb-0"><?= $kpis['alertas_stock'] ?> ítem(s)</div>
                <a href="<?= BASE_URL ?>/inventario/listaCompras" class="small text-danger fw-semibold stretched-link text-decoration-none">
                    Ver lista de mercado <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Gráficos de Gasto por Categoría y por Tienda -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-pie-chart-fill text-success me-1"></i>Gasto por Categoría (<?= htmlspecialchars($periodo) ?>)</h2>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 270px;">
                <?php if (empty($porCategoria)): ?>
                    <p class="text-muted small mb-0">Sin compras registradas en este mes.</p>
                <?php else: ?>
                    <canvas id="chartCategorias"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-bar-chart-fill text-primary me-1"></i>Gasto por Supermercado / Tienda</h2>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center" style="min-height: 270px;">
                <?php if (empty($porTienda)): ?>
                    <p class="text-muted small mb-0">Sin compras registradas en este mes.</p>
                <?php else: ?>
                    <canvas id="chartTiendas"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Gráfico Interactivo de Evolución de Precio por Producto -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-graph-up-arrow text-success me-1"></i>Evolución Histórica de Precios por Producto</h2>
        <select id="selProductoGrafica" class="form-select form-select-sm" style="max-width: 340px;">
            <option value="">Selecciona un producto para ver su curva...</option>
            <?php foreach ($productos as $p): ?>
                <option value="<?= (int)$p['id_producto'] ?>">
                    <?= htmlspecialchars($p['nombre_estandar']) ?> (<?= htmlspecialchars($p['marca']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="card-body" style="min-height: 260px;">
        <div id="msgGraficaProducto" class="text-center text-muted small py-5">
            Elige un producto arriba para comparar su comportamiento de precio en los diferentes supermercados.
        </div>
        <canvas id="chartEvolucionPrecio" class="d-none" style="max-height: 290px;"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dataCat = <?= json_encode($porCategoria, JSON_UNESCAPED_UNICODE) ?>;
    const dataTnd = <?= json_encode($porTienda, JSON_UNESCAPED_UNICODE) ?>;

    // 1. Gráfico de Categorías
    if (dataCat.length > 0 && document.getElementById('chartCategorias')) {
        new Chart(document.getElementById('chartCategorias'), {
            type: 'doughnut',
            data: {
                labels: dataCat.map(r => r.categoria),
                datasets: [{
                    data: dataCat.map(r => Number(r.total)),
                    backgroundColor: ['#198754', '#0d6efd', '#ffc107', '#dc3545', '#6f42c1', '#20c997', '#fd7e14']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // 2. Gráfico por Tienda
    if (dataTnd.length > 0 && document.getElementById('chartTiendas')) {
        new Chart(document.getElementById('chartTiendas'), {
            type: 'bar',
            data: {
                labels: dataTnd.map(r => r.tienda),
                datasets: [{
                    label: 'Total Gastado ($)',
                    data: dataTnd.map(r => Number(r.total)),
                    backgroundColor: '#198754',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: val => '$' + Number(val).toLocaleString('es-CO') }
                    }
                }
            }
        });
    }

    // 3. Curva dinámica de evolución de precio por producto
    const selProd = document.getElementById('selProductoGrafica');
    const msgGraf = document.getElementById('msgGraficaProducto');
    const canvasEvol = document.getElementById('chartEvolucionPrecio');
    let chartEvolInstance = null;

    selProd.addEventListener('change', async () => {
        const idProd = selProd.value;
        if (!idProd) {
            canvasEvol.classList.add('d-none');
            msgGraf.classList.remove('d-none');
            msgGraf.textContent = 'Elige un producto arriba para comparar su comportamiento de precio.';
            return;
        }

        const res = await fetch(`${BASE_URL}/reporte/evolucionProducto/${idProd}`);
        const json = await res.json();

        if (!json.ok || json.serie.length === 0) {
            canvasEvol.classList.add('d-none');
            msgGraf.classList.remove('d-none');
            msgGraf.textContent = 'Este producto aún no tiene registros de precio en compras o cotizaciones.';
            return;
        }

        msgGraf.classList.add('d-none');
        canvasEvol.classList.remove('d-none');

        if (chartEvolInstance) chartEvolInstance.destroy();

        const labels = json.serie.map(s => `${s.fecha_compra} (${s.tienda})`);
        const valores = json.serie.map(s => Number(s.precio_unitario));

        chartEvolInstance = new Chart(canvasEvol, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Precio Unitario ($)',
                    data: valores,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.15)',
                    fill: true,
                    tension: 0.25,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        ticks: { callback: val => '$' + Number(val).toLocaleString('es-CO') }
                    }
                }
            }
        });
    });

    // Cargar automáticamente el primer producto si existe
    if (selProd.options.length > 1) {
        selProd.selectedIndex = 1;
        selProd.dispatchEvent(new Event('change'));
    }
});
</script>
