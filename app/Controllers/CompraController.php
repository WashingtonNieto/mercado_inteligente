<?php
declare(strict_types=1);

require_once APP_PATH . '/models/CompraModel.php';
require_once APP_PATH . '/models/TiendaModel.php';
require_once APP_PATH . '/models/ProductoModel.php';

class CompraController extends Controller
{
    private CompraModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new CompraModel();
    }

    public function index(): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];

        $this->view('compras/index', [
            'titulo'     => 'Compras y Precios',
            'compras'    => $this->model->getAllByHogar($idHogar),
            'destacados' => $this->model->getProductosDestacados($idHogar)
        ]);
    }

    public function crear(): void
    {
        $idHogar   = (int) $_SESSION['id_hogar'];
        $tiendaMod = new TiendaModel();
        $prodMod   = new ProductoModel();

        $this->view('compras/crear', [
            'titulo'    => 'Registrar Compra / Cotizar Precios',
            'tiendas'   => $tiendaMod->getAllByHogar($idHogar),
            'productos' => $prodMod->getAllByHogar($idHogar),
            'compra'    => null
        ]);
    }

    /**
     * Carga una compra existente en el mismo formulario interactivo para editar/adicionar/borrar ítems
     */
    public function editar(string $idCompra): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $compra  = $this->model->getCompraDetalle((int) $idCompra, $idHogar);

        if (!$compra) {
            Security::setFlash('error', 'La compra solicitada no existe.');
            $this->redirect('compra/index');
        }

        $tiendaMod = new TiendaModel();
        $prodMod   = new ProductoModel();

        $this->view('compras/crear', [
            'titulo'    => 'Editar Compra #' . (int) $idCompra,
            'tiendas'   => $tiendaMod->getAllByHogar($idHogar),
            'productos' => $prodMod->getAllByHogar($idHogar),
            'compra'    => $compra
        ]);
    }

    public function store(): void
    {
        $this->validatePostCsrf();

        $idHogar        = (int) $_SESSION['id_hogar'];
        $idUsuario      = (int) $_SESSION['user_id'];
        $idTienda       = (int) ($_POST['id_tienda'] ?? 0);
        $fecha          = Security::cleanString($_POST['fecha_compra'] ?? date('Y-m-d'));
        $factura        = Security::cleanString($_POST['numero_factura'] ?? '');
        $totalImpuestos = max(0.0, (float) ($_POST['total_impuestos'] ?? 0));
        $obs            = Security::cleanString($_POST['observaciones'] ?? '');

        $items = $this->extraerItemsPost();

        if ($idTienda <= 0 || empty($items)) {
            Security::setFlash('error', 'Selecciona una tienda y agrega al menos un producto válido.');
            $this->redirect('compra/crear');
        }

        try {
            $this->model->registrarCompra($idHogar, $idUsuario, [
                'id_tienda'       => $idTienda,
                'fecha_compra'    => $fecha,
                'numero_factura'  => $factura,
                'total_impuestos' => $totalImpuestos,
                'metodo_ingreso'  => 'Manual',
                'observaciones'   => $obs
            ], $items);

            Security::setFlash('success', 'Compra registrada y despensa actualizada automáticamente.');
            $this->redirect('compra/index');
        } catch (Throwable $e) {
            error_log('Error registrando compra: ' . $e->getMessage());
            Security::setFlash('error', 'No se pudo guardar la compra.');
            $this->redirect('compra/crear');
        }
    }

    public function update(): void
    {
        $this->validatePostCsrf();

        $idHogar        = (int) $_SESSION['id_hogar'];
        $idCompra       = (int) ($_POST['id_compra'] ?? 0);
        $idTienda       = (int) ($_POST['id_tienda'] ?? 0);
        $fecha          = Security::cleanString($_POST['fecha_compra'] ?? date('Y-m-d'));
        $factura        = Security::cleanString($_POST['numero_factura'] ?? '');
        $totalImpuestos = max(0.0, (float) ($_POST['total_impuestos'] ?? 0));
        $obs            = Security::cleanString($_POST['observaciones'] ?? '');

        $items = $this->extraerItemsPost();

        if ($idCompra <= 0 || $idTienda <= 0 || empty($items)) {
            Security::setFlash('error', 'La compra debe conservar al menos un artículo válido.');
            $this->redirect('compra/editar/' . $idCompra);
        }

        try {
            $this->model->actualizarCompra($idCompra, $idHogar, [
                'id_tienda'       => $idTienda,
                'fecha_compra'    => $fecha,
                'numero_factura'  => $factura,
                'total_impuestos' => $totalImpuestos,
                'observaciones'   => $obs
            ], $items);

            Security::setFlash('success', 'Compra actualizada e inventario recalculado.');
            $this->redirect('compra/index');
        } catch (Throwable $e) {
            error_log('Error actualizando compra: ' . $e->getMessage());
            Security::setFlash('error', 'No se pudo actualizar la compra.');
            $this->redirect('compra/editar/' . $idCompra);
        }
    }

    public function delete(): void
    {
        $this->validatePostCsrf();
        $idHogar  = (int) $_SESSION['id_hogar'];
        $idCompra = (int) ($_POST['id_compra'] ?? 0);

        if ($this->model->eliminarCompra($idCompra, $idHogar)) {
            Security::setFlash('info', 'Compra eliminada y existencias revertidas en despensa.');
        } else {
            Security::setFlash('error', 'No se pudo eliminar la compra.');
        }
        $this->redirect('compra/index');
    }

    public function comparativa(string $idProducto): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $idProd  = (int) $idProducto;

        if ($idProd <= 0) {
            $this->json(['ok' => false, 'msg' => 'Producto inválido'], 400);
        }

        $data = $this->model->getComparativaProducto($idProd, $idHogar);
        $this->json(['ok' => true, 'data' => $data]);
    }

    public function detalle(string $idCompra): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $compra  = $this->model->getCompraDetalle((int) $idCompra, $idHogar);

        if (!$compra) {
            $this->json(['ok' => false, 'msg' => 'Compra no encontrada'], 404);
        }

        $this->json(['ok' => true, 'compra' => $compra]);
    }

    private function extraerItemsPost(): array
    {
        $prodIds    = $_POST['id_producto'] ?? [];
        $cantidades = $_POST['cantidad'] ?? [];
        $precios    = $_POST['precio_unitario'] ?? [];
        $cotizFlags = $_POST['es_solo_cotizacion'] ?? [];

        $items = [];
        foreach ($prodIds as $idx => $idProdRaw) {
            $idProd = (int) $idProdRaw;
            $cant   = (float) ($cantidades[$idx] ?? 0);
            $precio = (float) ($precios[$idx] ?? 0);

            if ($idProd > 0 && $cant > 0 && $precio > 0) {
                $items[] = [
                    'id_producto'        => $idProd,
                    'cantidad'           => $cant,
                    'precio_unitario'    => $precio,
                    'es_solo_cotizacion' => isset($cotizFlags[$idx]) ? 1 : 0
                ];
            }
        }
        return $items;
    }
}