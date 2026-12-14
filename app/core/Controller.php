<?php
declare(strict_types=1);

abstract class Controller
{
    /**
     * Exige que el usuario haya iniciado sesión; de lo contrario redirige a Login
     */
    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            Security::setFlash('warning', 'Debes iniciar sesión para acceder a ese módulo.');
            $this->redirect('auth/login');
        }
    }

    /**
     * Exige que el usuario tenga rol de administrador del hogar
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (($_SESSION['user_rol'] ?? '') !== 'admin') {
            Security::setFlash('error', 'Acceso denegado: se requieren permisos de Administrador.');
            $this->redirect('home/index');
        }
    }

    /**
     * Redirige al inicio si el usuario ya está autenticado (para pantallas de login/registro)
     */
    protected function redirectIfAuthenticated(): void
    {
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('home/index');
        }
    }

    /**
     * Valida método POST y token CSRF automáticamente
     */
    protected function validatePostCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Método HTTP no permitido.');
        }

        $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!Security::verifyCsrfToken($token)) {
            Security::setFlash('error', 'Token de seguridad inválido o expirado. Intenta de nuevo.');
            $this->redirect('auth/login');
        }
    }

    /**
     * Redirección limpia relativa a BASE_URL
     */
    protected function redirect(string $route): void
    {
        header('Location: ' . BASE_URL . '/' . ltrim($route, '/'));
        exit;
    }

    /**
     * Renderiza vista dentro del layout principal
     */
    protected function view(string $viewPath, array $data = []): void
    {
        $fullPath = APP_PATH . '/views/' . $viewPath . '.php';

        if (!file_exists($fullPath)) {
            http_response_code(404);
            die("Vista no encontrada: {$viewPath}");
        }

        $flash = Security::getFlash();
        extract($data, EXTR_SKIP);

        require APP_PATH . '/views/layouts/header.php';
        require $fullPath;
        require APP_PATH . '/views/layouts/footer.php';
    }

    /**
     * Responde en formato JSON estándar
     */
    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
