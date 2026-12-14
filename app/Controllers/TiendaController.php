<?php
declare(strict_types=1);

require_once APP_PATH . '/models/TiendaModel.php';

class TiendaController extends Controller
{
    private TiendaModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new TiendaModel();
    }

    public function index(): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $this->view('tiendas/index', [
            'titulo'  => 'Tiendas y Supermercados',
            'tiendas' => $this->model->getAllByHogar($idHogar)
        ]);
    }

    public function store(): void
    {
        $this->validatePostCsrf();
        $idHogar = (int) $_SESSION['id_hogar'];

        $nombre = Security::cleanString($_POST['nombre'] ?? '');
        if (mb_strlen($nombre) < 2) {
            Security::setFlash('error', 'El nombre de la tienda es obligatorio.');
            $this->redirect('tienda/index');
        }

        $this->model->create($idHogar, [
            'nombre'        => $nombre,
            'sucursal_zona' => Security::cleanString($_POST['sucursal_zona'] ?? ''),
            'tipo_tienda'   => Security::cleanString($_POST['tipo_tienda'] ?? 'Supermercado'),
            'direccion'     => Security::cleanString($_POST['direccion'] ?? '')
        ]);

        Security::setFlash('success', 'Tienda registrada correctamente.');
        $this->redirect('tienda/index');
    }

    public function update(): void
    {
        $this->validatePostCsrf();
        $idHogar  = (int) $_SESSION['id_hogar'];
        $idTienda = (int) ($_POST['id_tienda'] ?? 0);

        $this->model->update($idTienda, $idHogar, [
            'nombre'        => Security::cleanString($_POST['nombre'] ?? ''),
            'sucursal_zona' => Security::cleanString($_POST['sucursal_zona'] ?? ''),
            'tipo_tienda'   => Security::cleanString($_POST['tipo_tienda'] ?? 'Supermercado'),
            'direccion'     => Security::cleanString($_POST['direccion'] ?? ''),
            'activo'        => isset($_POST['activo']) ? 1 : 0
        ]);

        Security::setFlash('success', 'Tienda actualizada.');
        $this->redirect('tienda/index');
    }

    public function delete(): void
    {
        $this->validatePostCsrf();
        $idHogar  = (int) $_SESSION['id_hogar'];
        $idTienda = (int) ($_POST['id_tienda'] ?? 0);

        $this->model->delete($idTienda, $idHogar);
        Security::setFlash('info', 'Tienda eliminada o desactivada.');
        $this->redirect('tienda/index');
    }
}