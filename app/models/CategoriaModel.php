<?php
declare(strict_types=1);

class CategoriaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            "SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.id_categoria = c.id_categoria AND p.activo = 1) AS total_productos
             FROM categorias c
             ORDER BY c.nombre ASC"
        );
        return $stmt->fetchAll();
    }

    public function create(string $nombre, string $icono): bool
    {
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre, icono) VALUES (:nombre, :icono)");
        return $stmt->execute([':nombre' => $nombre, ':icono' => $icono ?: 'bi-basket']);
    }

    public function update(int $idCategoria, string $nombre, string $icono): bool
    {
        $stmt = $this->db->prepare("UPDATE categorias SET nombre = :nombre, icono = :icono WHERE id_categoria = :id");
        return $stmt->execute([':nombre' => $nombre, ':icono' => $icono ?: 'bi-basket', ':id' => $idCategoria]);
    }

    public function delete(int $idCategoria): bool
    {
        $check = $this->db->prepare("SELECT COUNT(*) FROM productos WHERE id_categoria = :id");
        $check->execute([':id' => $idCategoria]);
        if ((int) $check->fetchColumn() > 0) {
            return false; // Protegida por integridad referencial
        }
        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id_categoria = :id");
        return $stmt->execute([':id' => $idCategoria]);
    }
}
