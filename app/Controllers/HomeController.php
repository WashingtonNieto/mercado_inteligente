<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        $dbStatus = false;
        $stats = ['categorias' => 0, 'tiendas' => 0, 'productos' => 0];

        try {
            $pdo = Database::getConnection();
            $dbStatus = true;
            $stats['categorias'] = (int) $pdo->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
            $stats['tiendas']    = (int) $pdo->query("SELECT COUNT(*) FROM tiendas")->fetchColumn();
            $stats['productos']  = (int) $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
        } catch (Throwable $e) {
            $dbStatus = false;
        }

        $this->view('home/index', [
            'titulo'   => 'Arquitectura Base & Diagnóstico PWA',
            'dbStatus' => $dbStatus,
            'stats'    => $stats
        ]);
    }
}
