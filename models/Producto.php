<?php
// ============================================================
// models/Producto.php
// ============================================================

class Producto
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function listar(?string $categoria = null, ?string $nombre = null): array
    {
        $sql = "SELECT id, nombre, categoria, precio, stock, activo
                FROM productos
                WHERE 1 = 1";

        $params = [];

        if ($categoria !== null && $categoria !== '') {
            $sql .= " AND categoria = ?";
            $params[] = $categoria;
        }

        if ($nombre !== null && $nombre !== '') {
            $sql .= " AND nombre LIKE ?";
            $params[] = "%" . $nombre . "%";
        }

        $sql .= " ORDER BY id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, nombre, categoria, precio, stock, activo
             FROM productos
             WHERE id = ?"
        );

        $stmt->execute([$id]);

        $producto = $stmt->fetch();

        return $producto ?: null;
    }

    public function crear(
        string $nombre,
        string $categoria,
        float $precio,
        int $stock,
        bool $activo
    ): int {
        $stmt = $this->db->prepare(
            "INSERT INTO productos
             (nombre, categoria, precio, stock, activo)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $nombre,
            $categoria,
            $precio,
            $stock,
            $activo ? 1 : 0
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function actualizar(
        int $id,
        array $datos
    ): bool {
        $campos = [];
        $params = [];

        if (array_key_exists("nombre", $datos)) {
            $campos[] = "nombre = ?";
            $params[] = $datos["nombre"];
        }

        if (array_key_exists("categoria", $datos)) {
            $campos[] = "categoria = ?";
            $params[] = $datos["categoria"];
        }

        if (array_key_exists("precio", $datos)) {
            $campos[] = "precio = ?";
            $params[] = $datos["precio"];
        }

        if (array_key_exists("stock", $datos)) {
            $campos[] = "stock = ?";
            $params[] = $datos["stock"];
        }

        if (array_key_exists("activo", $datos)) {
            $campos[] = "activo = ?";
            $params[] = $datos["activo"] ? 1 : 0;
        }

        if (empty($campos)) {
            return false;
        }

        $params[] = $id;

        $sql = "UPDATE productos
                SET " . implode(", ", $campos) . "
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM productos WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }

    public function descontarStock(
        int $productoId,
        int $cantidad
    ): bool {
        $stmt = $this->db->prepare(
            "UPDATE productos
             SET stock = stock - ?
             WHERE id = ?
             AND stock >= ?"
        );

        $stmt->execute([
            $cantidad,
            $productoId,
            $cantidad
        ]);

        return $stmt->rowCount() > 0;
    }
}