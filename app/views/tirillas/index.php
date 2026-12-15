<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-receipt text-success me-2"></i>Escáner de Tira de Compras (OCR / IA)</h1>
        <p class="text-muted small mb-0">
            Captura o sube la foto de tu recibo POS para homologar automáticamente los productos y cargar el mercado en segundos
        </p>
    </div>
    <span class="badge <?= $usaGeminiApi ? 'bg-success' : 'bg-primary' ?> py-2 px-3">
        <i class="bi <?= $usaGeminiApi ? 'bi-stars' : 'bi-cpu' ?> me-1"></i>
        <?= $usaGeminiApi ? 'Motor Activo: Gemini IA Multimodal' : 'Motor Activo: OCR Local (Tesseract.js)' ?>
    </span>
</div>

<!-- Paso 1: Captura / Subida de la Tirilla -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-7">
                <h2 class="h6 fw-bold mb-2">1. Selecciona o fotografía la tirilla de compra</h2>
                <p class="text-muted small mb-3">
                    Procura que el recibo esté estirado, con buena luz y que se vean claramente los nombres de los productos y la columna de precios.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <label for="inpArchivoTirilla" class="btn btn-success fw-semibold">
                        <i class="bi bi-camera-fill me-1"></i> Tomar Foto / Subir Recibo
                    </label>
                    <input type="file" id="inpArchivoTirilla" accept="image/*" capture="environment" class="d-none">

                    <button type="button" id="btnIniciarFilaManual" class="btn btn-outline-secondary">
                        <i class="bi bi-plus-circle me-1"></i> Cargar Tabla Vacía Manual
                    </button>
                </div>

                <!-- Barra de progreso OCR -->
                <div id="boxProgresoOcr" class="mt-3 d-none">
                    <div class="d-flex align-items-center gap-2 text-success fw-semibold small mb-1">
                        <div class="spinner-border spinner-border-sm" role="status"></div>
                        <span id="lblEstadoOcr">Analizando imagen de la tirilla...</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div id="barProgresoOcr" class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 30%;"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-5 text-center">
                <img id="previewTirilla" src="https://placehold.co/320x160?text=Vista+Previa+Tirilla"
                     class="img-fluid rounded border shadow-sm" style="max-height: 190px; object-fit: contain;" alt="Vista previa">
            </div>
        </div>
    </div>
</div>

<!-- Paso 2: Formulario de Revisión, Homologación y Carga Masiva -->
<form action="<?= BASE_URL ?>/tirilla/guardarMasivo" method="POST" id="formTirillaMasiva" class="d-none">
    <?= Security::csrfField() ?>

    <div class="card border-0 shadow-sm mb-4 border-top border-4 border-success">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-check2-square text-success me-1"></i>2. Verifica Datos de Cabecera y Homologación de Ítems</h2>
            <span class="badge bg-success fs-6" id="badgeTotalTirilla">Total Tirilla: $0</span>
        </div>

        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Supermercado / Establecimiento *</label>
                    <select name="id_tienda" id="selTiendaTirilla" class="form-select" required>
                        <option value="">Selecciona tienda...</option>
                        <?php foreach ($tiendas as $t): ?>
                            <?php if ((int)$t['activo'] === 1): ?>
                                <option value="<?= (int)$t['id_tienda'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Fecha de la Tirilla *</label>
                    <input type="date" name="fecha_compra" id="inpFechaTirilla" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">N° Factura / POS</label>
                    <input type="text" name="numero_factura" id="inpFacturaTirilla" class="form-control" placeholder="Ej. POS-1290">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 26%;">Texto Leído en Tirilla</th>
                            <th style="width: 32%;">Producto en Catálogo (Homologación) *</th>
                            <th class="text-center" style="width: 115px;">Cant. / Peso</th>
                            <th class="text-end" style="width: 135px;">Precio Unit. ($)</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-end">Quitar</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyTirillaItems"></tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="6">
                                <button type="button" id="btnAgregarLineaTirilla" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-plus-lg me-1"></i> Añadir otra línea manualmente
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-semibold align-middle">
                                Impuestos discriminados en tirilla (Informativo $ — no suma al total):
                            </td>
                            <td class="text-end">
                                <input type="number" step="1" min="0" name="total_impuestos" id="inpImpuestosTirilla"
                                       value="0" class="form-control form-control-sm text-end border-primary">
                            </td>
                            <td></td>
                        </tr>
                        <tr class="table-success">
                            <th colspan="4" class="text-end fs-5">TOTAL TIRILLA A CARGAR:</th>
                            <th class="text-end fs-5 text-success" id="lblTotalTirilla">$0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small text-muted">
                <i class="bi bi-lightbulb text-warning me-1"></i>
                Los ítems sin producto asignado se omiten. Los asignados memorizan su alias automáticamente para futuras compras.
            </div>
            <button type="submit" class="btn btn-success btn-lg fw-semibold">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Guardar Compra y Actualizar Inventario
            </button>
        </div>
    </div>
