<?php
// ============================================================
// services/ClienteService.php
// ============================================================

class ClienteService
{
    private Cliente $model;

    public function __construct(Cliente $model)
    {
        $this->model = $model;
    }

    // ========================================================
    // LISTAR CLIENTES
    // ========================================================

    public function listar(): array
    {
        return $this->model->listar();
    }

    // ========================================================
    // CONSULTAR CLIENTE
    // ========================================================

    public function buscar(int $id): array
    {
        // VALIDACIÓN DE INFORMACIÓN RECIBIDA
        if ($id <= 0) {
            throw new Exception(
                "ID de cliente inválido",
                400
            );
        }

        $cliente = $this->model->buscar($id);

        // REGLA DE NEGOCIO:
        // El cliente debe existir para poder ser consultado.
        if (!$cliente) {
            throw new Exception(
                "Cliente no encontrado",
                404
            );
        }

        return $cliente;
    }

    // ========================================================
    // REGISTRAR CLIENTE
    // ========================================================

    public function crear(array $data): int
    {
        $cedula = trim((string)($data["cedula"] ?? ""));
        $nombre = trim((string)($data["nombre"] ?? ""));
        $correo = trim((string)($data["correo"] ?? ""));

        // VALIDACIÓN DE INFORMACIÓN RECIBIDA
        // Los tres campos son obligatorios.
        if ($cedula === "" || $nombre === "" || $correo === "") {
            throw new Exception(
                "Cedula, nombre y correo son obligatorios",
                400
            );
        }

        // VALIDACIÓN DE CÉDULA
        // La cédula debe contener exactamente 10 dígitos.
        if (!preg_match('/^\d{10}$/', $cedula)) {
            throw new Exception(
                "La cedula debe contener exactamente 10 dígitos",
                400
            );
        }

        // VALIDACIÓN DE CORREO
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Exception(
                "El correo electrónico no es válido",
                400
            );
        }

        // REGLA DE NEGOCIO:
        // No se permite registrar dos clientes con la misma cédula.
        if ($this->model->buscarPorCedula($cedula)) {
            throw new Exception(
                "La cedula ya está registrada",
                409
            );
        }

        return $this->model->crear(
            $cedula,
            $nombre,
            $correo
        );
    }

    // ========================================================
    // ACTUALIZAR CLIENTE
    // ========================================================

    public function actualizar(
        int $id,
        array $data
    ): void {
        // REGLA DE NEGOCIO:
        // El cliente debe existir antes de actualizarlo.
        $this->buscar($id);

        $cedula = trim((string)($data["cedula"] ?? ""));
        $nombre = trim((string)($data["nombre"] ?? ""));
        $correo = trim((string)($data["correo"] ?? ""));

        // VALIDACIÓN DE CAMPOS OBLIGATORIOS
        if ($cedula === "" || $nombre === "" || $correo === "") {
            throw new Exception(
                "Cedula, nombre y correo son obligatorios",
                400
            );
        }

        // VALIDACIÓN DE CÉDULA
        if (!preg_match('/^\d{10}$/', $cedula)) {
            throw new Exception(
                "La cedula debe contener exactamente 10 dígitos",
                400
            );
        }

        // VALIDACIÓN DE CORREO
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Exception(
                "El correo electrónico no es válido",
                400
            );
        }

        // REGLA DE NEGOCIO:
        // La cédula no puede pertenecer a otro cliente.
        $existente = $this->model->buscarPorCedula($cedula);

        if ($existente && (int)$existente["id"] !== $id) {
            throw new Exception(
                "La cedula ya pertenece a otro cliente",
                409
            );
        }

        $this->model->actualizar(
            $id,
            $cedula,
            $nombre,
            $correo
        );
    }

    // ========================================================
    // ELIMINAR CLIENTE
    // ========================================================

    public function eliminar(int $id): void
    {
        // REGLA DE NEGOCIO:
        // El cliente debe existir antes de eliminarlo.
        $this->buscar($id);

        try {
            $this->model->eliminar($id);
        } catch (PDOException $e) {

            // REGLA DE NEGOCIO:
            // No se puede eliminar un cliente que tenga
            // pedidos relacionados.
            throw new Exception(
                "No se puede eliminar el cliente porque tiene pedidos registrados",
                409
            );
        }
    }
}