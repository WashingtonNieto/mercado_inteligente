<?php
declare(strict_types=1);

class ProductoModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAllByHogar(int $idHogar): array
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre, c.icono AS categoria_icono,
                       COALESCE(ih.stock_actual, 0) AS stock_actual,
                       COALESCE(ih.stock_minimo, 1) AS stock_minimo,
                       COALESCE(ih.ubicacion_casa, 'Alacena') AS ubicacion_casa,
                       (SELECT COUNT(*) FROM producto_alias pa WHERE pa.id_producto = p.id_producto) AS total_alias
                FROM productos p
                INNER JOIN categorias c ON p.id_categoria = c.id_categoria
                LEFT JOIN inventario_hogar ih ON ih.id_producto = p.id_producto AND ih.id_hogar = p.id_hogar
                WHERE p.id_hogar = :id_hogar AND p.activo = 1
                ORDER BY p.es_destacado DESC, p.nombre_estandar ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_hogar' => $idHogar]);
        return $stmt->fetchAll();
    }

    public function findById(int $idProducto, int $idHogar): ?array
    {
        $sql = "SELECT p.*, COALESCE(ih.stock_minimo, 1) AS stock_minimo, COALESCE(ih.ubicacion_casa, 'Alacena') AS ubicacion_casa
                FROM productos p
                LEFT JOIN inventario_hogar ih ON ih.id_producto = p.id_producto AND ih.id_hogar = p.id_hogar
                WHERE p.id_producto = :id AND p.id_hogar = :id_hogar LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idProducto, ':id_hogar' => $idHogar]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $idHogar, array $data): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO productos (id_hogar, id_categoria, nombre_estandar, marca, codigo_barras, unidad_base, contenido_neto, es_destacado, ruta_imagen)
                 VALUES (:id_hogar, :id_categoria, :nombre_estandar, :marca, :codigo_barras, :unidad_base, :contenido_neto, :es_destacado, :ruta_imagen)"
            );
            $stmt->execute([
                ':id_hogar'        => $idHogar,
                ':id_categoria'    => (int) $data['id_categoria'],
                ':nombre_estandar' => $data['nombre_estandar'],
                ':marca'           => $data['marca'] ?: 'Genérica',
                ':codigo_barras'   => $data['codigo_barras'] ?: null,
                ':unidad_base'     => $data['unidad_base'],
                ':contenido_neto'  => (float) $data['contenido_neto'],
                ':es_destacado'    => (int) $data['es_destacado'],
                ':ruta_imagen'     => $data['ruta_imagen']
            ]);

            $idProducto = (int) $this->db->lastInsertId();

            // Inicializar fila en inventario_hogar
            $stmtInv = $this->db->prepare(
                "INSERT INTO inventario_hogar (id_hogar, id_producto, stock_actual, stock_minimo, ubicacion_casa)
                 VALUES (:id_hogar, :id_producto, 0.00, :stock_minimo, :ubicacion_casa)"
            );
            $stmtInv->execute([
                ':id_hogar'       => $idHogar,
                ':id_producto'    => $idProducto,
                ':stock_minimo'   => (float) ($data['stock_minimo'] ?? 1),
                ':ubicacion_casa' => $data['ubicacion_casa'] ?: 'Alacena'
            ]);

            $this->db->commit();
            return $idProducto;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update(int $idProducto, int $idHogar, array $data): bool
    {
        $this->db->beginTransaction();
        try {
            $sql = "UPDATE productos
                    SET id_categoria = :id_categoria, nombre_estandar = :nombre_estandar, marca = :marca,
                        codigo_barras = :codigo_barras, unidad_base = :unidad_base, contenido_neto = :contenido_neto,
                        es_destacado = :es_destacado";

            $params = [
                ':id_categoria'    => (int) $data['id_categoria'],
                ':nombre_estandar' => $data['nombre_estandar'],
                ':marca'           => $data['marca'] ?: 'Genérica',
                ':codigo_barras'   => $data['codigo_barras'] ?: null,
                ':unidad_base'     => $data['unidad_base'],
                ':contenido_neto'  => (float) $data['contenido_neto'],
                ':es_destacado'    => (int) $data['es_destacado'],
                ':id'              => $idProducto,
                ':id_hogar'        => $idHogar
            ];

            if (!empty($data['ruta_imagen'])) {
                $sql .= ", ruta_imagen = :ruta_imagen";
                $params[':ruta_imagen'] = $data['ruta_imagen'];
            }

            $sql .= " WHERE id_producto = :id AND id_hogar = :id_hogar";
            $this->db->prepare($sql)->execute($params);

            $stmtInv = $this->db->prepare(
                "UPDATE inventario_hogar SET stock_minimo = :stock_minimo, ubicacion_casa = :ubicacion
                 WHERE id_producto = :id AND id_hogar = :id_hogar"
            );
            $stmtInv->execute([
                ':stock_minimo' => (float) ($data['stock_minimo'] ?? 1),
                ':ubicacion'    => $data['ubicacion_casa'] ?: 'Alacena',
                ':id'           => $idProducto,
                ':id_hogar'     => $idHogar
            ]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function delete(int $idProducto, int $idHogar): bool
    {
        // Baja lógica para preservar históricos de precios en detalle_compras
        $stmt = $this->db->prepare("UPDATE productos SET activo = 0 WHERE id_producto = :id AND id_hogar = :id_hogar");
        return $stmt->execute([':id' => $idProducto, ':id_hogar' => $idHogar]);
    }

    // --- GESTIÓN DE ALIAS DE TIRILLA ---
    public function getAliasesByProducto(int $idProducto): array
    {
        $sql = "SELECT pa.*, t.nombre AS tienda_nombre
                FROM producto_alias pa
                LEFT JOIN tiendas t ON pa.id_tienda = t.id_tienda
                WHERE pa.id_producto = :id
                ORDER BY pa.id_alias DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idProducto]);
        return $stmt->fetchAll();
    }

    public function addAlias(int $idProducto, ?int $idTienda, string $textoTirilla): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO producto_alias (id_producto, id_tienda, texto_tirilla) VALUES (:id_prod, :id_tienda, :texto)"
        );
        return $stmt->execute([
            ':id_prod'   => $idProducto,
            ':id_tienda' => $idTienda ?: null,
            ':texto'     => mb_strtoupper(trim($textoTirilla))
        ]);
    }

    public function deleteAlias(int $idAlias, int $idHogar): bool
    {
        $sql = "DELETE pa FROM producto_alias pa
                INNER JOIN productos p ON pa.id_producto = p.id_producto
                WHERE pa.id_alias = :id_alias AND p.id_hogar = :id_hogar";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id_alias' => $idAlias, ':id_hogar' => $idHogar]);
    }


