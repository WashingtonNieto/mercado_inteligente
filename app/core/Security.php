<?php
declare(strict_types=1);

class Security
{
    /**
     * Inicia sesión con parámetros seguros (HttpOnly, SameSite)
     */
    public static function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode', '1');
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
    }

    /**
     * Genera o devuelve el token CSRF activo de la sesión
     */
    public static function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Imprime el input oculto HTML para formularios
     */
    public static function csrfField(): string
    {
        $token = htmlspecialchars(self::getCsrfToken(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Valida el token CSRF recibido por POST o Header HTTP
     */
    public static function verifyCsrfToken(?string $token): bool
    {
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Limpia cadenas de texto de entrada
     */
    public static function cleanString(?string $value): string
    {
        return trim(strip_tags((string) $value));
    }

    /**
     * Sistema de mensajes Flash (un solo uso entre redirecciones)
     */
    public static function setFlash(string $type, string $message): void
    {
        $_SESSION['flash_message'] = [
            'type'    => $type, // success, error, warning, info
            'message' => $message
        ];
    }

    public static function getFlash(): ?array
    {
        if (!empty($_SESSION['flash_message'])) {
            $flash = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            return $flash;
        }
        return null;
    }
}
