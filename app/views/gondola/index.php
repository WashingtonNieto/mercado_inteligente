<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-upc-scan text-success me-2"></i>Modo Góndola — Consulta en Vivo</h1>
        <p class="text-muted small mb-0">Escanea código de barras, toma foto del artículo o búscalo para ver el mejor precio y tu stock</p>
    </div>
    <a href="<?= BASE_URL ?>/compra/crear" class="btn btn-outline-success btn-sm">
        <i class="bi bi-cart-plus me-1"></i> Ir a Factura Completa
    </a>
</div>

<div class="row g-4">
    <!-- Columna Izquierda: Cámara Escáner / Foto + Selector Manual -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-camera-video text-success me-1"></i>Lector de Código de Barras</span>
                <button type="button" id="btnToggleCamara" class="btn btn-success btn-sm">
                    <i class="bi bi-camera-fill me-1"></i> Activar Cámara
                </button>
            </div>
            <div class="card-body">
                <!-- Contenedor del visor de cámara html5-qrcode -->
                <div id="reader" class="rounded overflow-hidden bg-dark text-white text-center" style="min-height: 220px;">
                    <div class="py-5 px-3 text-muted small" id="readerPlaceholder">
                        <i class="bi bi-upc-scan fs-1 d-block mb-2 text-success"></i>
                        Presiona <strong>Activar Cámara</strong> para apuntar al código de barras del producto en el supermercado.
                    </div>
                </div>

                <!-- Ingreso manual de código de barras -->
                <div class="input-group input-group-sm mt-3">
                    <span class="input-group-text bg-white"><i class="bi bi-upc"></i></span>
                    <input type="text" id="inpCodigoManual" class="form-control" placeholder="O digita el código EAN (ej. 770...)">
                    <button class="btn btn-outline-success" type="button" id="btnBuscarCodigoManual">Buscar</button>
                </div>
            </div>
        </div>

        <!-- Selección Rápida o Captura de Foto Directa -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <span class="fw-bold"><i class="bi bi-camera text-primary me-1"></i>Búsqueda o Foto de Producto</span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Elegir producto del catálogo</label>
                    <select id="selGondolaProducto" class="form-select">
                        <option value="">Selecciona un artículo...</option>
                        <?php foreach ($productos as $p): ?>
                            <option value="<?= (int)$p['id_producto'] ?>">
                                <?= htmlspecialchars($p['nombre_estandar']) ?> (<?= htmlspecialchars($p['marca']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="border-top pt-3">
                    <label for="inpFotoGondola" class="btn btn-outline-primary w-100 fw-semibold">
                        <i class="bi bi-camera-fill me-1"></i> Tomar Foto del Producto / Etiqueta
                    </label>
                    <input type="file" id="inpFotoGondola" accept="image/*" capture="environment" class="d-none">
                    <div class="form-text small text-center">
                        Abre la cámara trasera en móvil para guardar la foto del artículo seleccionado.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna Derecha: Resultado en Vivo (Mejor Precio, Ranking Tiendas y Stock en Casa) -->
    <div class="col-lg-7">
        <!-- Alerta cuando un código de barras escaneado aún no existe en catálogo -->
        <div id="boxCodigoNoEncontrado" class="card border-warning shadow-sm mb-3 d-none">
            <div class="card-body">
                <h2 class="h6 fw-bold text-warning-emphasis">
                    <i class="bi bi-question-circle-fill me-1"></i>Código no asociado: <code id="lblCodigoNuevo"></code>
                </h2>
                <p class="small text-muted mb-2">
                    Este código de barras aún no está vinculado. Selecciona a qué producto de tu catálogo pertenece para recordarlo siempre:
                </p>
                <div class="row g-2">
                    <div class="col-8">
                        <select id="selVincularProd" class="form-select form-select-sm">
                            <option value="">Elige producto existente...</option>
                            <?php foreach ($productos as $p): ?>
                                <option value="<?= (int)$p['id_producto'] ?>"><?= htmlspecialchars($p['nombre_estandar']) ?> (<?= htmlspecialchars($p['marca']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-4 d-grid">
                        <button type="button" id="btnVincularCodigo" class="btn btn-warning btn-sm fw-semibold">Vincular</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ficha Comparativa del Producto Activo -->
        <div id="fichaResultado" class="card border-0 shadow-sm d-none">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <img id="resImagen" src="" onerror="this.src='https://placehold.co/72x72?text=Item'"
                         class="rounded border object-fit-cover" width="72" height="72" alt="">
                    <div class="flex-grow-1">
                        <span class="badge bg-light text-dark border mb-1" id="resCategoria"></span>
                        <h2 class="h5 fw-bold mb-0" id="resNombre"></h2>
                        <div class="text-muted small" id="resSubtitulo"></div>
                    </div>
                </div>

                <!-- Tarjetas de Stock en Casa vs Mejor Precio Histórico -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="small text-muted fw-semibold"><i class="bi bi-house-check me-1"></i>Inventario en Casa</div>
                            <div class="fs-3 fw-bold my-1" id="resStockValor">0</div>
                            <div id="resStockBadge"></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-success-subtle border border-success h-100">
                            <div class="small text-success-emphasis fw-semibold"><i class="bi bi-trophy-fill text-warning me-1"></i>Mejor Precio Registrado</div>
                            <div class="fs-3 fw-bold text-success my-1" id="resMejorPrecio">—</div>
                            <div class="small fw-semibold text-success-emphasis" id="resMejorTienda">Sin compras previas</div>
                        </div>
                    </div>
                </div>

                <!-- Simulador de Precio en Góndola + Guardar Cotización o Compra Rápida -->
                <div class="bg-light p-3 rounded-3 border mb-4">
                    <h3 class="h6 fw-bold mb-2"><i class="bi bi-calculator text-success me-1"></i>Comparar Precio que ves en el Estante</h3>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label small mb-1">Tienda actual *</label>
                            <select id="gondolaTienda" class="form-select form-select-sm">
                                <option value="">Selecciona tienda...</option>
                                <?php foreach ($tiendas as $t): ?>
                                    <?php if ((int)$t['activo'] === 1): ?>
                                        <option value="<?= (int)$t['id_tienda'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label small mb-1">Precio en góndola ($)</label>
                            <input type="number" id="gondolaPrecio" class="form-control form-control-sm" placeholder="Ej. 4500">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small mb-1">Cant. / Peso</label>
                            <input type="number" step="0.001" min="0.001" id="gondolaCant" class="form-control form-control-sm" value="1">
                        </div>
                    </div>

                    <div id="gondolaVeredicto" class="mt-2 small fw-semibold"></div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="button" id="btnGuardarSoloCotiz" class="btn btn-outline-success btn-sm fw-semibold">
                            <i class="bi bi-bookmark-plus me-1"></i> Guardar Solo Precio (Cotización)
                        </button>
                        <button type="button" id="btnGuardarCompraRapida" class="btn btn-success btn-sm fw-semibold">
                            <i class="bi bi-cart-check me-1"></i> Comprar y Sumar al Stock
                        </button>
                    </div>
                </div>

                <!-- Historial de Precios por Tienda -->
                <h3 class="h6 fw-bold mb-2">Comparativa de Precios en Diferentes Tiendas</h3>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Establecimiento</th>
                                <th>Fecha</th>
                                <th class="text-end">Precio</th>
                                <th class="text-end">Costo Base</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyHistoricoGondola"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Estado inicial vacío -->
        <div id="estadoInicialGondola" class="card border-0 shadow-sm">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-phone-vibrate display-4 text-success mb-3 d-block"></i>
                <h2 class="h5 fw-bold text-dark">Listo para escanear en el pasillo</h2>
                <p class="small mb-0">
                    Escanea un código de barras o elige un producto de tu catálogo para consultar inmediatamente dónde lo compraste más barato y cuánto queda en casa.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Librería ligera html5-qrcode para lectura de códigos de barras desde navegador -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const BASE_URL = '<?= BASE_URL ?>';
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const btnCam = document.getElementById('btnToggleCamara');
    const readerPlaceholder = document.getElementById('readerPlaceholder');
    const selGondolaProd = document.getElementById('selGondolaProducto');
    const inpFoto = document.getElementById('inpFotoGondola');

    const boxNoEncontrado = document.getElementById('boxCodigoNoEncontrado');
    const fichaResultado = document.getElementById('fichaResultado');
    const estadoInicial = document.getElementById('estadoInicialGondola');

    let html5QrCode = null;
    let camaraActiva = false;
    let productoActual = null;
    let mejorPrecioBaseActual = null;
    let mejorPrecioUnitActual = 0;
    let mejorTiendaNombre = '';
    let ultimoCodigoEscaneado = '';

// 1. Encender / Apagar Cámara Escáner (Optimizado para EAN-13 en móvil)
    btnCam.addEventListener('click', async () => {
        if (!camaraActiva) {
            try {
                ultimoCodigoEscaneado = '';
                readerPlaceholder.classList.add('d-none');
                html5QrCode = new Html5Qrcode("reader", {
                    formatsToSupport: [
                        Html5QrcodeSupportedFormats.EAN_13,
                        Html5QrcodeSupportedFormats.EAN_8,
                        Html5QrcodeSupportedFormats.UPC_A,
                        Html5QrcodeSupportedFormats.CODE_128
                    ]
                });
                await html5QrCode.start(
                    { facingMode: "environment" },
                    {
                        fps: 10,
                        qrbox: { width: 280, height: 110 }
                    },
                    async (decodedText) => {
                        if (decodedText !== ultimoCodigoEscaneado) {
                            ultimoCodigoEscaneado = decodedText;
                            document.getElementById('inpCodigoManual').value = decodedText;
                            await detenerCamara();
                            Swal.fire({
                                icon: 'info',
                                title: 'Código detectado',
                                text: decodedText,
                                timer: 1200,
                                showConfirmButton: false
                            });
                            consultarPorCodigo(decodedText);
                        }
                    }
                );
                camaraActiva = true;
                btnCam.className = 'btn btn-danger btn-sm';
                btnCam.innerHTML = '<i class="bi bi-stop-circle me-1"></i> Detener Cámara';
            } catch (err) {
                readerPlaceholder.classList.remove('d-none');
                Swal.fire({
                    icon: 'warning',
                    title: 'No se pudo acceder a la cámara',
                    text: 'Verifica los permisos del navegador o usa HTTPS en dispositivos móviles.'
                });
            }
        } else {
            await detenerCamara();
        }
    });

    const detenerCamara = async () => {
        if (html5QrCode && camaraActiva) {
            try {
                await html5QrCode.stop();
                html5QrCode.clear();
            } catch (e) {}
            camaraActiva = false;
            btnCam.className = 'btn btn-success btn-sm';
            btnCam.innerHTML = '<i class="bi bi-camera-fill me-1"></i> Activar Cámara';
            readerPlaceholder.classList.remove('d-none');
        }
    };

    // 2. Búsqueda por código de barras (escáner o manual) con diagnóstico de errores
    const consultarPorCodigo = async (codigo) => {
        if (!codigo) return;
        try {
            const url = '<?= BASE_URL ?>/gondola/buscarCodigo?codigo=' + encodeURIComponent(codigo);
            const res = await fetch(url);
            const text = await res.text();

            if (!res.ok) {
                throw new Error('HTTP ' + res.status + ': ' + text.slice(0, 120));
            }

            const json = JSON.parse(text);
            estadoInicial.classList.add('d-none');

            if (json.ok && json.encontrado) {
                boxNoEncontrado.classList.add('d-none');
                selGondolaProd.value = json.producto.id_producto;
                renderizarFicha(json.producto, json.comparativa);
            } else {
                fichaResultado.classList.add('d-none');
                boxNoEncontrado.classList.remove('d-none');
                document.getElementById('lblCodigoNuevo').textContent = codigo;
            }
        } catch (err) {
            Swal.fire({
                icon: 'error',
                title: 'Error al consultar el código',
                text: err.message
            });
        }
    };

    // 3. Vincular código de barras nuevo a producto existente
    document.getElementById('btnVincularCodigo').addEventListener('click', async () => {
        const idProd = document.getElementById('selVincularProd').value;
        const codigo = document.getElementById('lblCodigoNuevo').textContent;
        if (!idProd || !codigo) return;

        const body = new URLSearchParams({ id_producto: idProd, codigo_barras: codigo });
        const res = await fetch(`${BASE_URL}/gondola/vincularCodigo`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': csrfToken },
            body: body.toString()
        });
        const json = await res.json();
        if (json.ok) {
            Swal.fire({ icon: 'success', title: json.msg, toast: true, position: 'top-end', timer: 2500, showConfirmButton: false });
            consultarPorCodigo(codigo);
        }
    });

    // 4. Selección manual desde desplegable
    selGondolaProd.addEventListener('change', async () => {
        const idProd = selGondolaProd.value;
        if (!idProd) return;

        boxNoEncontrado.classList.add('d-none');
        estadoInicial.classList.add('d-none');

        const res = await fetch(`${BASE_URL}/gondola/fichaProducto/${idProd}`);
        const json = await res.json();
        if (json.ok) {
            renderizarFicha(json.producto, json.comparativa);
        }
    });

    // 5. Renderizar ficha comparativa
    const renderizarFicha = (prod, comp) => {
        productoActual = prod;
        fichaResultado.classList.remove('d-none');

        document.getElementById('resImagen').src = `${BASE_URL}/${prod.ruta_imagen}`;
        document.getElementById('resCategoria').textContent = prod.categoria_nombre || 'Producto';
        document.getElementById('resNombre').textContent = prod.nombre_estandar;
        document.getElementById('resSubtitulo').textContent = `${prod.marca} • ${parseFloat(prod.contenido_neto)} ${prod.unidad_base} ${prod.codigo_barras ? '• EAN: ' + prod.codigo_barras : ''}`;

        const stockAct = parseFloat(comp.stock.stock_actual) || 0;
        const stockMin = parseFloat(comp.stock.stock_minimo) || 0;
        document.getElementById('resStockValor').textContent = `${stockAct} und`;

        const badgeStock = document.getElementById('resStockBadge');
        if (stockAct <= 0) {
            badgeStock.innerHTML = '<span class="badge bg-danger">AGOTADO EN CASA</span>';
        } else if (stockAct <= stockMin) {
            badgeStock.innerHTML = `<span class="badge bg-warning text-dark">STOCK BAJO (Mín: ${stockMin})</span>`;
        } else {
            badgeStock.innerHTML = `<span class="badge bg-success">STOCK ÓPTIMO (Mín: ${stockMin})</span>`;
        }

        if (comp.mejor) {
            mejorPrecioBaseActual = parseFloat(comp.mejor.mejor_precio_unidad_base);
            mejorPrecioUnitActual = parseFloat(comp.mejor.mejor_precio);
            mejorTiendaNombre = comp.mejor.tienda;
            document.getElementById('resMejorPrecio').textContent = '$' + mejorPrecioUnitActual.toLocaleString('es-CO');
            document.getElementById('resMejorTienda').textContent = `${mejorTiendaNombre} (${comp.mejor.fecha_registro})`;
        } else {
            mejorPrecioBaseActual = null;
            document.getElementById('resMejorPrecio').textContent = 'Sin datos';
            document.getElementById('resMejorTienda').textContent = 'Registra el primer precio abajo';
        }

        const tbody = document.getElementById('tbodyHistoricoGondola');
        if (!comp.historico || comp.historico.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted small py-3">Sin registros históricos todavía.</td></tr>';
        } else {
            tbody.innerHTML = comp.historico.map((h, i) => `
                <tr class="${i === 0 ? 'table-success fw-semibold' : ''}">
                    <td>${h.tienda} ${i === 0 ? '<span class="badge bg-success ms-1">Mejor</span>' : ''}</td>
                    <td class="small text-muted">${h.fecha_compra}</td>
                    <td class="text-end">$${Number(h.precio_unitario).toLocaleString('es-CO')}</td>
                    <td class="text-end small text-muted">$${Number(h.precio_unidad_base).toFixed(2)} / ${prod.unidad_base}</td>
                </tr>
            `).join('');
        }

        document.getElementById('gondolaPrecio').value = '';
        document.getElementById('gondolaVeredicto').innerHTML = '';
    };

    // 6. Evaluar precio digitado en góndola
    document.getElementById('gondolaPrecio').addEventListener('input', (e) => {
        const precio = parseFloat(e.target.value);
        const veredicto = document.getElementById('gondolaVeredicto');
        if (!productoActual || !precio || precio <= 0 || mejorPrecioBaseActual === null) {
            veredicto.innerHTML = '';
            return;
        }
        const neto = parseFloat(productoActual.contenido_neto) || 1;
        const base = precio / neto;

        if (base < mejorPrecioBaseActual) {
            veredicto.innerHTML = `<span class="text-success"><i class="bi bi-arrow-down-circle-fill me-1"></i>¡Más barato que tu mejor precio ($${mejorPrecioUnitActual.toLocaleString('es-CO')} en ${mejorTiendaNombre})!</span>`;
        } else if (base === mejorPrecioBaseActual) {
            veredicto.innerHTML = `<span class="text-primary"><i class="bi bi-check-circle-fill me-1"></i>Igual al mejor precio histórico (${mejorTiendaNombre}).</span>`;
        } else {
            const diff = precio - mejorPrecioUnitActual;
            veredicto.innerHTML = `<span class="text-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Está $${diff.toLocaleString('es-CO')} más caro que en ${mejorTiendaNombre}.</span>`;
        }
    });

    // 7. Subir foto capturada con cámara móvil
    inpFoto.addEventListener('change', async () => {
        if (!inpFoto.files || !inpFoto.files[0]) return;
        if (!productoActual) {
            Swal.fire({ icon: 'warning', title: 'Selecciona primero el producto del catálogo antes de tomar la foto' });
            inpFoto.value = '';
            return;
        }

        const formData = new FormData();
        formData.append('id_producto', productoActual.id_producto);
        formData.append('foto', inpFoto.files[0]);

        const res = await fetch(`${BASE_URL}/gondola/subirFotoGondola`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        });
        const json = await res.json();
        if (json.ok) {
            document.getElementById('resImagen').src = `${BASE_URL}/${json.ruta_imagen}?t=${Date.now()}`;
            Swal.fire({ icon: 'success', title: json.msg, toast: true, position: 'top-end', timer: 2500, showConfirmButton: false });
        } else {
            Swal.fire({ icon: 'error', title: json.msg });
        }
        inpFoto.value = '';
    });

    // 8. Guardar Cotización o Compra Rápida desde Góndola
    const guardarDesdeGondola = async (esSoloCotiz) => {
        if (!productoActual) return;
        const idTienda = document.getElementById('gondolaTienda').value;
        const precio = document.getElementById('gondolaPrecio').value;
        const cant = document.getElementById('gondolaCant').value;

        if (!idTienda || !precio || parseFloat(precio) <= 0) {
            Swal.fire({ icon: 'warning', title: 'Selecciona la tienda actual y digita el precio', toast: true, position: 'top-end', timer: 2500, showConfirmButton: false });
            return;
        }

        const body = new URLSearchParams({
            id_tienda: idTienda,
            id_producto: productoActual.id_producto,
            precio_unitario: precio,
            cantidad: cant,
            es_solo_cotizacion: esSoloCotiz
        });

        const res = await fetch(`${BASE_URL}/gondola/registrarPrecioGondola`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': csrfToken },
            body: body.toString()
        });
        const json = await res.json();
        if (json.ok) {
            Swal.fire({ icon: 'success', title: json.msg, toast: true, position: 'top-end', timer: 3000, showConfirmButton: false });
            selGondolaProd.dispatchEvent(new Event('change'));
        } else {
            Swal.fire({ icon: 'error', title: json.msg });
        }
    };

    document.getElementById('btnGuardarSoloCotiz').addEventListener('click', () => guardarDesdeGondola(1));
    document.getElementById('btnGuardarCompraRapida').addEventListener('click', () => guardarDesdeGondola(0));
});
</script>