</form>

<!-- Diccionario de Alias Aprendidos -->
<?php if (!empty($aliasList)): ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h2 class="h6 fw-bold mb-0"><i class="bi bi-translate text-primary me-1"></i>Diccionario de Alias Aprendidos (<?= count($aliasList) ?>)</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Texto en Tirilla</th>
                    <th>Producto Asociado</th>
                    <th>Tienda</th>
                    <th class="text-center">Usos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($aliasList as $al): ?>
                <tr>
                    <td class="font-monospace small"><?= htmlspecialchars($al['texto_tirilla']) ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($al['nombre_estandar']) ?> <span class="text-muted small">(<?= htmlspecialchars($al['marca']) ?>)</span></td>
                    <td class="small text-muted"><?= htmlspecialchars($al['tienda_nombre'] ?? 'Todas') ?></td>
                    <td class="text-center"><span class="badge bg-secondary"><?= (int)$al['usos'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Tesseract.js v5 CDN como respaldo OCR offline en navegador -->
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const productosCatalogo = <?= json_encode(array_map(static fn($p) => [
        'id'     => (int) $p['id_producto'],
        'nombre' => $p['nombre_estandar'],
        'marca'  => $p['marca']
    ], $productos), JSON_UNESCAPED_UNICODE) ?>;

    const inpFile = document.getElementById('inpArchivoTirilla');
    const preview = document.getElementById('previewTirilla');
    const boxProg = document.getElementById('boxProgresoOcr');
    const lblEstado = document.getElementById('lblEstadoOcr');
    const barProg = document.getElementById('barProgresoOcr');
    const formMasivo = document.getElementById('formTirillaMasiva');
    const tbodyItems = document.getElementById('tbodyTirillaItems');

    let rowIdx = 0;

    const crearOpcionesProductos = (idSeleccionado = 0) => {
        let html = '<option value="0">-- Omitir / Elegir producto --</option>';
        productosCatalogo.forEach(p => {
            const sel = Number(idSeleccionado) === p.id ? 'selected' : '';
            html += `<option value="${p.id}" ${sel}>${p.nombre} (${p.marca})</option>`;
        });
        return html;
    };

    const recalcularTirilla = () => {
        let suma = 0;
        tbodyItems.querySelectorAll('tr').forEach(tr => {
            const idProd = Number(tr.querySelector('.sel-prod-tirilla').value);
            const cant = parseFloat(tr.querySelector('.inp-cant-tirilla').value) || 0;
            const precio = parseFloat(tr.querySelector('.inp-precio-tirilla').value) || 0;
            const sub = Math.round(cant * precio);
            tr.querySelector('.td-sub-tirilla').textContent = '$' + sub.toLocaleString('es-CO');
            tr.classList.toggle('table-warning', idProd === 0);
            if (idProd > 0) {
                suma += sub;
            }
        });
        document.getElementById('lblTotalTirilla').textContent = '$' + suma.toLocaleString('es-CO');
        document.getElementById('badgeTotalTirilla').textContent = 'Total Tirilla: $' + suma.toLocaleString('es-CO');
    };

    const agregarFilaTirilla = (item = { texto_tirilla: '', id_producto: 0, cantidad: 1, precio_unitario: 0 }) => {
        const idx = rowIdx++;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <input type="text" name="texto_tirilla[${idx}]" value="${(item.texto_tirilla || '').replace(/"/g, '&quot;')}"
                       class="form-control form-control-sm font-monospace" placeholder="Texto en tirilla">
            </td>
            <td>
                <select name="id_producto[${idx}]" class="form-select form-select-sm sel-prod-tirilla">
                    ${crearOpcionesProductos(item.id_producto)}
                </select>
            </td>
            <td>
                <input type="number" step="0.001" min="0.001" name="cantidad[${idx}]" value="${item.cantidad || 1}"
                       class="form-control form-control-sm text-center inp-cant-tirilla">
            </td>
            <td>
                <input type="number" step="1" min="0" name="precio_unitario[${idx}]" value="${item.precio_unitario || 0}"
                       class="form-control form-control-sm text-end inp-precio-tirilla">
            </td>
            <td class="text-end fw-bold td-sub-tirilla">$0</td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger btn-del-tirilla"><i class="bi bi-trash"></i></button>
            </td>
        `;

        tr.querySelector('.sel-prod-tirilla').addEventListener('change', recalcularTirilla);
        tr.querySelector('.inp-cant-tirilla').addEventListener('input', recalcularTirilla);
        tr.querySelector('.inp-precio-tirilla').addEventListener('input', recalcularTirilla);
        tr.querySelector('.btn-del-tirilla').addEventListener('click', () => {
            tr.remove();
            recalcularTirilla();
        });

        tbodyItems.appendChild(tr);
        recalcularTirilla();
    };

    document.getElementById('btnAgregarLineaTirilla').addEventListener('click', () => agregarFilaTirilla());
    document.getElementById('btnIniciarFilaManual').addEventListener('click', () => {
        formMasivo.classList.remove('d-none');
        if (tbodyItems.children.length === 0) agregarFilaTirilla();
    });

    // Parser heurístico de texto plano OCR (Tesseract.js) para tirillas colombianas
    const parsearTextoCrudoOcr = (textoCompleto) => {
        const lineas = textoCompleto.split(/\r?\n/).map(l => l.trim()).filter(l => l.length > 3);
        const itemsDetectados = [];
        const ignorar = /TOTAL|SUBTOTAL|IVA|IMPOCONSUMO|CAMBIO|EFECTIVO|TARJETA|NIT|CAJERO|FACTURA|GRACIAS|AHORRO/i;

        lineas.forEach(linea => {
            if (ignorar.test(linea)) return;
            // Buscar precio al final de la línea (ej. 12.500 o 12500)
            const matchPrecio = linea.match(/\$?\s*(\d{1,3}(?:[.,]\d{3})+|\d{3,6})\s*$/);
            if (matchPrecio) {
                const precioLimpio = parseInt(matchPrecio[1].replace(/[.,]/g, ''), 10);
                const desc = linea.replace(matchPrecio[0], '').trim();
                if (desc.length >= 3 && precioLimpio >= 100) {
                    itemsDetectados.push({
                        texto_tirilla: desc,
                        cantidad: 1,
                        precio_unitario: precioLimpio
                    });
                }
            }
        });
        return itemsDetectados;
    };

    // Procesar imagen seleccionada o capturada
    inpFile.addEventListener('change', async () => {
        const file = inpFile.files[0];
        if (!file) return;

        preview.src = URL.createObjectURL(file);
        boxProg.classList.remove('d-none');
        barProg.style.width = '35%';
        lblEstado.textContent = 'Analizando imagen de la tirilla...';

        const formData = new FormData();
        formData.append('tirilla', file);

        const res = await fetch(`${BASE_URL}/tirilla/analizarImagen`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        });
        const json = await res.json();

        tbodyItems.innerHTML = '';
        rowIdx = 0;

        if (json.ok && json.modo === 'GEMINI_IA') {
            barProg.style.width = '100%';
            lblEstado.textContent = '¡Tirilla interpretada con IA!';
            setTimeout(() => boxProg.classList.add('d-none'), 800);

            if (json.id_tienda > 0) document.getElementById('selTiendaTirilla').value = json.id_tienda;
            if (json.fecha) document.getElementById('inpFechaTirilla').value = json.fecha;
            if (json.numero_factura) document.getElementById('inpFacturaTirilla').value = json.numero_factura;
            document.getElementById('inpImpuestosTirilla').value = json.total_impuestos || 0;

            json.items.forEach(it => agregarFilaTirilla(it));
            formMasivo.classList.remove('d-none');
            return;
        }

        // Respaldo OCR local con Tesseract.js en español
        lblEstado.textContent = 'Ejecutando OCR local en el navegador (español)...';
        barProg.style.width = '60%';

        const worker = await Tesseract.createWorker('spa');
        const ret = await worker.recognize(file);
        await worker.terminate();

        barProg.style.width = '85%';
        lblEstado.textContent = 'Homologando ítems con tu catálogo...';

        const lineasCrudas = parsearTextoCrudoOcr(ret.data.text);
        const idTiendaActual = Number(document.getElementById('selTiendaTirilla').value || 0);

        const resHom = await fetch(`${BASE_URL}/tirilla/homologarLoteOcr`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ id_tienda: idTiendaActual, lineas: lineasCrudas })
        });
        const jsonHom = await resHom.json();

        barProg.style.width = '100%';
        setTimeout(() => boxProg.classList.add('d-none'), 600);

        if (jsonHom.ok && jsonHom.items.length > 0) {
            jsonHom.items.forEach(it => agregarFilaTirilla(it));
        } else {
            agregarFilaTirilla();
            Swal.fire({ icon: 'info', title: 'Revisión manual', text: 'No se detectaron líneas automáticas claras; puedes completarlas en la tabla.' });
        }

        formMasivo.classList.remove('d-none');
    });
});
</script>
