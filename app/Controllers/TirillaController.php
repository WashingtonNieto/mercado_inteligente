<?php
declare(strict_types=1);

require_once APP_PATH . '/models/TirillaModel.php';
require_once APP_PATH . '/models/CompraModel.php';
require_once APP_PATH . '/models/TiendaModel.php';
require_once APP_PATH . '/models/ProductoModel.php';

class TirillaController extends Controller
{
    private TirillaModel $tirillaModel;
    private CompraModel $compraModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->tirillaModel = new TirillaModel();
        $this->compraModel  = new CompraModel();
    }

    /**
     * Pantalla principal del escáner de tirillas POS y diccionario de alias aprendidos
     */
    public function index(): void
    {
        $idHogar     = (int) $_SESSION['id_hogar'];
        $tiendaModel = new TiendaModel();
        $prodModel   = new ProductoModel();

        $this->view('tirillas/index', [
            'titulo'       => 'Escáner de Tira de Compras (OCR / IA)',
            'tiendas'      => $tiendaModel->getAllByHogar($idHogar),
            'productos'    => $prodModel->getAllByHogar($idHogar),
            'aliasList'    => $this->tirillaModel->getAllAliasByHogar($idHogar),
            'usaGeminiApi' => defined('GEMINI_API_KEY') && GEMINI_API_KEY !== ''
        ]);
    }

    /**
     * Procesa la imagen subida/capturada mediante Gemini Multimodal (si hay API Key) o devuelve fallback para Tesseract.js
     */
    public function analizarImagen(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['ok' => false, 'msg' => 'Método inválido'], 405);
        }
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? null);
        if (!Security::verifyCsrfToken($token)) {
            $this->json(['ok' => false, 'msg' => 'Token CSRF inválido'], 403);
        }

        if (empty($_FILES['tirilla']['tmp_name'])) {
            $this->json(['ok' => false, 'msg' => 'Sube o toma una fotografía de la tirilla'], 400);
        }

        $finfo   = new finfo(FILEINFO_MIME_TYPE);
        $mime    = $finfo->file($_FILES['tirilla']['tmp_name']);
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mime, $allowed, true)) {
            $this->json(['ok' => false, 'msg' => 'Formato no permitido. Usa JPG, PNG o WEBP'], 400);
        }

        // Si no hay API Key de Gemini configurada, indicamos al cliente usar Tesseract.js local
        if (!defined('GEMINI_API_KEY') || GEMINI_API_KEY === '') {
            $this->json([
                'ok'           => true,
                'modo'         => 'LOCAL_OCR',
                'msg'          => 'Procesando con motor OCR local en el navegador...'
            ]);
        }

        $idHogar = (int) $_SESSION['id_hogar'];
        $imgData = base64_encode(file_get_contents($_FILES['tirilla']['tmp_name']));

        $prompt = "Analiza esta tirilla o factura de supermercado en Colombia y devuelve ÚNICAMENTE un objeto JSON válido (sin markdown ni texto extra) con esta estructura exacta: "
                . '{"tienda":"nombre del comercio","fecha":"YYYY-MM-DD","numero_factura":"string o vacio","total_impuestos":0,'
                . '"items":[{"texto_tirilla":"DESCRIPCION EXACTA EN TIRILLA","cantidad":1.0,"precio_unitario":0}]} '
                . "Reglas: 1) Si un producto se vende por peso (ej. 0.342 kg), pon cantidad=0.342 y precio_unitario=precio por kilo o calcula el unitario exacto para que cantidad*precio_unitario sea el subtotal de esa línea. "
                . "2) Los precios son en pesos colombianos enteros (sin puntos ni comas de miles). "
                . "3) total_impuestos es el valor informativo de IVA/impoconsumo/bolsa discriminado al pie si aparece.";

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . GEMINI_MODEL . ':generateContent?key=' . urlencode(GEMINI_API_KEY);

        $payload = json_encode([
            'contents' => [[
                'parts' => [
                    ['text' => $prompt],
                    ['inline_data' => ['mime_type' => $mime, 'data' => $imgData]]
                ]
            ]],
            'generationConfig' => [
                'temperature'      => 0.1,
                'responseMimeType' => 'application/json'
            ]
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_TIMEOUT        => 45
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$response) {
            $this->json([
                'ok'   => true,
                'modo' => 'LOCAL_OCR',
                'msg'  => 'Cambiando a OCR local del navegador...'
            ]);
        }

        $apiJson  = json_decode($response, true);
        $rawText  = $apiJson['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $parsed   = json_decode($rawText, true);

        if (!is_array($parsed) || empty($parsed['items'])) {
            $this->json([
                'ok'   => true,
                'modo' => 'LOCAL_OCR',
                'msg'  => 'No se pudo estructurar con IA, intentando OCR local...'
            ]);
        }

        $idTiendaDetectada = $this->tirillaModel->detectarTiendaPorNombre($idHogar, (string) ($parsed['tienda'] ?? ''));

        $itemsHomologados = [];
        foreach ($parsed['items'] as $it) {
            $texto = trim((string) ($it['texto_tirilla'] ?? ''));
            if ($texto === '') {
                continue;
            }
            $idProdSugerido = $this->tirillaModel->homologarLinea($idHogar, $idTiendaDetectada, $texto);
            $itemsHomologados[] = [
                'texto_tirilla'   => $texto,
                'id_producto'     => $idProdSugerido ?? 0,
                'cantidad'        => max(0.001, (float) ($it['cantidad'] ?? 1)),
                'precio_unitario' => max(0, (float) ($it['precio_unitario'] ?? 0))
            ];
        }

        $this->json([
            'ok'              => true,
            'modo'            => 'GEMINI_IA',
            'id_tienda'       => $idTiendaDetectada,
            'tienda_leida'    => $parsed['tienda'] ?? '',
            'fecha'           => $parsed['fecha'] ?? date('Y-m-d'),
            'numero_factura'  => $parsed['numero_factura'] ?? '',
            'total_impuestos' => (float) ($parsed['total_impuestos'] ?? 0),
            'items'           => $itemsHomologados
        ]);
    }

    /**
     * Homologa por lote un arreglo de líneas extraídas por Tesseract.js en el navegador
     */
    public function homologarLoteOcr(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['ok' => false, 'msg' => 'Método inválido'], 405);
        }
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!Security::verifyCsrfToken($token)) {
            $this->json(['ok' => false, 'msg' => 'Token CSRF inválido'], 403);
        }

        $idHogar  = (int) $_SESSION['id_hogar'];
        $body     = json_decode(file_get_contents('php://input'), true) ?: [];
        $idTienda = (int) ($body['id_tienda'] ?? 0);
        $lineas   = $body['lineas'] ?? [];

        $resultado = [];
        foreach ($lineas as $ln) {
            $texto  = trim((string) ($ln['texto_tirilla'] ?? ''));
            $idProd = $this->tirillaModel->homologarLinea($idHogar, $idTienda, $texto);
            $resultado[] = [
                'texto_tirilla'   => $texto,
                'id_producto'     => $idProd ?? 0,
                'cantidad'        => max(0.001, (float) ($ln['cantidad'] ?? 1)),
                'precio_unitario' => max(0, (float) ($ln['precio_unitario'] ?? 0))
            ];
        }

        $this->json(['ok' => true, 'items' => $resultado]);
    }

    /**
     * Guarda masivamente la factura escaneada, aprende los alias nuevos y actualiza el stock en despensa
     */
    public function guardarMasivo(): void
    {
        $this->validatePostCsrf();

        $idHogar        = (int) $_SESSION['id_hogar'];
        $idUsuario      = (int) $_SESSION['user_id'];
        $idTienda       = (int) ($_POST['id_tienda'] ?? 0);
        $fecha          = Security::cleanString($_POST['fecha_compra'] ?? date('Y-m-d'));
        $factura        = Security::cleanString($_POST['numero_factura'] ?? '');
        $totalImpuestos = max(0.0, (float) ($_POST['total_impuestos'] ?? 0));

        $textosRaw  = $_POST['texto_tirilla'] ?? [];
        $prodIds    = $_POST['id_producto'] ?? [];
        $cantidades = $_POST['cantidad'] ?? [];
        $precios    = $_POST['precio_unitario'] ?? [];

        $itemsValidos = [];
        foreach ($prodIds as $idx => $idProdRaw) {
            $idProd = (int) $idProdRaw;
            $cant   = (float) ($cantidades[$idx] ?? 0);
            $precio = (float) ($precios[$idx] ?? 0);
            $texto  = trim((string) ($textosRaw[$idx] ?? ''));

            if ($idProd > 0 && $cant > 0 && $precio > 0) {
                $itemsValidos[] = [
                    'id_producto'        => $idProd,
                    'cantidad'           => $cant,
                    'precio_unitario'    => $precio,
                    'es_solo_cotizacion' => 0
                ];

                // Memorizar homologación para futuras tirillas de este comercio
                if ($texto !== '') {
                    $this->tirillaModel->guardarAlias($idHogar, $idTienda, $idProd, $texto);
                }
            }
        }

        if ($idTienda <= 0 || empty($itemsValidos)) {
            Security::setFlash('error', 'Selecciona el establecimiento y asigna al menos un producto válido con precio.');
            $this->redirect('tirilla/index');
        }

        try {
            $this->compraModel->registrarCompra($idHogar, $idUsuario, [
                'id_tienda'       => $idTienda,
                'fecha_compra'    => $fecha,
                'numero_factura'  => $factura,
                'total_impuestos' => $totalImpuestos,
                'metodo_ingreso'  => 'OCR_Tirilla',
                'observaciones'   => 'Cargada mediante escáner de tira de compras'
            ], $itemsValidos);

            Security::setFlash('success', '¡Tirilla procesada! ' . count($itemsValidos) . ' productos sumados al inventario y alias aprendidos.');
            $this->redirect('compra/index');
        } catch (Throwable $e) {
            error_log('Error guardando tirilla OCR: ' . $e->getMessage());
            Security::setFlash('error', 'Ocurrió un error al guardar la compra escaneada.');
            $this->redirect('tirilla/index');
        }
    }
}
