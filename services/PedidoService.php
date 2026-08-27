<?php
// ============================================================
// services/PedidoService.php
// ============================================================

class PedidoService
{
    private Pedido $model;
    private Cliente $clienteModel;
    private Producto $productoModel;
    private PDO $db;

    // ========================================================
    // REGLA 8. ESTADOS VÁLIDOS
    //
    // Un pedido solamente puede tener estos estados:
    // PENDIENTE
    // PREPARANDO
    // ENTREGADO
    // CANCELADO
    // ========================================================

    private array $estadosPermitidos = [
        "PENDIENTE",
        "PREPARANDO",
        "ENTREGADO",
        "CANCELADO"
    ];

    public function __construct(
        Pedido $model,
        Cliente $clienteModel,
        Producto $productoModel,
        PDO $db
    ) {
        $this->model = $model;
        $this->clienteModel = $clienteModel;
        $this->productoModel = $productoModel;
        $this->db = $db;
    }

    // ========================================================
    // LISTAR PEDIDOS
    // ========================================================

    public function listar(?string $estado = null): array
    {
        // ACTIVIDAD 13:
        // Consulta adicional:
        //
        // GET /pedidos?estado=PENDIENTE

        if ($estado !== null && $estado !== "") {

            $estado = strtoupper($estado);

            // =================================================
            // REGLA 8. ESTADOS VÁLIDOS
            // =================================================

            if (!in_array(
                $estado,
                $this->estadosPermitidos,
                true
            )) {
                throw new Exception(
                    "Estado de pedido no válido",
                    400
                );
            }
        }

        return $this->model->listar($estado);
    }

    // ========================================================
    // CONSULTAR PEDIDO
    // ========================================================

    public function buscar(int $id): array
    {
        if ($id <= 0) {
            throw new Exception(
                "ID de pedido inválido",
                400
            );
        }

        $pedido = $this->model->buscar($id);

        if (!$pedido) {
            throw new Exception(
                "Pedido no encontrado",
                404
            );
        }

        return $pedido;
    }

    // ========================================================
    // CREAR PEDIDO
    // ========================================================

