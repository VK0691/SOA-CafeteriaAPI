<?php
// ============================================================
// models/Pedido.php
// ============================================================

class Pedido
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function listar(?string $estado = null): array
    {
        $sql = "SELECT
                    p.id,
                    p.cliente_id,
                    c.nombre AS cliente,
                    p.fecha,
                    p.estado,
                    p.total
                FROM pedidos p
                INNER JOIN clientes c
                    ON c.id = p.cliente_id";

        $params = [];

        if ($estado !== null && $estado !== '') {
            $sql .= " WHERE p.estado = ?";
            $params[] = $estado;
        }

        $sql .= " ORDER BY p.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT
                p.id,
                p.cliente_id,
                c.nombre AS cliente,
                p.fecha,
                p.estado,
                p.total
             FROM pedidos p
             INNER JOIN clientes c
                 ON c.id = p.cliente_id
             WHERE p.id = ?"
        );

        $stmt->execute([$id]);

        $pedido = $stmt->fetch();

        if (!$pedido) {
            return null;
        }

        $stmtDetalle = $this->db->prepare(
            "SELECT
                d.id,
                d.producto_id,
                pr.nombre AS producto,
                d.cantidad,
                d.precio_unitario,
                d.subtotal
             FROM detalle_pedido d
             INNER JOIN productos pr
                 ON pr.id = d.producto_id
             WHERE d.pedido_id = ?
             ORDER BY d.id"
        );

        $stmtDetalle->execute([$id]);

        $pedido["detalles"] = $stmtDetalle->fetchAll();

        return $pedido;
    }

    public function crearPedido(
        int $clienteId,
        float $total
    ): int {
        $stmt = $this->db->prepare(
            "INSERT INTO pedidos
             (cliente_id, estado, total)
             VALUES (?, 'PENDIENTE', ?)"
        );

        $stmt->execute([
            $clienteId,
            $total
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function crearDetalle(
        int $pedidoId,
        int $productoId,
        int $cantidad,
        float $precioUnitario,
        float $subtotal
    ): void {
        $stmt = $this->db->prepare(
            "INSERT INTO detalle_pedido
             (pedido_id, producto_id, cantidad, precio_unitario, subtotal)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $pedidoId,
            $productoId,
            $cantidad,
            $precioUnitario,
            $subtotal
        ]);
    }

    public function cambiarEstado(
        int $id,
        string $estado
    ): bool {
        $stmt = $this->db->prepare(
            "UPDATE pedidos
             SET estado = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $estado,
            $id
        ]);

        return $stmt->rowCount() > 0;
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM pedidos
             WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }
}