<?php
// ============================================================
// services/ProductoService.php
// ============================================================

class ProductoService
{
    private Producto $model;

    public function __construct(Producto $model)
    {
        $this->model = $model;
    }

    // ========================================================
    // LISTAR PRODUCTOS
    // ========================================================

    public function listar(
        ?string $categoria = null,
        ?string $nombre = null
    ): array {
        // ACTIVIDAD 13:
        // Consulta adicional por categoría o nombre.
        //
        // Ejemplos:
        // GET /productos?categoria=Bebidas
        // GET /productos?nombre=cafe

        return $this->model->listar(
            $categoria,
            $nombre
        );
    }

    // ========================================================
    // CONSULTAR PRODUCTO
    // ========================================================

    public function buscar(int $id): array
    {
        // VALIDACIÓN DE INFORMACIÓN RECIBIDA
        if ($id <= 0) {
            throw new Exception(
                "ID de producto inválido",
                400
            );
        }

        $producto = $this->model->buscar($id);

        // VALIDACIÓN:
        // El producto debe existir.
        if (!$producto) {
            throw new Exception(
                "Producto no encontrado",
                404
            );
        }

        return $producto;
    }

    // ========================================================
    // CREAR PRODUCTO
    // ========================================================

    public function crear(array $data): int
    {
        $nombre = trim((string)($data["nombre"] ?? ""));
        $categoria = trim((string)($data["categoria"] ?? ""));
        $precio = $data["precio"] ?? null;
        $stock = $data["stock"] ?? null;
        $activo = $data["activo"] ?? true;

        // VALIDACIÓN DE INFORMACIÓN RECIBIDA
        if ($nombre === "" || $categoria === "") {
            throw new Exception(
                "Nombre y categoria son obligatorios",
                400
            );
        }

        // ====================================================
        // REGLA 1. PRECIO VÁLIDO
        // El precio debe ser mayor que 0.
        // ====================================================

        if (!is_numeric($precio) || (float)$precio <= 0) {
            throw new Exception(
                "El precio debe ser mayor que 0",
                400
            );
        }

        // ====================================================
        // REGLA 2. STOCK VÁLIDO
        // El stock no puede ser negativo.
        // Debe cumplirse: stock >= 0
        // ====================================================

        if (
            filter_var($stock, FILTER_VALIDATE_INT) === false ||
            (int)$stock < 0
        ) {
            throw new Exception(
                "El stock no puede ser negativo",
                400
            );
        }

        // VALIDACIÓN:
        // activo debe ser verdadero o falso.
        if (!is_bool($activo)) {
            throw new Exception(
                "El campo activo debe ser booleano",
                400
            );
        }

        return $this->model->crear(
            $nombre,
            $categoria,
            (float)$precio,
            (int)$stock,
            $activo
        );
    }

    // ========================================================
    // ACTUALIZAR PRODUCTO
    // ========================================================

    public function actualizar(
        int $id,
        array $data
    ): void {

        // VALIDACIÓN:
        // El producto debe existir.
        $this->buscar($id);

        $permitidos = [
            "nombre",
            "categoria",
            "precio",
            "stock",
            "activo"
        ];

        $datos = [];

        foreach ($permitidos as $campo) {
            if (array_key_exists($campo, $data)) {
                $datos[$campo] = $data[$campo];
            }
        }

        if (empty($datos)) {
            throw new Exception(
                "No se enviaron datos para actualizar",
                400
            );
        }

        // VALIDACIÓN DEL NOMBRE
        if (isset($datos["nombre"])) {
            if (trim((string)$datos["nombre"]) === "") {
                throw new Exception(
                    "El nombre no puede estar vacío",
                    400
                );
            }
        }

        // VALIDACIÓN DE CATEGORÍA
        if (isset($datos["categoria"])) {
            if (trim((string)$datos["categoria"]) === "") {
                throw new Exception(
                    "La categoria no puede estar vacía",
                    400
                );
            }
        }

        // ====================================================
        // REGLA 1. PRECIO VÁLIDO
        // precio > 0
        // ====================================================

        if (isset($datos["precio"])) {

            if (
                !is_numeric($datos["precio"]) ||
                (float)$datos["precio"] <= 0
            ) {
                throw new Exception(
                    "El precio debe ser mayor que 0",
                    400
                );
            }

            $datos["precio"] = (float)$datos["precio"];
        }

        // ====================================================
        // REGLA 2. STOCK VÁLIDO
        // stock >= 0
        // ====================================================

        if (isset($datos["stock"])) {

            if (
                filter_var(
                    $datos["stock"],
                    FILTER_VALIDATE_INT
                ) === false ||
                (int)$datos["stock"] < 0
            ) {
                throw new Exception(
                    "El stock no puede ser negativo",
                    400
                );
            }

            $datos["stock"] = (int)$datos["stock"];
        }

        // VALIDACIÓN DEL CAMPO ACTIVO
        if (isset($datos["activo"])) {

            if (!is_bool($datos["activo"])) {
                throw new Exception(
                    "El campo activo debe ser booleano",
                    400
                );
            }
        }

        $this->model->actualizar(
            $id,
            $datos
        );
    }

    // ========================================================
    // ELIMINAR PRODUCTO
    // ========================================================

    public function eliminar(int $id): void
    {
        // VALIDACIÓN:
        // El producto debe existir.
        $this->buscar($id);

        try {
            $this->model->eliminar($id);
        } catch (PDOException $e) {

            // REGLA DE NEGOCIO:
            // No se puede eliminar un producto que tenga
            // detalles de pedidos relacionados.
            throw new Exception(
                "No se puede eliminar el producto porque está relacionado con pedidos",
                409
            );
        }
    }
}