    public function crear(array $data): array
    {
        $clienteId = $data["cliente_id"] ?? null;
        $productos = $data["productos"] ?? null;

        // VALIDACIÓN:
        // cliente_id debe existir y ser válido.
        if (
            filter_var(
                $clienteId,
                FILTER_VALIDATE_INT
            ) === false ||
            (int)$clienteId <= 0
        ) {
            throw new Exception(
                "cliente_id es obligatorio y debe ser válido",
                400
            );
        }

        $clienteId = (int)$clienteId;

        // ====================================================
        // REGLA 5. CLIENTE EXISTENTE
        //
        // No se puede registrar un pedido para un cliente
        // inexistente.
        // ====================================================

        if (!$this->clienteModel->buscar($clienteId)) {
            throw new Exception(
                "El cliente no existe",
                404
            );
        }

        // VALIDACIÓN:
        // El pedido debe contener productos.
        if (
            !is_array($productos) ||
            count($productos) === 0
        ) {
            throw new Exception(
                "El pedido debe contener al menos un producto",
                400
            );
        }

        $items = [];
        $total = 0;

        foreach ($productos as $item) {

            $productoId = $item["producto_id"] ?? null;
            $cantidad = $item["cantidad"] ?? null;

            // VALIDACIÓN DE PRODUCTO_ID
            if (
                filter_var(
                    $productoId,
                    FILTER_VALIDATE_INT
                ) === false ||
                (int)$productoId <= 0
            ) {
                throw new Exception(
                    "producto_id inválido",
                    400
                );
            }

            // =================================================
            // REGLA 6. CANTIDAD VÁLIDA
            //
            // La cantidad debe ser mayor que 0.
            // cantidad > 0
            // =================================================

            if (
                filter_var(
                    $cantidad,
                    FILTER_VALIDATE_INT
                ) === false ||
                (int)$cantidad <= 0
            ) {
                throw new Exception(
                    "La cantidad debe ser mayor que 0",
                    400
                );
            }

            $productoId = (int)$productoId;
            $cantidad = (int)$cantidad;

            // =================================================
            // REGLA 5 / VALIDACIÓN:
            // El producto debe existir.
            // =================================================

            $producto = $this->productoModel->buscar(
                $productoId
            );

            if (!$producto) {
                throw new Exception(
                    "El producto con ID " .
                    $productoId .
                    " no existe",
                    404
                );
            }

            // =================================================
            // REGLA 3. PRODUCTO DISPONIBLE
            //
            // No se puede agregar al pedido un producto
            // que tenga activo = false.
            // =================================================

            if ((int)$producto["activo"] !== 1) {
                throw new Exception(
                    "El producto " .
                    $producto["nombre"] .
                    " no está disponible",
                    409
                );
            }

            // =================================================
            // REGLA 4. EXISTENCIA SUFICIENTE
            //
            // La cantidad solicitada no puede superar
            // el stock disponible.
            // =================================================

            if ($cantidad > (int)$producto["stock"]) {
                throw new Exception(
                    "Stock insuficiente para el producto " .
                    $producto["nombre"] .
                    ". Stock disponible: " .
                    $producto["stock"],
                    409
                );
            }

            // =================================================
            // REGLA 7. CÁLCULO AUTOMÁTICO
            //
            // El cliente NO envía precio, subtotal ni total.
            //
            // subtotal = precio × cantidad
            // =================================================

            $precio = (float)$producto["precio"];

            $subtotal = round(
                $precio * $cantidad,
                2
            );

            // =================================================
            // REGLA 7. CÁLCULO AUTOMÁTICO DEL TOTAL
            //
            // total = suma de subtotales
            // =================================================

            $total += $subtotal;

            $items[] = [
                "producto_id" => $productoId,
                "cantidad" => $cantidad,
                "precio_unitario" => $precio,
                "subtotal" => $subtotal
            ];
        }

        // Redondear el total a dos decimales.
        $total = round($total, 2);

        // ====================================================
        // TRANSACCIÓN MYSQL
        //
        // Se guardará:
        // 1. Pedido
        // 2. Detalle del pedido
        // 3. Actualización del stock
        //
        // Si ocurre un error, se deshacen todas las operaciones.
        // ====================================================

        try {

            $this->db->beginTransaction();

            // =================================================
            // GUARDAR PEDIDO
            // El estado inicial será PENDIENTE.
            // =================================================

            $pedidoId = $this->model->crearPedido(
                $clienteId,
                $total
            );

            foreach ($items as $item) {

                // Volvemos a consultar el producto para comprobar
                // que el stock no haya cambiado.
                $productoActual =
                    $this->productoModel->buscar(
                        $item["producto_id"]
                    );

                // =================================================
                // REGLA 3. PRODUCTO DISPONIBLE
                // REGLA 4. EXISTENCIA SUFICIENTE
                //
                // Segunda comprobación antes de descontar stock.
                // =================================================

                if (
                    !$productoActual ||
                    (int)$productoActual["activo"] !== 1 ||
                    $item["cantidad"] >
                    (int)$productoActual["stock"]
                ) {
                    throw new Exception(
                        "El stock cambió mientras se procesaba el pedido",
                        409
                    );
                }

                // =================================================
                // ACTUALIZAR STOCK
                // =================================================

                $actualizado =
                    $this->productoModel->descontarStock(
                        $item["producto_id"],
                        $item["cantidad"]
                    );

                if (!$actualizado) {
                    throw new Exception(
                        "No fue posible actualizar el stock",
                        409
                    );
                }

                // =================================================
                // GUARDAR DETALLE DEL PEDIDO
                //
                // Aquí se almacena:
                // - producto
                // - cantidad
                // - precio unitario obtenido del servidor
                // - subtotal calculado por el servidor
                // =================================================

                $this->model->crearDetalle(
                    $pedidoId,
                    $item["producto_id"],
                    $item["cantidad"],
                    $item["precio_unitario"],
                    $item["subtotal"]
                );
            }

            // Confirmar todas las operaciones.
            $this->db->commit();

            return [
                "pedido_id" => $pedidoId,
                "total" => $total
            ];

        } catch (Exception $e) {

            // Si ocurre cualquier regla de negocio o error,
            // deshacer la transacción.
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;

        } catch (PDOException $e) {

            // Error interno de MySQL.
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw new Exception(
                "No se pudo registrar el pedido",
                500
            );
        }
    }

    // ========================================================
    // CAMBIAR ESTADO DEL PEDIDO
    // ========================================================

    public function cambiarEstado(
        int $id,
        array $data
    ): void {

        // VALIDACIÓN:
        // El pedido debe existir.
        $this->buscar($id);

        $estado = strtoupper(
            trim((string)($data["estado"] ?? ""))
        );

        // VALIDACIÓN:
        // El estado es obligatorio.
        if ($estado === "") {
            throw new Exception(
                "El estado es obligatorio",
                400
            );
        }

        // ====================================================
        // REGLA 8. ESTADOS VÁLIDOS
        //
        // Estados permitidos:
        // PENDIENTE
        // PREPARANDO
        // ENTREGADO
        // CANCELADO
        // ====================================================

        if (!in_array(
            $estado,
            $this->estadosPermitidos,
            true
        )) {
            throw new Exception(
                "Estado no válido. Estados permitidos: " .
                "PENDIENTE, PREPARANDO, ENTREGADO, CANCELADO",
                400
            );
        }

        $this->model->cambiarEstado(
            $id,
            $estado
        );
    }

    // ========================================================
    // ELIMINAR / CANCELAR PEDIDO
    // ========================================================

    public function eliminar(int $id): void
    {
        $pedido = $this->buscar($id);

        // REGLA DE NEGOCIO:
        // No se permite eliminar un pedido que ya fue entregado.
        if ($pedido["estado"] === "ENTREGADO") {
            throw new Exception(
                "No se puede eliminar un pedido entregado",
                409
            );
        }

        $this->model->eliminar($id);
    }
}