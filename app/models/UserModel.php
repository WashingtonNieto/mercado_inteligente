<?php
declare(strict_types=1);

class UserModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Busca un usuario activo por correo electrónico junto con los datos de su hogar
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT u.id_usuario, u.id_hogar, u.nombre, u.email, u.password_hash, u.rol, u.activo,
                       h.nombre_hogar
                FROM usuarios u
                INNER JOIN hogares h ON u.id_hogar = h.id_hogar
                WHERE u.email = :email
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    /**
     * Verifica si existe un hogar activo por ID (para unirse a un hogar familiar)
     */
    public function hogarExists(int $idHogar): bool
    {
        $stmt = $this->db->prepare("SELECT id_hogar FROM hogares WHERE id_hogar = :id AND estado = 1 LIMIT 1");
        $stmt->execute([':id' => $idHogar]);
        return (bool) $stmt->fetchColumn();
    }

    /**
     * Registra un usuario nuevo creando su propio hogar o uniéndose a uno existente (Transaccional)
     */
    public function registerUser(
        string $nombre,
        string $email,
        string $password,
        string $modoHogar,
        string $nombreHogar = '',
        int $idHogarExistente = 0
    ): int {
        $this->db->beginTransaction();

        try {
            if ($modoHogar === 'nuevo') {
                $stmtHogar = $this->db->prepare("INSERT INTO hogares (nombre_hogar) VALUES (:nombre_hogar)");
                $stmtHogar->execute([':nombre_hogar' => $nombreHogar]);
                $idHogar = (int) $this->db->lastInsertId();
                $rol = 'admin';

                // Crear tiendas por defecto para el nuevo hogar
                $stmtTiendas = $this->db->prepare(
                    "INSERT INTO tiendas (id_hogar, nombre, tipo_tienda) VALUES 
                     (:h1, 'Tiendas D1', 'Hard Discount'),
                     (:h2, 'Ara', 'Hard Discount'),
                     (:h3, 'Supermercado Local', 'Supermercado')"
                );
                $stmtTiendas->execute([':h1' => $idHogar, ':h2' => $idHogar, ':h3' => $idHogar]);
            } else {
                $idHogar = $idHogarExistente;
                $rol = 'miembro';
            }

            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            $stmtUser = $this->db->prepare(
                "INSERT INTO usuarios (id_hogar, nombre, email, password_hash, rol)
                 VALUES (:id_hogar, :nombre, :email, :password_hash, :rol)"
            );
            $stmtUser->execute([
                ':id_hogar'      => $idHogar,
                ':nombre'        => $nombre,
                ':email'         => $email,
                ':password_hash' => $passwordHash,
                ':rol'           => $rol
            ]);

            $newUserId = (int) $this->db->lastInsertId();
            $this->db->commit();

            return $newUserId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Registra fecha y hora del último inicio de sesión
     */
    public function updateLastLogin(int $idUsuario): void
    {
        $stmt = $this->db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id_usuario = :id");
        $stmt->execute([':id' => $idUsuario]);
    }



    public function getMembersByHogar(int $idHogar): array
    {
        $stmt = $this->db->prepare(
            "SELECT id_usuario, nombre, email, rol, activo, ultimo_acceso, created_at
             FROM usuarios
             WHERE id_hogar = :id_hogar
             ORDER BY rol ASC, nombre ASC"
        );
        $stmt->execute([':id_hogar' => $idHogar]);
        return $stmt->fetchAll();
    }

    public function updateMemberRoleAndStatus(int $idUsuario, int $idHogar, string $rol, int $activo): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE usuarios SET rol = :rol, activo = :activo
             WHERE id_usuario = :id AND id_hogar = :id_hogar"
        );
        return $stmt->execute([
            ':rol'      => $rol === 'admin' ? 'admin' : 'miembro',
            ':activo'   => $activo ? 1 : 0,
            ':id'       => $idUsuario,
            ':id_hogar' => $idHogar
        ]);
    }

}
