<?php
declare(strict_types=1);

require_once APP_PATH . '/models/UserModel.php';

class AuthController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): void
    {
        $this->login();
    }

    /**
     * Formulario de inicio de sesión
     */
    public function login(): void
    {
        $this->redirectIfAuthenticated();

        $this->view('auth/login', [
            'titulo' => 'Iniciar Sesión'
        ]);
    }

    /**
     * Procesa credenciales de acceso
     */
    public function authenticate(): void
    {
        $this->redirectIfAuthenticated();
        $this->validatePostCsrf();

        $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
            Security::setFlash('error', 'Ingresa un correo válido y tu contraseña.');
            $this->redirect('auth/login');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            Security::setFlash('error', 'Credenciales incorrectas. Verifica tu correo o contraseña.');
            $this->redirect('auth/login');
        }

        if ((int) $user['activo'] !== 1) {
            Security::setFlash('error', 'Tu cuenta se encuentra desactivada. Contacta al administrador del hogar.');
            $this->redirect('auth/login');
        }

        // Regenerar ID de sesión para prevenir Session Fixation
        session_regenerate_id(true);

        $_SESSION['user_id']      = (int) $user['id_usuario'];
        $_SESSION['user_nombre']  = $user['nombre'];
        $_SESSION['user_email']   = $user['email'];
        $_SESSION['user_rol']     = $user['rol'];
        $_SESSION['id_hogar']     = (int) $user['id_hogar'];
        $_SESSION['nombre_hogar'] = $user['nombre_hogar'];

        $this->userModel->updateLastLogin((int) $user['id_usuario']);

        Security::setFlash('success', 'Bienvenido de nuevo, ' . $user['nombre'] . '.');
        $this->redirect('home/index');
    }

    /**
     * Formulario de registro
     */
    public function register(): void
    {
        $this->redirectIfAuthenticated();

        $this->view('auth/register', [
            'titulo' => 'Crear Cuenta'
        ]);
    }

    /**
     * Procesa registro de nuevo usuario y hogar
     */
    public function store(): void
    {
        $this->redirectIfAuthenticated();
        $this->validatePostCsrf();

        $nombre           = Security::cleanString($_POST['nombre'] ?? '');
        $email            = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $password         = $_POST['password'] ?? '';
        $passwordConfirm  = $_POST['password_confirm'] ?? '';
        $modoHogar        = ($_POST['modo_hogar'] ?? 'nuevo') === 'unirse' ? 'unirse' : 'nuevo';
        $nombreHogar      = Security::cleanString($_POST['nombre_hogar'] ?? '');
        $idHogarExistente = (int) ($_POST['id_hogar_existente'] ?? 0);

        if (mb_strlen($nombre) < 3) {
            Security::setFlash('error', 'El nombre debe tener al menos 3 caracteres.');
            $this->redirect('auth/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Security::setFlash('error', 'El formato del correo electrónico no es válido.');
            $this->redirect('auth/register');
        }

        if (mb_strlen($password) < 8) {
            Security::setFlash('error', 'La contraseña debe tener mínimo 8 caracteres.');
            $this->redirect('auth/register');
        }

        if ($password !== $passwordConfirm) {
            Security::setFlash('error', 'Las contraseñas no coinciden.');
            $this->redirect('auth/register');
        }

        if ($this->userModel->findByEmail($email)) {
            Security::setFlash('error', 'Este correo electrónico ya está registrado.');
            $this->redirect('auth/register');
        }

        if ($modoHogar === 'nuevo' && mb_strlen($nombreHogar) < 3) {
            Security::setFlash('error', 'Indica un nombre para tu hogar (ej. Familia Pérez).');
            $this->redirect('auth/register');
        }

        if ($modoHogar === 'unirse' && !$this->userModel->hogarExists($idHogarExistente)) {
            Security::setFlash('error', 'El código/ID de hogar ingresado no existe.');
            $this->redirect('auth/register');
        }

        try {
            $this->userModel->registerUser($nombre, $email, $password, $modoHogar, $nombreHogar, $idHogarExistente);
            Security::setFlash('success', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
            $this->redirect('auth/login');
        } catch (Throwable $e) {
            error_log('Error en registro: ' . $e->getMessage());
            Security::setFlash('error', 'Ocurrió un error al crear la cuenta. Inténtalo nuevamente.');
            $this->redirect('auth/register');
        }
    }

    /**
     * Cierre de sesión seguro
     */
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        header('Location: ' . BASE_URL . '/auth/login');
        exit;
    }
}
