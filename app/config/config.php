<?php
declare(strict_types=1);

// Configuración de zona horaria (Colombia)
date_default_timezone_set('America/Bogota');

// Entorno de local/desarrollo

// Parámetros de Base de Datos
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'mercado_inteligente_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Rutas del sistema
define('APP_NAME', 'MercApp Smart');
define('APP_VERSION', '1.0.0-fase2');
define('ROOT_PATH', dirname(__DIR__, 2));
define('APP_PATH', dirname(__DIR__));

// Detección dinámica de URL base apuntando siempre a /public
$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = rtrim($protocolo . $host . $scriptDir, '/');
define('BASE_URL', $baseUrl);

// API Key opcional de Google Gemini para lectura inteligente de tirillas POS (dejar '' para usar OCR local)
define('GEMINI_API_KEY', '');
define('GEMINI_MODEL', 'gemini-2.5-flash');

// // Entorno de Producción
// ini_set('display_errors', '0');
// error_reporting(E_ALL);

// define('APP_NAME', 'Mercado Inteligente');
// define('APP_VERSION', '1.0.0');

// // URL Dinámica en raíz del subdominio (https://mercado.tudominio.com)
// $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
//           || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
//           ? 'https' : 'http';
// $host = $_SERVER['HTTP_HOST'] ?? 'mercado.washingtonnietoweb.com';
// define('BASE_URL', $protocolo . '://' . $host);

// // Credenciales MySQL de Hostinger
// define('DB_HOST', 'localhost');
// define('DB_PORT', '3306');
// define('DB_NAME', 'u599531740_mercado');
// define('DB_USER', 'u599531740_admin_mercado');
// define('DB_PASS', 'EileenRodriguez2018*');
// define('DB_CHARSET', 'utf8mb4');

// // API Key opcional de Google Gemini para lectura inteligente de tirillas POS
// define('GEMINI_API_KEY', '');
// define('GEMINI_MODEL', 'gemini-2.5-flash');