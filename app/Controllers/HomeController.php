<?php
declare(strict_types=1);

require_once APP_PATH . '/models/ReporteModel.php';
require_once APP_PATH . '/models/ProductoModel.php';

class HomeController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $idHogar = (int) $_SESSION['id_hogar'];
        $periodo = Security::cleanString($_GET['periodo'] ?? date('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $periodo)) {
            $periodo = date('Y-m');
        }

        $repModel  = new ReporteModel();
        $prodModel = new ProductoModel();

        $this->view('home/index', [
            'titulo'       => 'Dashboard Principal',
            'periodo'      => $periodo,
            'kpis'         => $repModel->getKpisMes($idHogar, $periodo),
            'porCategoria' => $repModel->getGastoPorCategoria($idHogar, $periodo),
            'porTienda'    => $repModel->getGastoPorTienda($idHogar, $periodo),
            'productos'    => $prodModel->getAllByHogar($idHogar)
        ]);
    }
}
