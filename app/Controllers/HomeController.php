<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        // Protege la ruta principal: obliga a iniciar sesión
        $this->requireAuth();

        $idHogar = (int) $_SESSION['id_hogar'];
        $pdo = Database::getConnection();

        $stmtTiendas = $pdo->prepare("SELECT COUNT(*) FROM tiendas WHERE id_hogar = :id AND activo = 1");
        $stmtTiendas->execute([':id' => $idHogar]);

        $stmtProductos = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE id_hogar = :id AND activo = 1");
        $stmtProductos->execute([':id' => $idHogar]);

        $stmtAlertas = $pdo->prepare(
            "SELECT COUNT(*) FROM vw_estado_inventario WHERE id_hogar = :id AND estado_stock IN ('AGOTADO', 'STOCK_BAJO')"
        );
        $stmtAlertas->execute([':id' => $idHogar]);

        $this->view('home/index', [
            'titulo' => 'Inicio',
            'stats'  => [
                'tiendas'   => (int) $stmtTiendas->fetchColumn(),
                'productos' => (int) $stmtProductos->fetchColumn(),
                'alertas'   => (int) $stmtAlertas->fetchColumn()
            ]
        ]);
    }
}
