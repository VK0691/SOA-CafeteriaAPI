<?php
// ============================================================
// controllers/PedidoController.php
// ============================================================

class PedidoController
{
    private PedidoService $service;

    public function __construct(PedidoService $service)
    {
        $this->service = $service;
    }

    public function handle(string $method): void
    {
        try {
            switch ($method) {

                case "GET":
                    $this->get();
                    break;

                case "POST":
                    $this->crear();
                    break;

                case "PUT":
                    $this->actualizarEstado();
                    break;

                case "DELETE":
                    $this->eliminar();
                    break;

                default:
                    jsonResponse([
                        "success" => false,
                        "mensaje" => "Método HTTP no permitido"
                    ], 405);
            }
        } catch (Exception $e) {
            jsonResponse([
                "success" => false,
                "mensaje" => $e->getMessage()
            ], $e->getCode() >= 400 ? $e->getCode() : 500);
        }
    }

    private function get(): void
    {
        if (isset($_GET["id"])) {
            $pedido = $this->service->buscar(
                (int)$_GET["id"]
            );

            jsonResponse([
                "success" => true,
                "data" => $pedido
            ], 200);

            return;
        }

        $estado = $_GET["estado"] ?? null;

        jsonResponse([
            "success" => true,
            "data" => $this->service->listar($estado)
        ], 200);
    }

    private function crear(): void
    {
        $data = getJsonBody();

        $resultado = $this->service->crear($data);

        jsonResponse([
            "success" => true,
            "mensaje" => "Pedido registrado correctamente",
            "pedido_id" => $resultado["pedido_id"],
            "total" => $resultado["total"]
        ], 201);
    }

    private function actualizarEstado(): void
    {
        if (!isset($_GET["id"])) {
            throw new Exception(
                "Debe especificar el id del pedido",
                400
            );
        }

        $data = getJsonBody();

        $this->service->cambiarEstado(
            (int)$_GET["id"],
            $data
        );

        jsonResponse([
            "success" => true,
            "mensaje" => "Estado del pedido actualizado correctamente"
        ], 200);
    }

    private function eliminar(): void
    {
        if (!isset($_GET["id"])) {
            throw new Exception(
                "Debe especificar el id del pedido",
                400
            );
        }

        $this->service->eliminar(
            (int)$_GET["id"]
        );

        jsonResponse([
            "success" => true,
            "mensaje" => "Pedido eliminado correctamente"
        ], 200);
    }
}