<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-list-check text-warning-emphasis me-2"></i>Lista Sugerida de Mercado</h1>
        <p class="text-muted small mb-0">Artículos agotados o por debajo del stock mínimo configurado en tu hogar</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-printer me-1"></i> Imprimir / PDF
        </button>
        <a href="<?= BASE_URL ?>/inventario/index" class="btn btn-success btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver a Despensa
        </a>
    </div>
</div>

<?php if (empty($faltantes)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-check2-circle text-success display-4"></i>
            <h2 class="h5 fw-bold mt-3">¡Tu despensa está al día!</h2>
            <p class="text-muted mb-0">No tienes productos agotados ni por debajo del stock mínimo.</p>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;">Check</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th class="text-center">En Casa / Mín.</th>
                        <th class="text-center">Sugerido Comprar</th>
                        <th>Mejor Precio Referencia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalEstimado = 0.0;
                        foreach ($faltantes as $f):
                            $actual = (float) $f['stock_actual'];
                            $minimo = (float) $f['stock_minimo'];
                            $sugerido = max(1.0, ceil(($minimo - $actual) + 1));
                            $precioRef = (float) ($f['mejor_precio'] ?? 0);
                            $totalEstimado += ($precioRef * $sugerido);
                    ?>
                    <tr>
                        <td>
                            <input class="form-check-input fs-5 check-item-mercado" type="checkbox">
                        </td>
                        <td>
                            <div class="fw-bold item-nombre"><?= htmlspecialchars($f['nombre_estandar']) ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($f['marca']) ?></div>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($f['categoria']) ?></span></td>
                        <td class="text-center">
                            <span class="badge <?= $f['estado_stock'] === 'AGOTADO' ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                <?= rtrim(rtrim((string)$actual, '0'), '.') ?: '0' ?> / <?= rtrim(rtrim((string)$minimo, '0'), '.') ?: '0' ?>
                            </span>
                        </td>
                        <td class="text-center fw-bold text-success fs-5">
                            +<?= $sugerido ?> <span class="small fw-normal text-muted">und</span>
                        </td>
                        <td>
                            <?php if ($precioRef > 0): ?>
                                <div class="fw-semibold text-dark">$<?= number_format($precioRef, 0, ',', '.') ?> c/u</div>
                                <div class="small text-success"><i class="bi bi-shop me-1"></i><?= htmlspecialchars($f['mejor_tienda']) ?></div>
                            <?php else: ?>
                                <span class="text-muted small">Sin historial de precio aún</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <?php if ($totalEstimado > 0): ?>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Presupuesto estimado según mejores precios históricos:</td>
                        <td class="fw-bold text-success fs-5">$<?= number_format($totalEstimado, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <script>
    document.querySelectorAll('.check-item-mercado').forEach(chk => {
        chk.addEventListener('change', () => {
            const tr = chk.closest('tr');
            tr.classList.toggle('table-success', chk.checked);
            tr.querySelector('.item-nombre').classList.toggle('text-decoration-line-through', chk.checked);
        });
    });
    </script>
<?php endif; ?>
