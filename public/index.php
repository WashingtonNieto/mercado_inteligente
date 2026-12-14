<?php
declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/app/config/config.php';
require_once APP_PATH . '/config/Database.php';
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/core/Router.php';

$router = new Router();
$router->dispatch();
