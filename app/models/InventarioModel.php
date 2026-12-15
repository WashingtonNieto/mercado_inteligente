<?php
declare(strict_types=1);

class InventarioModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Obtiene el inventario completo del hogar con semáforo de estado y mejor precio histórico si existe
     */
    public function getInventarioByHogar(int $idHogar, string $filtroEstado = 'TODOS', string $busqueda = ''): array
    {
        $sql = "SELECT 
                    v.id_inventario,
                    v.id_hogar,
                    v.id_producto,
                    v.categoria,
                    v.nombre_estandar,
                    v.marca,
                    v.es_destacado,
                    v.ubicacion_casa,
                    v.stock_actual,
                    v.stock_minimo,
                    v.estado_stock,
                    v.ultima_revision,
                    p.ruta_imagen,
                    p.unidad_base,
                    p.contenido_neto,
                    mp.mejor_precio,
                    mp.tienda AS mejor_tienda
                FROM vw_estado_inventario v
                INNER JOIN productos p ON v.id_producto = p.id_producto
                LEFT JOIN (
                    SELECT id_producto, id_hogar, MIN(mejor_precio) AS mejor_precio, 
                           SUBSTRING_INDEX(GROUP_CONCAT(tienda ORDER BY mejor_precio_unidad_base ASC), ',', 1) AS tienda
                    FROM vw_mejores_precios
                    GROUP BY id_producto, id_hogar
                ) mp ON mp.id_producto = v.id_producto AND mp.id_hogar = v.id_hogar
                WHERE v.id_hogar = :id_hogar";

        $params = [':id_hogar' => $idHogar];

        if ($filtroEstado === 'ALERTAS') {
            $sql .= " AND v.estado_stock IN ('AGOTADO', 'STOCK_BAJO')";
        } elseif (in_array($filtroEstado, ['AGOTADO', 'STOCK_BAJO', 'OPTIMO'], true)) {
            $sql .= " AND v.estado_stock = :estado";
            $params[':estado'] = $filtroEstado;
        }

        if ($busqueda !== '') {
            $sql .= " AND (v.nombre_estandar LIKE :q1 OR v.marca LIKE :q2 OR v.ubicacion_casa LIKE :q3)";
            $like = '%' . $busqueda . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }

        $sql .= " ORDER BY 
                    FIELD(v.estado_stock, 'AGOTADO', 'STOCK_BAJO', 'OPTIMO'),
                    v.es_destacado DESC,
                    v.nombre_estandar ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Resumen numérico para tarjetas KPI de despensa
     */
    public function getResumenStock(int $idHogar): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total,
                    SUM(CASE WHEN estado_stock = 'AGOTADO' THEN 1 ELSE 0 END) AS agotados,
                    SUM(CASE WHEN estado_stock = 'STOCK_BAJO' THEN 1 ELSE 0 END) AS bajos,
                    SUM(CASE WHEN estado_stock = 'OPTIMO' THEN 1 ELSE 0 END) AS optimos
                FROM vw_estado_inventario
                WHERE id_hogar = :id_hogar";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_hogar' => $idHogar]);
        $res = $stmt->fetch();

        return [
            'total'    => (int) ($res['total'] ?? 0),
            'agotados' => (int) ($res['agotados'] ?? 0),
            'bajos'    => (int) ($res['bajos'] ?? 0),
            'optimos'  => (int) ($res['optimos'] ?? 0)
        ];
    }

    /**
     * Ajusta el stock actual (delta positivo/negativo o valor absoluto) y devuelve el nuevo estado
     */
    public function ajustarStock(int $idInventario, int $idHogar, float $delta, ?float $valorExacto = null): ?array
    {
        if ($valorExacto !== null) {
            $nuevoStock = max(0.0, $valorExacto);
            $stmt = $this->db->prepare(
                "UPDATE inventario_hogar 
                 SET stock_actual = :stock, ultima_revision = NOW()
                 WHERE id_inventario = :id AND id_hogar = :id_hogar"
            );
            $stmt->execute([
                ':stock'    => $nuevoStock,
                ':id'       => $idInventario,
                ':id_hogar' => $idHogar
            ]);
        } else {
            $stmt = $this->db->prepare(
                "UPDATE inventario_hogar 
                 SET stock_actual = GREATEST(0, stock_actual + :delta), ultima_revision = NOW()
                 WHERE id_inventario = :id AND id_hogar = :id_hogar"
            );
            $stmt->execute([
                ':delta'    => $delta,
                ':id'       => $idInventario,
                ':id_hogar' => $idHogar
            ]);
        }

        // Consultar fila actualizada desde la vista para devolver el estado recalculado
        $stmtGet = $this->db->prepare(
            "SELECT id_inventario, stock_actual, stock_minimo, estado_stock, ultima_revision
             FROM vw_estado_inventario
             WHERE id_inventario = :id AND id_hogar = :id_hogar
             LIMIT 1"
        );
        $stmtGet->execute([':id' => $idInventario, ':id_hogar' => $idHogar]);
        $row = $stmtGet->fetch();

        return $row ?: null;
    }

    /**
     * Actualiza umbral mínimo y ubicación en casa
     */
    public function updateParametros(int $idInventario, int $idHogar, float $stockMinimo, string $ubicacion): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE inventario_hogar 
             SET stock_minimo = :minimo, ubicacion_casa = :ubicacion
             WHERE id_inventario = :id AND id_hogar = :id_hogar"
        );
        return $stmt->execute([
            ':minimo'    => max(0.0, $stockMinimo),
            ':ubicacion' => $ubicacion ?: 'Alacena',
            ':id'        => $idInventario,
            ':id_hogar'  => $idHogar
        ]);
    }
}
