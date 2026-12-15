<?php
declare(strict_types=1);

class ReporteModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * KPIs principales del mes seleccionado (YYYY-MM)
     */
    public function getKpisMes(int $idHogar, string $periodo): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total_compras,
                    COALESCE(SUM(total_compra), 0) AS gasto_total,
                    COALESCE(SUM(total_impuestos), 0) AS impuestos_info,
                    COALESCE(AVG(total_compra), 0) AS ticket_promedio
                FROM compras
                WHERE id_hogar = :id_hogar
                  AND DATE_FORMAT(fecha_compra, '%Y-%m') = :periodo";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_hogar' => $idHogar, ':periodo' => $periodo]);
        $row = $stmt->fetch() ?: [];

        // Alertas activas en despensa
        $stmtAlert = $this->db->prepare(
            "SELECT COUNT(*) FROM vw_estado_inventario
             WHERE id_hogar = :id_hogar AND estado_stock IN ('AGOTADO', 'STOCK_BAJO')"
        );
        $stmtAlert->execute([':id_hogar' => $idHogar]);

        return [
            'total_compras'   => (int) ($row['total_compras'] ?? 0),
            'gasto_total'     => (float) ($row['gasto_total'] ?? 0),
            'impuestos_info'  => (float) ($row['impuestos_info'] ?? 0),
            'ticket_promedio' => (float) ($row['ticket_promedio'] ?? 0),
            'alertas_stock'   => (int) $stmtAlert->fetchColumn()
        ];
    }

    /**
     * Gasto agrupado por categoría en un periodo (YYYY-MM)
     */
    public function getGastoPorCategoria(int $idHogar, string $periodo): array
    {
        $sql = "SELECT cat.nombre AS categoria, COALESCE(SUM(dc.subtotal), 0) AS total
                FROM detalle_compras dc
                INNER JOIN compras c ON dc.id_compra = c.id_compra
                INNER JOIN productos p ON dc.id_producto = p.id_producto
                INNER JOIN categorias cat ON p.id_categoria = cat.id_categoria
                WHERE c.id_hogar = :id_hogar
                  AND dc.es_solo_cotizacion = 0
                  AND DATE_FORMAT(c.fecha_compra, '%Y-%m') = :periodo
                GROUP BY cat.id_categoria, cat.nombre
                ORDER BY total DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_hogar' => $idHogar, ':periodo' => $periodo]);
        return $stmt->fetchAll();
    }

    /**
     * Gasto agrupado por establecimiento/tienda en un periodo (YYYY-MM)
     */
    public function getGastoPorTienda(int $idHogar, string $periodo): array
    {
        $sql = "SELECT t.nombre AS tienda, COUNT(c.id_compra) AS visitas,
                       COALESCE(SUM(c.total_compra), 0) AS total
                FROM compras c
                INNER JOIN tiendas t ON c.id_tienda = t.id_tienda
                WHERE c.id_hogar = :id_hogar
                  AND DATE_FORMAT(c.fecha_compra, '%Y-%m') = :periodo
                GROUP BY t.id_tienda, t.nombre
                ORDER BY total DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_hogar' => $idHogar, ':periodo' => $periodo]);
        return $stmt->fetchAll();
    }

    /**
     * Histórico cronológico de precios de un producto (incluye compras y cotizaciones en góndola)
     */
    public function getEvolucionPrecioProducto(int $idProducto, int $idHogar): array
    {
        $sql = "SELECT c.fecha_compra, t.nombre AS tienda, dc.precio_unitario,
                       dc.precio_unidad_base, dc.es_solo_cotizacion,
                       p.nombre_estandar, p.unidad_base, p.contenido_neto
                FROM detalle_compras dc
                INNER JOIN compras c ON dc.id_compra = c.id_compra
                INNER JOIN tiendas t ON c.id_tienda = t.id_tienda
                INNER JOIN productos p ON dc.id_producto = p.id_producto
                WHERE dc.id_producto = :id_prod AND c.id_hogar = :id_hogar
                ORDER BY c.fecha_compra ASC, dc.id_detalle ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_prod' => $idProducto, ':id_hogar' => $idHogar]);
        return $stmt->fetchAll();
    }

    /**
     * Top productos por gasto en el periodo seleccionado
     */
    public function getTopProductosMes(int $idHogar, string $periodo, int $idTienda = 0): array
    {
        $sql = "SELECT p.nombre_estandar, p.marca, cat.nombre AS categoria,
                       SUM(dc.cantidad) AS cantidad_total,
                       MIN(dc.precio_unitario) AS precio_min,
                       MAX(dc.precio_unitario) AS precio_max,
                       SUM(dc.subtotal) AS gasto_total
                FROM detalle_compras dc
                INNER JOIN compras c ON dc.id_compra = c.id_compra
                INNER JOIN productos p ON dc.id_producto = p.id_producto
                INNER JOIN categorias cat ON p.id_categoria = cat.id_categoria
                WHERE c.id_hogar = :id_hogar
                  AND dc.es_solo_cotizacion = 0
                  AND DATE_FORMAT(c.fecha_compra, '%Y-%m') = :periodo";

        $params = [':id_hogar' => $idHogar, ':periodo' => $periodo];

        if ($idTienda > 0) {
            $sql .= " AND c.id_tienda = :id_tienda";
            $params[':id_tienda'] = $idTienda;
        }

        $sql .= " GROUP BY p.id_producto, p.nombre_estandar, p.marca, cat.nombre
                  ORDER BY gasto_total DESC
                  LIMIT 15";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Detalle plano de compras del mes para tabla y exportación CSV/Excel
     */
    public function getDetalleComprasMes(int $idHogar, string $periodo, int $idTienda = 0): array
    {
        $sql = "SELECT c.id_compra, c.fecha_compra, c.numero_factura, t.nombre AS tienda,
                       c.total_compra, c.total_impuestos, u.nombre AS comprador
                FROM compras c
                INNER JOIN tiendas t ON c.id_tienda = t.id_tienda
                INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
                WHERE c.id_hogar = :id_hogar
                  AND DATE_FORMAT(c.fecha_compra, '%Y-%m') = :periodo";

        $params = [':id_hogar' => $idHogar, ':periodo' => $periodo];

        if ($idTienda > 0) {
            $sql .= " AND c.id_tienda = :id_tienda";
            $params[':id_tienda'] = $idTienda;
        }

        $sql .= " ORDER BY c.fecha_compra DESC, c.id_compra DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
