<?php
declare(strict_types=1);

require_once APP_PATH . '/models/ReporteModel.php';
require_once APP_PATH . '/models/TiendaModel.php';

class ReporteController extends Controller
{
    private ReporteModel $model;

    public function __construct()
    {
        $this->requireAuth();
        $this->model = new ReporteModel();
    }

    public function index(): void
    {
        $idHogar  = (int) $_SESSION['id_hogar'];
        $periodo  = Security::cleanString($_GET['periodo'] ?? date('Y-m'));
        $idTienda = (int) ($_GET['id_tienda'] ?? 0);

        if (!preg_match('/^\d{4}-\d{2}$/', $periodo)) {
            $periodo = date('Y-m');
        }

        $tiendaModel = new TiendaModel();

        $this->view('reportes/index', [
            'titulo'       => 'Reportes Mensuales',
            'periodo'      => $periodo,
            'idTienda'     => $idTienda,
            'tiendas'      => $tiendaModel->getAllByHogar($idHogar),
            'kpis'         => $this->model->getKpisMes($idHogar, $periodo),
            'comprasMes'   => $this->model->getDetalleComprasMes($idHogar, $periodo, $idTienda),
            'topProductos' => $this->model->getTopProductosMes($idHogar, $periodo, $idTienda)
        ]);
    }

    /**
     * Endpoint JSON para la gráfica interactiva de evolución histórica de precio por producto
     */
    public function evolucionProducto(string $idProducto): void
    {
        $idHogar = (int) $_SESSION['id_hogar'];
        $idProd  = (int) $idProducto;

        if ($idProd <= 0) {
            $this->json(['ok' => false, 'msg' => 'Producto inválido'], 400);
        }

        $serie = $this->model->getEvolucionPrecioProducto($idProd, $idHogar);
        $this->json(['ok' => true, 'serie' => $serie]);
    }

    /**
     * Exporta el reporte mensual a CSV (Excel) con codificación UTF-8 BOM
     */
    public function exportarCsv(): void
    {
        $idHogar  = (int) $_SESSION['id_hogar'];
        $periodo  = Security::cleanString($_GET['periodo'] ?? date('Y-m'));
        $idTienda = (int) ($_GET['id_tienda'] ?? 0);

        if (!preg_match('/^\d{4}-\d{2}$/', $periodo)) {
            $periodo = date('Y-m');
        }

        $compras = $this->model->getDetalleComprasMes($idHogar, $periodo, $idTienda);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="Reporte_Mercado_' . $periodo . '.csv"');

        $output = fopen('php://output', 'w');
        // BOM UTF-8 para que Excel abra tildes y ñ correctamente
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, ['ID Compra', 'Fecha', 'Tienda', 'N° Factura', 'Comprador', 'Impuestos Info ($)', 'Total Tirilla ($)'], ';');

        $sumaTotal = 0.0;
        foreach ($compras as $c) {
            $sumaTotal += (float) $c['total_compra'];
            fputcsv($output, [
                $c['id_compra'],
                $c['fecha_compra'],
                $c['tienda'],
                $c['numero_factura'] ?? '',
                $c['comprador'],
                number_format((float) $c['total_impuestos'], 0, ',', ''),
                number_format((float) $c['total_compra'], 0, ',', '')
            ], ';');
        }

        fputcsv($output, ['', '', '', '', 'TOTAL PERIODO:', '', number_format($sumaTotal, 0, ',', '')], ';');
        fclose($output);
        exit;
    }
}
