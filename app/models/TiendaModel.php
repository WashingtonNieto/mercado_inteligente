<?php
declare(strict_types=1);

class TiendaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAllByHogar(int $idHogar): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM tiendas WHERE id_hogar = :id_hogar ORDER BY activo DESC, nombre ASC"
        );
        $stmt->execute([':id_hogar' => $idHogar]);
        return $stmt->fetchAll();
    }

    public function findById(int $idTienda, int $idHogar): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM tiendas WHERE id_tienda = :id AND id_hogar = :id_hogar LIMIT 1"
        );
        $stmt->execute([':id' => $idTienda, ':id_hogar' => $idHogar]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $idHogar, array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO tiendas (id_hogar, nombre, sucursal_zona, tipo_tienda, direccion)
             VALUES (:id_hogar, :nombre, :sucursal_zona, :tipo_tienda, :direccion)"
        );
        return $stmt->execute([
            ':id_hogar'      => $idHogar,
            ':nombre'        => $data['nombre'],
            ':sucursal_zona' => $data['sucursal_zona'] ?: null,
            ':tipo_tienda'   => $data['tipo_tienda'],
            ':direccion'     => $data['direccion'] ?: null
        ]);
    }

    public function update(int $idTienda, int $idHogar, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE tiendas
             SET nombre = :nombre, sucursal_zona = :sucursal_zona, tipo_tienda = :tipo_tienda,
                 direccion = :direccion, activo = :activo
             WHERE id_tienda = :id AND id_hogar = :id_hogar"
        );
        return $stmt->execute([
            ':nombre'        => $data['nombre'],
            ':sucursal_zona' => $data['sucursal_zona'] ?: null,
            ':tipo_tienda'   => $data['tipo_tienda'],
            ':direccion'     => $data['direccion'] ?: null,
            ':activo'        => (int) $data['activo'],
            ':id'            => $idTienda,
            ':id_hogar'      => $idHogar
        ]);
    }

    public function delete(int $idTienda, int $idHogar): bool
    {
        // Desactivación lógica si tiene compras asociadas, o borrado físico si no tiene historial
        $check = $this->db->prepare("SELECT COUNT(*) FROM compras WHERE id_tienda = :id");
        $check->execute([':id' => $idTienda]);

        if ((int) $check->fetchColumn() > 0) {
            $stmt = $this->db->prepare("UPDATE tiendas SET activo = 0 WHERE id_tienda = :id AND id_hogar = :id_hogar");
            return $stmt->execute([':id' => $idTienda, ':id_hogar' => $idHogar]);
        }

        $stmt = $this->db->prepare("DELETE FROM tiendas WHERE id_tienda = :id AND id_hogar = :id_hogar");
        return $stmt->execute([':id' => $idTienda, ':id_hogar' => $idHogar]);
    }
}
