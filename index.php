<?php
// ============================================================
// index.php
// ============================================================

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

// ============================================================
// FUNCIONES GENERALES
// ============================================================

function jsonResponse(
    array $data,
    int $status = 200
): void {
    http_response_code($status);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_PRETTY_PRINT
    );

    exit;
}

function getJsonBody(): array
{
    $input = file_get_contents("php://input");

    if ($input === false || trim($input) === "") {
        jsonResponse([
            "success" => false,
            "mensaje" => "El cuerpo de la petición está vacío"
        ], 400);
    }

    $data = json_decode($input, true);

    if (
        json_last_error() !== JSON_ERROR_NONE ||
        !is_array($data)
    ) {
        jsonResponse([
            "success" => false,
            "mensaje" => "El JSON enviado no es válido"
        ], 400);
    }

    return $data;
}

// ============================================================
// CARGA DE ARCHIVOS
// ============================================================

require_once __DIR__ . "/config/database.php";

require_once __DIR__ . "/models/Cliente.php";
require_once __DIR__ . "/models/Producto.php";
require_once __DIR__ . "/models/Pedido.php";

require_once __DIR__ . "/services/ClienteService.php";
require_once __DIR__ . "/services/ProductoService.php";
require_once __DIR__ . "/services/PedidoService.php";

require_once __DIR__ . "/controllers/ClienteController.php";
require_once __DIR__ . "/controllers/ProductoController.php";
require_once __DIR__ . "/controllers/PedidoController.php";

// ============================================================
// CONEXIÓN
// ============================================================

$database = new Database();
$db = $database->connect();

// ============================================================
// MODELOS
// ============================================================

$clienteModel = new Cliente($db);
$productoModel = new Producto($db);
$pedidoModel = new Pedido($db);

// ============================================================
// SERVICIOS
// ============================================================

$clienteService = new ClienteService(
    $clienteModel
);

$productoService = new ProductoService(
    $productoModel
);

$pedidoService = new PedidoService(
    $pedidoModel,
    $clienteModel,
    $productoModel,
    $db
);

// ============================================================
// CONTROLADORES
// ============================================================

$clienteController = new ClienteController(
    $clienteService
);

$productoController = new ProductoController(
    $productoService
);

$pedidoController = new PedidoController(
    $pedidoService
);

// ============================================================
// ROUTER
// ============================================================

$method = $_SERVER["REQUEST_METHOD"];


// ============================================================
// OBTENER LA RUTA
// ============================================================

$requestUri = $_SERVER["REQUEST_URI"];

$path = parse_url(
    $requestUri,
    PHP_URL_PATH
);


// ============================================================
// NORMALIZAR LA RUTA
// ============================================================

$path = str_replace("\\", "/", $path);

// Eliminar /index.php si existe
$path = str_replace(
    "/index.php",
    "",
    $path
);


// ============================================================
// ELIMINAR /cafeteria_api
// ============================================================
//
// Tu proyecto está dentro de:
//
// http://localhost/cafeteria_api/
//
// Por eso eliminamos esa parte de la URL.
// ============================================================

$baseFolder = "/cafeteria_api";

if (strpos($path, $baseFolder) === 0) {

    $path = substr(
        $path,
        strlen($baseFolder)
    );
}


// ============================================================
// NORMALIZAR NUEVAMENTE
// ============================================================

$path = "/" . trim($path, "/");


// ============================================================
// API PRINCIPAL
// ============================================================

if ($path === "/") {

    jsonResponse([

        "success" => true,

        "mensaje" =>
            "API Cafetería Universitaria funcionando",

        "version" => "1.0",

        "endpoints" => [

            "clientes" => "/clientes",

            "productos" => "/productos",

            "pedidos" => "/pedidos"

        ]

    ], 200);
}


// ============================================================
// CLIENTES
// ============================================================

if ($path === "/clientes") {

    $clienteController->handle($method);

    exit;
}


// ============================================================
// PRODUCTOS
// ============================================================

if ($path === "/productos") {

    $productoController->handle($method);

    exit;
}


// ============================================================
// PEDIDOS
// ============================================================

if ($path === "/pedidos") {

    $pedidoController->handle($method);

    exit;
}


// ============================================================
// ENDPOINT NO ENCONTRADO
// ============================================================

jsonResponse([

    "success" => false,

    "mensaje" => "Endpoint no encontrado",

    "ruta_recibida" => $path,

    "metodo" => $method

], 404);