/**
     * Busca un producto activo del hogar por su código de barras exacto
     */
    public function findByBarcode(string $codigoBarras, int $idHogar): ?array
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre,
                       COALESCE(ih.stock_actual, 0) AS stock_actual,
                       COALESCE(ih.stock_minimo, 1) AS stock_minimo,
                       COALESCE(ih.ubicacion_casa, 'Alacena') AS ubicacion_casa
                FROM productos p
                INNER JOIN categorias c ON p.id_categoria = c.id_categoria
                LEFT JOIN inventario_hogar ih ON ih.id_producto = p.id_producto AND ih.id_hogar = p.id_hogar
                WHERE p.codigo_barras = :codigo AND p.id_hogar = :id_hogar AND p.activo = 1
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':codigo' => trim($codigoBarras), ':id_hogar' => $idHogar]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Búsqueda rápida por nombre, marca o código para Modo Góndola
     */
    public function searchQuick(string $termino, int $idHogar): array
    {
        $sql = "SELECT p.id_producto, p.nombre_estandar, p.marca, p.codigo_barras,
                       p.unidad_base, p.contenido_neto, p.ruta_imagen,
                       COALESCE(ih.stock_actual, 0) AS stock_actual,
                       COALESCE(ih.stock_minimo, 1) AS stock_minimo
                FROM productos p
                LEFT JOIN inventario_hogar ih ON ih.id_producto = p.id_producto AND ih.id_hogar = p.id_hogar
                WHERE p.id_hogar = :id_hogar AND p.activo = 1
                  AND (p.nombre_estandar LIKE :q1 OR p.marca LIKE :q2 OR p.codigo_barras LIKE :q3)
                ORDER BY p.es_destacado DESC, p.nombre_estandar ASC
                LIMIT 15";

        $like = '%' . trim($termino) . '%';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_hogar' => $idHogar,
            ':q1'       => $like,
            ':q2'       => $like,
            ':q3'       => $like
        ]);
        return $stmt->fetchAll();
    }

    /**
     * Asocia un código de barras escaneado en góndola a un producto existente
     */
    public function bindBarcode(int $idProducto, int $idHogar, string $codigoBarras): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE productos SET codigo_barras = :codigo
             WHERE id_producto = :id AND id_hogar = :id_hogar"
        );
        return $stmt->execute([
            ':codigo'   => trim($codigoBarras),
            ':id'       => $idProducto,
            ':id_hogar' => $idHogar
        ]);
    }

    /**
     * Actualiza la foto de referencia tomada directamente desde la cámara en góndola
     */
    public function updatePhoto(int $idProducto, int $idHogar, string $rutaImagen): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE productos SET ruta_imagen = :ruta
             WHERE id_producto = :id AND id_hogar = :id_hogar"
        );
        return $stmt->execute([
            ':ruta'     => $rutaImagen,
            ':id'       => $idProducto,
            ':id_hogar' => $idHogar
        ]);
    }    
}
