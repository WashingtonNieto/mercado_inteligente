<?php
declare(strict_types=1);

class CompraModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAllByHogar(int $idHogar): array
    {
        $sql = "SELECT c.*, t.nombre AS tienda_nombre, t.sucursal_zona, u.nombre AS usuario_nombre,
                       (SELECT COUNT(*) FROM detalle_compras dc WHERE dc.id_compra = c.id_compra) AS total_items
                FROM compras c
                INNER JOIN tiendas t ON c.id_tienda = t.id_tienda
                INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
                WHERE c.id_hogar = :id_hogar
                ORDER BY c.fecha_compra DESC, c.id_compra DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_hogar' => $idHogar]);
        return $stmt->fetchAll();
    }

    public function getCompraDetalle(int $idCompra, int $idHogar): ?array
    {
        $sqlHead = "SELECT c.*, t.nombre AS tienda_nombre, t.sucursal_zona, u.nombre AS usuario_nombre
                    FROM compras c
                    INNER JOIN tiendas t ON c.id_tienda = t.id_tienda
                    INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
                    WHERE c.id_compra = :id AND c.id_hogar = :id_hogar
                    LIMIT 1";
        $stmtHead = $this->db->prepare($sqlHead);
        $stmtHead->execute([':id' => $idCompra, ':id_hogar' => $idHogar]);
        $compra = $stmtHead->fetch();

        if (!$compra) {
            return null;
        }

        $sqlItems = "SELECT dc.*, p.nombre_estandar, p.marca, p.unidad_base, p.contenido_neto
                     FROM detalle_compras dc
                     INNER JOIN productos p ON dc.id_producto = p.id_producto
                     WHERE dc.id_compra = :id_compra
                     ORDER BY dc.id_detalle ASC";
        $stmtItems = $this->db->prepare($sqlItems);
        $stmtItems->execute([':id_compra' => $idCompra]);
        $compra['items'] = $stmtItems->fetchAll();

        return $compra;
    }

    public function getComparativaProducto(int $idProducto, int $idHogar): array
    {
        $stmtBest = $this->db->prepare(
            "SELECT tienda, sucursal_zona, mejor_precio, mejor_precio_unidad_base, fecha_registro
             FROM vw_mejores_precios
             WHERE id_producto = :id_prod AND id_hogar = :id_hogar
             LIMIT 1"
        );
        $stmtBest->execute([':id_prod' => $idProducto, ':id_hogar' => $idHogar]);
        $mejor = $stmtBest->fetch() ?: null;

        $sqlTiendas = "SELECT t.nombre AS tienda, t.sucursal_zona,
                              dc.precio_unitario, dc.precio_unidad_base, c.fecha_compra
                       FROM detalle_compras dc
                       INNER JOIN compras c ON dc.id_compra = c.id_compra
                       INNER JOIN tiendas t ON c.id_tienda = t.id_tienda
                       WHERE dc.id_producto = :id_prod AND c.id_hogar = :id_hogar
                       ORDER BY dc.precio_unidad_base ASC, c.fecha_compra DESC";
        $stmtT = $this->db->prepare($sqlTiendas);
        $stmtT->execute([':id_prod' => $idProducto, ':id_hogar' => $idHogar]);
        $historico = $stmtT->fetchAll();

        $stmtStock = $this->db->prepare(
            "SELECT stock_actual, stock_minimo FROM inventario_hogar
             WHERE id_producto = :id_prod AND id_hogar = :id_hogar LIMIT 1"
        );
        $stmtStock->execute([':id_prod' => $idProducto, ':id_hogar' => $idHogar]);
        $stock = $stmtStock->fetch() ?: ['stock_actual' => 0, 'stock_minimo' => 1];

        return [
            'mejor'     => $mejor,
            'historico' => $historico,
            'stock'     => $stock
        ];
    }

    public function getProductosDestacados(int $idHogar): array
    {
        $sql = "SELECT p.id_producto, p.nombre_estandar, p.marca, p.unidad_base, p.contenido_neto, p.ruta_imagen,
                       COALESCE(ih.stock_actual, 0) AS stock_actual,
                       COALESCE(ih.stock_minimo, 1) AS stock_minimo,
                       mp.mejor_precio, mp.tienda AS mejor_tienda, mp.fecha_registro
                FROM productos p
                LEFT JOIN inventario_hogar ih ON ih.id_producto = p.id_producto AND ih.id_hogar = p.id_hogar
                LEFT JOIN (
                    SELECT id_producto, id_hogar, MIN(mejor_precio) AS mejor_precio,
                           SUBSTRING_INDEX(GROUP_CONCAT(tienda ORDER BY mejor_precio_unidad_base ASC), ',', 1) AS tienda,
                           MAX(fecha_registro) AS fecha_registro
                    FROM vw_mejores_precios
                    GROUP BY id_producto, id_hogar
                ) mp ON mp.id_producto = p.id_producto AND mp.id_hogar = p.id_hogar
                WHERE p.id_hogar = :id_hogar AND p.activo = 1 AND p.es_destacado = 1
                ORDER BY p.nombre_estandar ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_hogar' => $idHogar]);
        return $stmt->fetchAll();
    }

    /**
     * Registra una compra nueva incluyendo total_impuestos y actualiza inventario
     */
    public function registrarCompra(int $idHogar, int $idUsuario, array $cabecera, array $items): int
    {
        $this->db->beginTransaction();

        try {
            $subtotalItems = 0.0;
            foreach ($items as $it) {
                $subtotalItems += ((float) $it['cantidad'] * (float) $it['precio_unitario']);
            }
            $totalImpuestos = max(0.0, (float) ($cabecera['total_impuestos'] ?? 0));
            $totalCompra    = $subtotalItems; // El impuesto es informativo (ya incluido en precios)

            $stmtHead = $this->db->prepare(
                "INSERT INTO compras (id_hogar, id_tienda, id_usuario, fecha_compra, numero_factura, total_compra, total_impuestos, metodo_ingreso, observaciones)
                 VALUES (:id_hogar, :id_tienda, :id_usuario, :fecha_compra, :numero_factura, :total_compra, :total_impuestos, :metodo_ingreso, :observaciones)"
            );
            $stmtHead->execute([
                ':id_hogar'        => $idHogar,
                ':id_tienda'       => (int) $cabecera['id_tienda'],
                ':id_usuario'      => $idUsuario,
                ':fecha_compra'    => $cabecera['fecha_compra'],
                ':numero_factura'  => $cabecera['numero_factura'] ?: null,
                ':total_compra'    => $totalCompra,
                ':total_impuestos' => $totalImpuestos,
                ':metodo_ingreso'  => $cabecera['metodo_ingreso'] ?? 'Manual',
                ':observaciones'   => $cabecera['observaciones'] ?: null
            ]);

            $idCompra = (int) $this->db->lastInsertId();
            $this->insertarLineasYAplicarStock($idCompra, $idHogar, $items);

            $this->db->commit();
            return $idCompra;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Edita una compra existente: revierte stock anterior, actualiza ítems/impuestos y aplica nuevo stock
     */
    public function actualizarCompra(int $idCompra, int $idHogar, array $cabecera, array $items): bool
    {
        $this->db->beginTransaction();

        try {
            // 1. Verificar propiedad de la compra
            $check = $this->db->prepare("SELECT id_compra FROM compras WHERE id_compra = :id AND id_hogar = :id_hogar LIMIT 1");
            $check->execute([':id' => $idCompra, ':id_hogar' => $idHogar]);
            if (!$check->fetchColumn()) {
                $this->db->rollBack();
                return false;
            }

            // 2. Revertir el stock de los ítems anteriores que habían sumado al inventario
            $this->revertirStockCompra($idCompra, $idHogar);

            // 3. Eliminar detalle anterior
            $delDet = $this->db->prepare("DELETE FROM detalle_compras WHERE id_compra = :id_compra");
            $delDet->execute([':id_compra' => $idCompra]);

            // 4. Recalcular totales con impuestos y actualizar cabecera
            $subtotalItems = 0.0;
            foreach ($items as $it) {
                $subtotalItems += ((float) $it['cantidad'] * (float) $it['precio_unitario']);
            }
            $totalImpuestos = max(0.0, (float) ($cabecera['total_impuestos'] ?? 0));
            $totalCompra    = $subtotalItems; // El impuesto es informativo (ya incluido en precios)



            $stmtHead = $this->db->prepare(
                "UPDATE compras
                 SET id_tienda = :id_tienda,
                     fecha_compra = :fecha_compra,
                     numero_factura = :numero_factura,
                     total_compra = :total_compra,
                     total_impuestos = :total_impuestos,
                     observaciones = :observaciones
                 WHERE id_compra = :id AND id_hogar = :id_hogar"
            );
            $stmtHead->execute([
                ':id_tienda'       => (int) $cabecera['id_tienda'],
                ':fecha_compra'    => $cabecera['fecha_compra'],
                ':numero_factura'  => $cabecera['numero_factura'] ?: null,
                ':total_compra'    => $totalCompra,
                ':total_impuestos' => $totalImpuestos,
                ':observaciones'   => $cabecera['observaciones'] ?: null,
                ':id'              => $idCompra,
                ':id_hogar'        => $idHogar
            ]);

            // 5. Insertar los ítems editados/nuevos y sumar al stock
            $this->insertarLineasYAplicarStock($idCompra, $idHogar, $items);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Elimina una compra revirtiendo primero las cantidades sumadas al inventario
     */
    public function eliminarCompra(int $idCompra, int $idHogar): bool
    {
        $this->db->beginTransaction();
        try {
            $check = $this->db->prepare("SELECT id_compra FROM compras WHERE id_compra = :id AND id_hogar = :id_hogar LIMIT 1");
            $check->execute([':id' => $idCompra, ':id_hogar' => $idHogar]);
            if (!$check->fetchColumn()) {
                $this->db->rollBack();
                return false;
            }

            $this->revertirStockCompra($idCompra, $idHogar);

            $del = $this->db->prepare("DELETE FROM compras WHERE id_compra = :id AND id_hogar = :id_hogar");
            $del->execute([':id' => $idCompra, ':id_hogar' => $idHogar]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Helper interno: resta del inventario las cantidades de una compra antes de editarla o borrarla
     */
    private function revertirStockCompra(int $idCompra, int $idHogar): void
    {
        $stmtOld = $this->db->prepare(
            "SELECT id_producto, cantidad FROM detalle_compras
             WHERE id_compra = :id_compra AND es_solo_cotizacion = 0"
        );
        $stmtOld->execute([':id_compra' => $idCompra]);
        $oldItems = $stmtOld->fetchAll();

        $stmtSubStock = $this->db->prepare(
            "UPDATE inventario_hogar
             SET stock_actual = GREATEST(0, stock_actual - :cantidad), ultima_revision = NOW()
             WHERE id_producto = :id_producto AND id_hogar = :id_hogar"
        );

        foreach ($oldItems as $old) {
            $stmtSubStock->execute([
                ':cantidad'    => (float) $old['cantidad'],
                ':id_producto' => (int) $old['id_producto'],
                ':id_hogar'    => $idHogar
            ]);
        }
    }

    /**
     * Helper interno: inserta líneas en detalle_compras y suma al stock
     */
    private function insertarLineasYAplicarStock(int $idCompra, int $idHogar, array $items): void
    {
        $stmtProdInfo = $this->db->prepare(
            "SELECT contenido_neto FROM productos WHERE id_producto = :id AND id_hogar = :id_hogar LIMIT 1"
        );

        $stmtDet = $this->db->prepare(
            "INSERT INTO detalle_compras (id_compra, id_producto, cantidad, precio_unitario, precio_unidad_base, subtotal, es_solo_cotizacion)
             VALUES (:id_compra, :id_producto, :cantidad, :precio_unitario, :precio_unidad_base, :subtotal, :es_solo_cotizacion)"
        );

        $stmtUpdStock = $this->db->prepare(
            "UPDATE inventario_hogar
             SET stock_actual = stock_actual + :cantidad, ultima_revision = NOW()
             WHERE id_producto = :id_producto AND id_hogar = :id_hogar"
        );

        foreach ($items as $it) {
            $idProducto = (int) $it['id_producto'];
            $cantidad   = max(0.001, (float) $it['cantidad']);
            $precioUnit = max(0.0, (float) $it['precio_unitario']);
            $soloCotiz  = !empty($it['es_solo_cotizacion']) ? 1 : 0;
            $subtotal   = $cantidad * $precioUnit;

            $stmtProdInfo->execute([':id' => $idProducto, ':id_hogar' => $idHogar]);
            $contenidoNeto = (float) ($stmtProdInfo->fetchColumn() ?: 1.0);
            if ($contenidoNeto <= 0) {
                $contenidoNeto = 1.0;
            }

            $precioUnidadBase = $precioUnit / $contenidoNeto;

            $stmtDet->execute([
                ':id_compra'          => $idCompra,
                ':id_producto'        => $idProducto,
                ':cantidad'           => $cantidad,
                ':precio_unitario'    => $precioUnit,
                ':precio_unidad_base' => $precioUnidadBase,
                ':subtotal'           => $subtotal,
                ':es_solo_cotizacion' => $soloCotiz
            ]);

            if ($soloCotiz === 0) {
                $stmtUpdStock->execute([
                    ':cantidad'    => $cantidad,
                    ':id_producto' => $idProducto,
                    ':id_hogar'    => $idHogar
                ]);
            }
        }
    }
}