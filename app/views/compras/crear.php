<?php
$esEdicion = !empty($compra);
$actionUrl = $esEdicion ? BASE_URL . '/compra/update' : BASE_URL . '/compra/store';
$impuestosActual = $esEdicion ? (float) ($compra['total_impuestos'] ?? 0) : 0;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0">
            <i class="bi bi-cart-plus text-success me-2"></i>
            <?= $esEdicion ? 'Editar Compra #' . (int)$compra['id_compra'] : 'Registrar Compra / Verificar Precios' ?>
        </h1>
        <p class="text-muted small mb-0">
            <?= $esEdicion
                ? 'Modifica cantidades o pesos (ej. 0.342), ajusta precios, agrega o elimina artículos y registra los impuestos de tu tirilla'
                : 'Compara contra tu mejor precio histórico mientras agregas artículos o pesos de balanza al carrito' ?>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/compra/index" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Volver a Compras
    </a>
</div>

<form action="<?= $actionUrl ?>" method="POST" id="formCompra">
    <?= Security::csrfField() ?>
    <?php if ($esEdicion): ?>
        <input type="hidden" name="id_compra" value="<?= (int)$compra['id_compra'] ?>">
    <?php endif; ?>

    <!-- Cabecera de la Compra -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Supermercado / Tienda *</label>
                    <select name="id_tienda" class="form-select" required>
                        <option value="">Selecciona tienda...</option>
                        <?php foreach ($tiendas as $t): ?>
                            <?php if ((int)$t['activo'] === 1 || ($esEdicion && (int)$t['id_tienda'] === (int)$compra['id_tienda'])): ?>
                                <option value="<?= (int)$t['id_tienda'] ?>"
                                    <?= ($esEdicion && (int)$t['id_tienda'] === (int)$compra['id_tienda']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['nombre']) ?> <?= $t['sucursal_zona'] ? '(' . htmlspecialchars($t['sucursal_zona']) . ')' : '' ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Fecha de compra *</label>
                    <input type="date" name="fecha_compra" class="form-control"
                           value="<?= $esEdicion ? htmlspecialchars($compra['fecha_compra']) : date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">N° Tirilla / Factura (Opcional)</label>
                    <input type="text" name="numero_factura" class="form-control"
                           value="<?= $esEdicion ? htmlspecialchars($compra['numero_factura'] ?? '') : '' ?>"
                           placeholder="Ej. POS-00482">
                </div>
            </div>
        </div>
    </div>

    <!-- Asistente Rápido para Agregar Ítems y Comparar Precio en Vivo -->
    <div class="card border-0 shadow-sm mb-4 border-start border-4 border-success">
        <div class="card-header bg-white py-3">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-search-heart text-success me-1"></i>Adicionar Artículo y Verificar Precio</h2>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Producto del catálogo</label>
                    <select id="sel_producto" class="form-select">
                        <option value="">Elige un producto...</option>
                        <?php foreach ($productos as $p): ?>
                            <option value="<?= (int)$p['id_producto'] ?>"
                                    data-nombre="<?= htmlspecialchars($p['nombre_estandar']) ?>"
                                    data-marca="<?= htmlspecialchars($p['marca']) ?>"
                                    data-neto="<?= (float)$p['contenido_neto'] ?>"
                                    data-unidad="<?= htmlspecialchars($p['unidad_base']) ?>">
                                <?= htmlspecialchars($p['nombre_estandar']) ?> (<?= htmlspecialchars($p['marca']) ?> - <?= rtrim(rtrim((string)$p['contenido_neto'], '0'), '.') ?><?= $p['unidad_base'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold">Cant. / Peso</label>
                    <input type="number" step="0.001" min="0.001" id="inp_cantidad" class="form-control" value="1" placeholder="Ej. 0.342">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold">Precio Unit. / Kilo ($)</label>
                    <input type="number" step="1" min="1" id="inp_precio" class="form-control" placeholder="Ej. 18500">
                </div>
                <div class="col-12 col-md-2 d-grid">
                    <button type="button" id="btnAgregarLinea" class="btn btn-success fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Adicionar
                    </button>
                </div>
            </div>

            <div id="panelComparativa" class="alert alert-light border mt-3 mb-0 d-none">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div id="infoMejorPrecio" class="small"></div>
                    <div id="infoStockCasa" class="small"></div>
                </div>
                <div id="semaforoPrecio" class="mt-2 fw-semibold small"></div>
            </div>
        </div>
    </div>

    <!-- Tabla de Ítems + Cuadre de Impuestos Informativos de Tirilla -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-cart3 text-success me-1"></i>Artículos de la Tirilla (Editables)</h2>
            <span class="badge bg-success-subtle text-success border border-success fs-6" id="totalCompraBadge">Total Tirilla: $0</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="tablaCarrito">
                <thead class="table-light">
                    <tr>
                        <th>Producto</th>
                        <th class="text-center" style="width: 125px;">Cant. / Peso</th>
                        <th class="text-end" style="width: 145px;">Precio Unit. ($)</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-center" title="Solo cotización en góndola sin sumar al stock">Solo Cotiz.</th>
                        <th class="text-end">Borrar</th>
                    </tr>
                </thead>
                <tbody id="tbodyCarrito">
                    <tr id="filaVacia" class="<?= $esEdicion && !empty($compra['items']) ? 'd-none' : '' ?>">
                        <td colspan="6" class="text-center text-muted py-4">
                            Aún no has agregado productos a la lista.
                        </td>
                    </tr>

                    <?php if ($esEdicion && !empty($compra['items'])): ?>
                        <?php foreach ($compra['items'] as $idx => $it): ?>
                            <?php
                                $cantFmt = rtrim(rtrim(number_format((float)$it['cantidad'], 3, '.', ''), '0'), '.');
                                if ($cantFmt === '') $cantFmt = '0';
                            ?>
                            <tr data-linea="<?= $idx ?>">
                                <td>
                                    <input type="hidden" name="id_producto[<?= $idx ?>]" value="<?= (int)$it['id_producto'] ?>">
                                    <div class="fw-semibold"><?= htmlspecialchars($it['nombre_estandar']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($it['marca']) ?></div>
                                </td>
                                <td>
                                    <input type="number" step="0.001" min="0.001" name="cantidad[<?= $idx ?>]"
                                           value="<?= $cantFmt ?>" class="form-control form-control-sm text-center inp-row-cant" required>
                                </td>
                                <td>
                                    <input type="number" step="1" min="1" name="precio_unitario[<?= $idx ?>]"
                                           value="<?= (float)$it['precio_unitario'] ?>" class="form-control form-control-sm text-end inp-row-precio" required>
                                </td>
                                <td class="text-end fw-bold td-subtotal">$<?= number_format((float)$it['subtotal'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <input type="checkbox" name="es_solo_cotizacion[<?= $idx ?>]" value="1"
                                           class="form-check-input" <?= (int)$it['es_solo_cotizacion'] === 1 ? 'checked' : '' ?>>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-quitar" title="Borrar ítem">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="3" class="text-end text-muted fw-semibold">Subtotal Artículos:</td>
                        <td class="text-end fw-bold" id="subtotalArticulosLabel">$0</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end fw-semibold align-middle">
                            <label for="inp_impuestos" class="mb-0">
                                <i class="bi bi-info-circle text-primary me-1"></i>Impuestos discriminados en tirilla (Informativo $):
                            </label>
                        </td>
                        <td class="text-end" style="width: 170px;">
                            <input type="number" step="1" min="0" name="total_impuestos" id="inp_impuestos"
                                   value="<?= $impuestosActual ?>" class="form-control form-control-sm text-end border-primary">
                        </td>
                        <td colspan="2" class="small text-muted align-middle">Ya incluido en precios (no suma al total)</td>
                    </tr>
                    <tr class="table-success">
                        <td colspan="3" class="text-end fw-bold fs-5">TOTAL FACTURA / TIRILLA:</td>
                        <td class="text-end fw-bold fs-5 text-success" id="totalCompraLabel">$0</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <div class="text-muted small">
                <i class="bi bi-info-circle me-1"></i>
                <?= $esEdicion
                    ? 'Al actualizar, el sistema ajusta automáticamente las diferencias en el inventario de tu hogar.'
                    : 'Al guardar, los ítems comprados sumarán automáticamente al inventario de tu hogar.' ?>
            </div>
            <button type="submit" class="btn btn-success btn-lg fw-semibold" id="btnGuardarCompra">
                <i class="bi bi-check2-circle me-1"></i>
                <?= $esEdicion ? 'Actualizar Compra y Recalcular Stock' : 'Guardar Compra y Actualizar Stock' ?>
            </button>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const selProd = document.getElementById('sel_producto');
    const inpCant = document.getElementById('inp_cantidad');
    const inpPrecio = document.getElementById('inp_precio');
    const inpImpuestos = document.getElementById('inp_impuestos');
    const panelComp = document.getElementById('panelComparativa');
    const infoMejor = document.getElementById('infoMejorPrecio');
    const infoStock = document.getElementById('infoStockCasa');
    const semaforo = document.getElementById('semaforoPrecio');
    const tbody = document.getElementById('tbodyCarrito');
    const filaVacia = document.getElementById('filaVacia');
    const subtotalLabel = document.getElementById('subtotalArticulosLabel');
    const totalLabel = document.getElementById('totalCompraLabel');
    const totalBadge = document.getElementById('totalCompraBadge');
    const btnGuardar = document.getElementById('btnGuardarCompra');

    let mejorBaseActual = null;
    let mejorTiendaActual = '';
    let mejorPrecioActual = 0;
    let lineaIndex = tbody.querySelectorAll('tr[data-linea]').length;

    selProd.addEventListener('change', async () => {
        const idProd = selProd.value;
        mejorBaseActual = null;
        semaforo.innerHTML = '';

        if (!idProd) {
            panelComp.classList.add('d-none');
            return;
        }

        panelComp.classList.remove('d-none');
        infoMejor.innerHTML = 'Consultando historial de precios...';
        infoStock.innerHTML = '';

        const res = await fetch(`${BASE_URL}/compra/comparativa/${idProd}`);
        const json = await res.json();

        if (json.ok) {
            const { mejor, stock } = json.data;
            const stockActualNum = parseFloat(stock.stock_actual) || 0;
            const stockMinNum = parseFloat(stock.stock_minimo) || 0;
            infoStock.innerHTML = `<span class="badge bg-secondary">En despensa: ${stockActualNum} und (Mín: ${stockMinNum})</span>`;

            if (mejor) {
                mejorBaseActual = parseFloat(mejor.mejor_precio_unidad_base);
                mejorTiendaActual = mejor.tienda;
                mejorPrecioActual = parseFloat(mejor.mejor_precio);
                infoMejor.innerHTML = `<i class="bi bi-trophy-fill text-warning me-1"></i>Mejor precio histórico: <strong>$${mejorPrecioActual.toLocaleString('es-CO')}</strong> en <strong>${mejorTiendaActual}</strong> (${mejor.fecha_registro})`;
            } else {
                infoMejor.innerHTML = `<i class="bi bi-sparkles text-primary me-1"></i>Primer registro de precio para este producto.`;
            }
            evaluarSemaforoPrecio();
        }
    });

    const evaluarSemaforoPrecio = () => {
        const opt = selProd.options[selProd.selectedIndex];
        const precioDigitado = parseFloat(inpPrecio.value);
        if (!opt || !opt.value || !precioDigitado || precioDigitado <= 0 || mejorBaseActual === null) {
            semaforo.innerHTML = '';
            return;
        }

        const neto = parseFloat(opt.dataset.neto) || 1;
        const baseDigitado = precioDigitado / neto;

        if (baseDigitado < mejorBaseActual) {
            semaforo.innerHTML = `<span class="text-success"><i class="bi bi-arrow-down-circle-fill me-1"></i>¡EXCELENTE PRECIO! Supera el récord anterior de $${mejorPrecioActual.toLocaleString('es-CO')} en ${mejorTiendaActual}.</span>`;
        } else if (baseDigitado === mejorBaseActual) {
            semaforo.innerHTML = `<span class="text-primary"><i class="bi bi-check-circle-fill me-1"></i>Iguala el mejor precio histórico registrado (${mejorTiendaActual}).</span>`;
        } else {
            const diff = precioDigitado - mejorPrecioActual;
            semaforo.innerHTML = `<span class="text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Atención: Cuesta $${diff.toLocaleString('es-CO')} más que en ${mejorTiendaActual} ($${mejorPrecioActual.toLocaleString('es-CO')}).</span>`;
        }
    };

    inpPrecio.addEventListener('input', evaluarSemaforoPrecio);

    const recalcularTotal = () => {
        let subtotalArticulos = 0;
        const filas = tbody.querySelectorAll('tr[data-linea]');
        filas.forEach(tr => {
            const c = parseFloat(tr.querySelector('.inp-row-cant').value) || 0;
            const p = parseFloat(tr.querySelector('.inp-row-precio').value) || 0;
            const sub = Math.round(c * p);
            tr.querySelector('.td-subtotal').textContent = '$' + sub.toLocaleString('es-CO');
            subtotalArticulos += sub;
        });

        // El impuesto es informativo (ya viene incluido en los precios de estante)
        const granTotal = subtotalArticulos;

        subtotalLabel.textContent = '$' + subtotalArticulos.toLocaleString('es-CO');
        totalLabel.textContent = '$' + granTotal.toLocaleString('es-CO');
        totalBadge.textContent = 'Total Tirilla: $' + granTotal.toLocaleString('es-CO');
        btnGuardar.disabled = filas.length === 0;
        filaVacia.classList.toggle('d-none', filas.length > 0);
    };

    // Vincular eventos a filas precargadas (en modo Edición)
    tbody.querySelectorAll('tr[data-linea]').forEach(tr => {
        tr.querySelector('.inp-row-cant').addEventListener('input', recalcularTotal);
        tr.querySelector('.inp-row-precio').addEventListener('input', recalcularTotal);
        tr.querySelector('.btn-quitar').addEventListener('click', () => {
            tr.remove();
            recalcularTotal();
        });
    });

    inpImpuestos.addEventListener('input', recalcularTotal);

    document.getElementById('btnAgregarLinea').addEventListener('click', () => {
        const opt = selProd.options[selProd.selectedIndex];
        const cant = parseFloat(inpCant.value);
        const precio = parseFloat(inpPrecio.value);

        if (!opt || !opt.value || !cant || cant <= 0 || !precio || precio <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Selecciona producto, cantidad/peso y precio válido',
                toast: true,
                position: 'top-end',
                timer: 2500,
                showConfirmButton: false
            });
            return;
        }

        const idx = lineaIndex++;
        const subInicial = Math.round(cant * precio);
        const tr = document.createElement('tr');
        tr.dataset.linea = idx;
        tr.innerHTML = `
            <td>
                <input type="hidden" name="id_producto[${idx}]" value="${opt.value}">
                <div class="fw-semibold">${opt.dataset.nombre}</div>
                <div class="text-muted small">${opt.dataset.marca}</div>
            </td>
            <td>
                <input type="number" step="0.001" min="0.001" name="cantidad[${idx}]" value="${cant}" class="form-control form-control-sm text-center inp-row-cant" required>
            </td>
            <td>
                <input type="number" step="1" min="1" name="precio_unitario[${idx}]" value="${precio}" class="form-control form-control-sm text-end inp-row-precio" required>
            </td>
            <td class="text-end fw-bold td-subtotal">$${subInicial.toLocaleString('es-CO')}</td>
            <td class="text-center">
                <input type="checkbox" name="es_solo_cotizacion[${idx}]" value="1" class="form-check-input">
            </td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger btn-quitar" title="Borrar ítem"><i class="bi bi-trash"></i></button>
            </td>
        `;

        tr.querySelector('.inp-row-cant').addEventListener('input', recalcularTotal);
        tr.querySelector('.inp-row-precio').addEventListener('input', recalcularTotal);
        tr.querySelector('.btn-quitar').addEventListener('click', () => {
            tr.remove();
            recalcularTotal();
        });

        tbody.appendChild(tr);
        recalcularTotal();

        selProd.value = '';
        inpCant.value = '1';
        inpPrecio.value = '';
        panelComp.classList.add('d-none');
    });

    // Calcular totales iniciales al cargar la página
    recalcularTotal();
});
</script>
