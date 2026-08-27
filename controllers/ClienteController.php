<?php
// ============================================================
// controllers/ClienteController.php
// ============================================================

class ClienteController
{
    private ClienteService $service;

    public function __construct(ClienteService $service)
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
                    $this->actualizar();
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
            $cliente = $this->service->buscar(
                (int)$_GET["id"]
            );

            jsonResponse([
                "success" => true,
                "data" => $cliente
            ], 200);

            return;
        }

        jsonResponse([
            "success" => true,
            "data" => $this->service->listar()
        ], 200);
    }

    private function crear(): void
    {
        $data = getJsonBody();

        $id = $this->service->crear($data);

        jsonResponse([
            "success" => true,
            "mensaje" => "Cliente registrado correctamente",
            "cliente_id" => $id
        ], 201);
    }

    private function actualizar(): void
    {
        if (!isset($_GET["id"])) {
            throw new Exception(
                "Debe especificar el id del cliente",
                400
            );
        }

        $data = getJsonBody();

        $this->service->actualizar(
            (int)$_GET["id"],
            $data
        );

        jsonResponse([
            "success" => true,
            "mensaje" => "Cliente actualizado correctamente"
        ], 200);
    }

    private function eliminar(): void
    {
        if (!isset($_GET["id"])) {
            throw new Exception(
                "Debe especificar el id del cliente",
                400
            );
        }

        $this->service->eliminar(
            (int)$_GET["id"]
        );

        jsonResponse([
            "success" => true,
            "mensaje" => "Cliente eliminado correctamente"
        ], 200);
    }
}