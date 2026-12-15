<?php
declare(strict_types=1);

require_once APP_PATH . '/models/ProductoModel.php';
require_once APP_PATH . '/models/CompraModel.php';
require_once APP_PATH . '/models/TiendaModel.php';
require_once APP_PATH . '/models/CategoriaModel.php';

class GondolaController extends Controller
{
    private ProductoModel $prodModel;
    private CompraModel $compraModel;

    public function __construct()
    {
        $this->requireAuth();
        $this->prodModel   = new ProductoModel();
        $this->compraModel = new CompraModel();
    }

    /**
     * Vista principal táctil para usar en el pasillo del supermercado
     */
    public function index(): void
    {
        $idHogar     = (int) $_SESSION['id_hogar'];
        $tiendaModel = new TiendaModel();
        $catModel    = new CategoriaModel();

        $this->view('gondola/index', [
            'titulo'     => 'Modo Góndola — Escáner y Precios',
            'tiendas'    => $tiendaModel->getAllByHogar($idHogar),
            'productos'  => $this->prodModel->getAllByHogar($idHogar),
            'categorias' => $catModel->getAll()
        ]);
    }

    /**
     * Consulta producto por código de barras (AJAX) y devuelve comparativa histórica + stock
     */
    public function buscarCodigo(): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $codigo  = Security::cleanString($_GET['codigo'] ?? '');

        if ($codigo === '') {
            $this->json(['ok' => false, 'msg' => 'Código vacío'], 400);
        }

        $producto = $this->prodModel->findByBarcode($codigo, $idHogar);
        if (!$producto) {
            $this->json([
                'ok'         => true,
                'encontrado' => false,
                'codigo'     => $codigo
            ]);
        }

        $comparativa = $this->compraModel->getComparativaProducto((int) $producto['id_producto'], $idHogar);

        $this->json([
            'ok'          => true,
            'encontrado'  => true,
            'producto'    => $producto,
            'comparativa' => $comparativa
        ]);
    }

    /**
     * Consulta ficha completa de un producto seleccionado manualmente o por foto
     */
    public function fichaProducto(string $idProducto): void
    {
        $idHogar  = (int) $_SESSION['id_hogar'];
        $idProd   = (int) $idProducto;
        $producto = $this->prodModel->findById($idProd, $idHogar);

        if (!$producto) {
            $this->json(['ok' => false, 'msg' => 'Producto no encontrado'], 404);
        }

        $comparativa = $this->compraModel->getComparativaProducto($idProd, $idHogar);

        $this->json([
            'ok'          => true,
            'producto'    => $producto,
            'comparativa' => $comparativa
        ]);
    }

    /**
     * Vincula un código de barras recién escaneado a un producto del catálogo
     */
    public function vincularCodigo(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['ok' => false, 'msg' => 'Método inválido'], 405);
        }
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? null);
        if (!Security::verifyCsrfToken($token)) {
            $this->json(['ok' => false, 'msg' => 'Token CSRF inválido'], 403);
        }

        $idHogar    = (int) $_SESSION['id_hogar'];
        $idProducto = (int) ($_POST['id_producto'] ?? 0);
        $codigo     = Security::cleanString($_POST['codigo_barras'] ?? '');

        if ($idProducto <= 0 || $codigo === '') {
            $this->json(['ok' => false, 'msg' => 'Datos incompletos'], 400);
        }

        $this->prodModel->bindBarcode($idProducto, $idHogar, $codigo);
        $this->json(['ok' => true, 'msg' => 'Código de barras vinculado correctamente']);
    }

    /**
     * Guarda una foto capturada desde la cámara en el pasillo como imagen del producto
     */
    public function subirFotoGondola(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['ok' => false, 'msg' => 'Método inválido'], 405);
        }
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? null);
        if (!Security::verifyCsrfToken($token)) {
            $this->json(['ok' => false, 'msg' => 'Token CSRF inválido'], 403);
        }

        $idHogar    = (int) $_SESSION['id_hogar'];
        $idProducto = (int) ($_POST['id_producto'] ?? 0);

        if ($idProducto <= 0 || empty($_FILES['foto']['tmp_name'])) {
            $this->json(['ok' => false, 'msg' => 'Selecciona un producto y captura una foto'], 400);
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($_FILES['foto']['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if (!isset($allowed[$mime])) {
            $this->json(['ok' => false, 'msg' => 'Formato de imagen no soportado'], 400);
        }

        $uploadDir = ROOT_PATH . '/public/uploads/productos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = 'gondola_' . uniqid('', true) . '.' . $allowed[$mime];
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $fileName)) {
            $this->json(['ok' => false, 'msg' => 'Error al guardar la fotografía'], 500);
        }

        $rutaRelativa = 'uploads/productos/' . $fileName;
        $this->prodModel->updatePhoto($idProducto, $idHogar, $rutaRelativa);

        $this->json([
            'ok'          => true,
            'ruta_imagen' => $rutaRelativa,
            'msg'         => 'Fotografía actualizada en el catálogo'
        ]);
    }

    /**
     * Registra rápidamente un precio visto en góndola (cotización o compra rápida de 1 ítem)
     */
    public function registrarPrecioGondola(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['ok' => false, 'msg' => 'Método inválido'], 405);
        }
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? null);
        if (!Security::verifyCsrfToken($token)) {
            $this->json(['ok' => false, 'msg' => 'Token CSRF inválido'], 403);
        }

        $idHogar    = (int) $_SESSION['id_hogar'];
        $idUsuario  = (int) $_SESSION['user_id'];
        $idTienda   = (int) ($_POST['id_tienda'] ?? 0);
        $idProducto = (int) ($_POST['id_producto'] ?? 0);
        $precio     = (float) ($_POST['precio_unitario'] ?? 0);
        $cantidad   = max(0.001, (float) ($_POST['cantidad'] ?? 1));
        $soloCotiz  = (int) ($_POST['es_solo_cotizacion'] ?? 1);

        if ($idTienda <= 0 || $idProducto <= 0 || $precio <= 0) {
            $this->json(['ok' => false, 'msg' => 'Selecciona tienda y digita un precio válido'], 400);
        }

        try {
            $this->compraModel->registrarCompra($idHogar, $idUsuario, [
                'id_tienda'       => $idTienda,
                'fecha_compra'    => date('Y-m-d'),
                'numero_factura'  => null,
                'total_impuestos' => 0,
                'metodo_ingreso'  => 'Foto_Gondola',
                'observaciones'   => $soloCotiz ? 'Cotización rápida en góndola' : 'Compra rápida en góndola'
            ], [[
                'id_producto'        => $idProducto,
                'cantidad'           => $cantidad,
                'precio_unitario'    => $precio,
                'es_solo_cotizacion' => $soloCotiz
            ]]);

            $msg = $soloCotiz
                ? 'Precio guardado en histórico (sin alterar stock en casa).'
                : 'Compra rápida guardada y stock sumado a tu despensa.';

            $this->json(['ok' => true, 'msg' => $msg]);
        } catch (Throwable $e) {
            error_log('Error en Modo Góndola: ' . $e->getMessage());
            $this->json(['ok' => false, 'msg' => 'No se pudo registrar el precio'], 500);
        }
    }
}
