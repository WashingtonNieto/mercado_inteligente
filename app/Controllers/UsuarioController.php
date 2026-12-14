<?php
declare(strict_types=1);

require_once APP_PATH . '/models/UserModel.php';

class UsuarioController extends Controller
{
    private UserModel $model;

    public function __construct()
    {
        $this->requireAdmin();
        $this->model = new UserModel();
    }

    public function index(): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $this->view('usuarios/index', [
            'titulo'   => 'Miembros del Hogar',
            'miembros' => $this->model->getMembersByHogar($idHogar)
        ]);
    }

    public function update(): void
    {
        $this->validatePostCsrf();
        $idHogar   = (int) $_SESSION['id_hogar'];
        $idUsuario = (int) ($_POST['id_usuario'] ?? 0);

        if ($idUsuario === (int) $_SESSION['user_id']) {
            Security::setFlash('warning', 'No puedes desactivar o quitar el rol administrador a tu propia sesión activa.');
            $this->redirect('usuario/index');
        }

        $rol    = $_POST['rol'] ?? 'miembro';
        $activo = isset($_POST['activo']) ? 1 : 0;

        $this->model->updateMemberRoleAndStatus($idUsuario, $idHogar, $rol, $activo);
        Security::setFlash('success', 'Permisos del miembro actualizados.');
        $this->redirect('usuario/index');
    }
}
