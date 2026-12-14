<?php
declare(strict_types=1);

require_once APP_PATH . '/models/CategoriaModel.php';

class CategoriaController extends Controller
{
    private CategoriaModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new CategoriaModel();
    }

    public function index(): void
    {
        $this->view('categorias/index', [
            'titulo'     => 'Categorías de Mercado',
            'categorias' => $this->model->getAll()
        ]);
    }

    public function store(): void
    {
        $this->validatePostCsrf();
        $nombre = Security::cleanString($_POST['nombre'] ?? '');
        $icono  = Security::cleanString($_POST['icono'] ?? 'bi-basket');

        if (mb_strlen($nombre) < 3) {
            Security::setFlash('error', 'El nombre de la categoría es obligatorio.');
            $this->redirect('categoria/index');
        }

        try {
            $this->model->create($nombre, $icono);
            Security::setFlash('success', 'Categoría creada.');
        } catch (Throwable $e) {
            Security::setFlash('error', 'Esa categoría ya existe.');
        }
        $this->redirect('categoria/index');
    }

    public function update(): void
    {
        $this->validatePostCsrf();
        $id     = (int) ($_POST['id_categoria'] ?? 0);
        $nombre = Security::cleanString($_POST['nombre'] ?? '');
        $icono  = Security::cleanString($_POST['icono'] ?? 'bi-basket');

        $this->model->update($id, $nombre, $icono);
        Security::setFlash('success', 'Categoría actualizada.');
        $this->redirect('categoria/index');
    }

    public function delete(): void
    {
        $this->validatePostCsrf();
        $id = (int) ($_POST['id_categoria'] ?? 0);

        if ($this->model->delete($id)) {
            Security::setFlash('success', 'Categoría eliminada.');
        } else {
            Security::setFlash('warning', 'No se puede eliminar: tiene productos asociados.');
        }
        $this->redirect('categoria/index');
    }
}
