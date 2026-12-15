<?php
declare(strict_types=1);

class TirillaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Normaliza el texto crudo de una línea de tirilla para comparación consistente
     */
    public function normalizarTexto(string $texto): string
    {
        $texto = mb_strtoupper(trim($texto), 'UTF-8');
        $texto = preg_replace('/\s+/', ' ', $texto);
        return mb_substr($texto, 0, 180, 'UTF-8');
    }

    /**
     * Busca el id_producto asociado a un texto de tirilla (primero por tienda exacta, luego global del hogar y por similitud)
     */
    public function homologarLinea(int $idHogar, int $idTienda, string $textoCrudo): ?int
    {
        $norm = $this->normalizarTexto($textoCrudo);
        if ($norm === '') {
            return null;
        }

        // 1. Coincidencia exacta en la misma tienda
        if ($idTienda > 0) {
            $stmt = $this->db->prepare(
                "SELECT id_producto FROM producto_alias_tirilla
                 WHERE id_hogar = :id_hogar AND id_tienda = :id_tienda AND texto_tirilla = :texto
                 LIMIT 1"
            );
            $stmt->execute([
                ':id_hogar'  => $idHogar,
                ':id_tienda' => $idTienda,
                ':texto'     => $norm
            ]);
            $idProd = $stmt->fetchColumn();
            if ($idProd) {
                return (int) $idProd;
            }
        }

        // 2. Coincidencia exacta en cualquier tienda del hogar
        $stmtAny = $this->db->prepare(
            "SELECT id_producto FROM producto_alias_tirilla
             WHERE id_hogar = :id_hogar AND texto_tirilla = :texto
             ORDER BY usos DESC LIMIT 1"
        );
        $stmtAny->execute([':id_hogar' => $idHogar, ':texto' => $norm]);
        $idProdAny = $stmtAny->fetchColumn();
        if ($idProdAny) {
            return (int) $idProdAny;
        }

        // 3. Similitud básica por palabras clave contra el catálogo del hogar
        $palabras = array_filter(explode(' ', $norm), static fn($w) => mb_strlen($w, 'UTF-8') >= 4);
        if (!empty($palabras)) {
            $primera = '%' . reset($palabras) . '%';
            $stmtCat = $this->db->prepare(
                "SELECT id_producto FROM productos
                 WHERE id_hogar = :id_hogar AND activo = 1
                   AND (UPPER(nombre_estandar) LIKE :p1 OR UPPER(marca) LIKE :p2)
                 LIMIT 1"
            );
            $stmtCat->execute([':id_hogar' => $idHogar, ':p1' => $primera, ':p2' => $primera]);
            $idSim = $stmtCat->fetchColumn();
            if ($idSim) {
                return (int) $idSim;
            }
        }

        return null;
    }

    /**
     * Memoriza o incrementa el contador de uso de un alias de tirilla para futuras compras
     */
    public function guardarAlias(int $idHogar, ?int $idTienda, int $idProducto, string $textoCrudo): void
    {
        $norm = $this->normalizarTexto($textoCrudo);
        if ($norm === '' || $idProducto <= 0) {
            return;
        }

        $sql = "INSERT INTO producto_alias_tirilla (id_hogar, id_tienda, id_producto, texto_tirilla, usos)
                VALUES (:id_hogar, :id_tienda, :id_producto, :texto, 1)
                ON DUPLICATE KEY UPDATE
                    id_producto = VALUES(id_producto),
                    usos = usos + 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_hogar'    => $idHogar,
            ':id_tienda'   => ($idTienda && $idTienda > 0) ? $idTienda : null,
            ':id_producto' => $idProducto,
            ':texto'       => $norm
        ]);
    }

    /**
     * Intenta detectar el id_tienda por el nombre leído en la cabecera de la tirilla
     */
    public function detectarTiendaPorNombre(int $idHogar, string $nombreLeido): int
    {
        $clean = mb_strtoupper(trim($nombreLeido), 'UTF-8');
        if ($clean === '') {
            return 0;
        }

        $stmt = $this->db->prepare(
            "SELECT id_tienda, nombre FROM tiendas WHERE id_hogar = :id_hogar AND activo = 1"
        );
        $stmt->execute([':id_hogar' => $idHogar]);
        $tiendas = $stmt->fetchAll();

        foreach ($tiendas as $t) {
            $tNom = mb_strtoupper($t['nombre'], 'UTF-8');
            if (str_contains($clean, $tNom) || str_contains($tNom, $clean)) {
                return (int) $t['id_tienda'];
            }
        }
        return 0;
    }

    /**
     * Listado de alias aprendidos para visualización y mantenimiento
     */
    public function getAllAliasByHogar(int $idHogar): array
    {
        $sql = "SELECT a.*, p.nombre_estandar, p.marca, t.nombre AS tienda_nombre
                FROM producto_alias_tirilla a
                INNER JOIN productos p ON a.id_producto = p.id_producto
                LEFT JOIN tiendas t ON a.id_tienda = t.id_tienda
                WHERE a.id_hogar = :id_hogar
                ORDER BY a.usos DESC, a.actualizado_en DESC
                LIMIT 50";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_hogar' => $idHogar]);
        return $stmt->fetchAll();
    }
}
