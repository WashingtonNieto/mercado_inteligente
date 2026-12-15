<?php
declare(strict_types=1);

require_once APP_PATH . '/models/InventarioModel.php';

class InventarioController extends Controller
{
    private InventarioModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new InventarioModel();
    }

    /**
     * Vista principal de Despensa / Inventario del Hogar
     */
    public function index(): void
    {
        $idHogar  = (int) $_SESSION['id_hogar'];
        $estado   = strtoupper(Security::cleanString($_GET['estado'] ?? 'TODOS'));
        $busqueda = Security::cleanString($_GET['q'] ?? '');

        $this->view('inventario/index', [
            'titulo'   => 'Inventario y Despensa',
            'items'    => $this->model->getInventarioByHogar($idHogar, $estado, $busqueda),
            'resumen'  => $this->model->getResumenStock($idHogar),
            'estado'   => $estado,
            'busqueda' => $busqueda
        ]);
    }

    /**
     * Vista dedicada: Lista Sugerida de Compras (Productos Agotados o Stock Bajo)
     */
    public function listaCompras(): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $faltantes = $this->model->getInventarioByHogar($idHogar, 'ALERTAS', '');

        $this->view('inventario/lista_compras', [
            'titulo'    => 'Lista Sugerida de Mercado',
            'faltantes' => $faltantes,
            'resumen'   => $this->model->getResumenStock($idHogar)
        ]);
    }

    /**
     * Endpoint AJAX/JSON para ajuste rápido (+/- o valor exacto) desde móvil y PC
     */
    public function ajustar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['ok' => false, 'msg' => 'Método no permitido'], 405);
        }

        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? null);
        if (!Security::verifyCsrfToken($token)) {
            $this->json(['ok' => false, 'msg' => 'Token CSRF inválido'], 403);
        }

        $idHogar      = (int) $_SESSION['id_hogar'];
        $idInventario = (int) ($_POST['id_inventario'] ?? 0);
        $delta        = isset($_POST['delta']) ? (float) $_POST['delta'] : 0.0;
        $valorExacto  = (isset($_POST['valor_exacto']) && $_POST['valor_exacto'] !== '')
                        ? (float) $_POST['valor_exacto']
                        : null;

        if ($idInventario <= 0) {
            $this->json(['ok' => false, 'msg' => 'Ítem de inventario inválido'], 400);
        }

        $actualizado = $this->model->ajustarStock($idInventario, $idHogar, $delta, $valorExacto);
        if (!$actualizado) {
            $this->json(['ok' => false, 'msg' => 'No se encontró el registro en tu hogar'], 404);
        }

        $resumen = $this->model->getResumenStock($idHogar);

        $this->json([
            'ok'      => true,
            'item'    => $actualizado,
            'resumen' => $resumen
        ]);
    }

    /**
     * Actualiza stock mínimo y ubicación en casa desde modal
     */
    public function updateConfig(): void
    {
        $this->validatePostCsrf();
        $idHogar      = (int) $_SESSION['id_hogar'];
        $idInventario = (int) ($_POST['id_inventario'] ?? 0);
        $stockMinimo  = (float) ($_POST['stock_minimo'] ?? 1);
        $ubicacion    = Security::cleanString($_POST['ubicacion_casa'] ?? 'Alacena');

        $this->model->updateParametros($idInventario, $idHogar, $stockMinimo, $ubicacion);
        Security::setFlash('success', 'Parámetros de stock mínimo actualizados.');
        $this->redirect('inventario/index');
    }
}
