<?php
// ============================================================
// controllers/ProductoController.php
// ============================================================

class ProductoController
{
    private ProductoService $service;

    public function __construct(ProductoService $service)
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
            $producto = $this->service->buscar(
                (int)$_GET["id"]
            );

            jsonResponse([
                "success" => true,
                "data" => $producto
            ], 200);

            return;
        }

        $categoria = $_GET["categoria"] ?? null;
        $nombre = $_GET["nombre"] ?? null;

        jsonResponse([
            "success" => true,
            "data" => $this->service->listar(
                $categoria,
                $nombre
            )
        ], 200);
    }

    private function crear(): void
    {
        $data = getJsonBody();

        $id = $this->service->crear($data);

        jsonResponse([
            "success" => true,
            "mensaje" => "Producto registrado correctamente",
            "producto_id" => $id
        ], 201);
    }

    private function actualizar(): void
    {
        if (!isset($_GET["id"])) {
            throw new Exception(
                "Debe especificar el id del producto",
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
            "mensaje" => "Producto actualizado correctamente"
        ], 200);
    }

    private function eliminar(): void
    {
        if (!isset($_GET["id"])) {
            throw new Exception(
                "Debe especificar el id del producto",
                400
            );
        }

        $this->service->eliminar(
            (int)$_GET["id"]
        );

        jsonResponse([
            "success" => true,
            "mensaje" => "Producto eliminado correctamente"
        ], 200);
    }
}