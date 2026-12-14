<?php
declare(strict_types=1);

abstract class Controller
{
    /**
     * Renderiza una vista envuelta en el layout principal (Header + Vista + Footer)
     */
    protected function view(string $viewPath, array $data = []): void
    {
        $fullPath = APP_PATH . '/views/' . $viewPath . '.php';

        if (!file_exists($fullPath)) {
            http_response_code(404);
            die("Vista no encontrada: {$viewPath}");
        }

        extract($data, EXTR_SKIP);

        require APP_PATH . '/views/layouts/header.php';
        require $fullPath;
        require APP_PATH . '/views/layouts/footer.php';
    }

    /**
     * Responde en formato JSON estándar para peticiones AJAX / Fetch desde móvil
     */
    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
