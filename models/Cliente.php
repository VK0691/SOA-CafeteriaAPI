<?php
// ============================================================
// models/Cliente.php
// ============================================================

class Cliente
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function listar(): array
    {
        $sql = "SELECT id, cedula, nombre, correo
                FROM clientes
                ORDER BY id DESC";

        return $this->db->query($sql)->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, cedula, nombre, correo
             FROM clientes
             WHERE id = ?"
        );

        $stmt->execute([$id]);

        $cliente = $stmt->fetch();

        return $cliente ?: null;
    }

    public function buscarPorCedula(string $cedula): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, cedula, nombre, correo
             FROM clientes
             WHERE cedula = ?"
        );

        $stmt->execute([$cedula]);

        $cliente = $stmt->fetch();

        return $cliente ?: null;
    }

    public function crear(
        string $cedula,
        string $nombre,
        string $correo
    ): int {
        $stmt = $this->db->prepare(
            "INSERT INTO clientes
             (cedula, nombre, correo)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $cedula,
            $nombre,
            $correo
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function actualizar(
        int $id,
        string $cedula,
        string $nombre,
        string $correo
    ): bool {
        $stmt = $this->db->prepare(
            "UPDATE clientes
             SET cedula = ?, nombre = ?, correo = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $cedula,
            $nombre,
            $correo,
            $id
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM clientes WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}