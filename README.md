# 🍽️ API REST - Cafetería Universitaria

## 📋 Nombre del Proyecto
**API REST Multicapa para la Gestión de Pedidos de una Cafetería Universitaria**

---

## 📝 Descripción

API REST desarrollada en PHP con arquitectura multicapa para la gestión de clientes, productos y pedidos de una cafetería universitaria. La aplicación permite administrar el inventario, registrar pedidos, calcular automáticamente los valores y controlar el stock mediante operaciones CRUD completas.

### Características Principales
- ✅ Gestión completa de clientes (CRUD)
- ✅ Gestión completa de productos (CRUD)
- ✅ Gestión completa de pedidos (CRUD)
- ✅ Cálculo automático de subtotales y totales
- ✅ Control de stock en tiempo real
- ✅ Validación de reglas de negocio
- ✅ Transacciones MySQL para integridad de datos
- ✅ Respuestas en formato JSON
- ✅ Códigos HTTP estandarizados

---

## 👥 Integrantes

| N° | Integrante |
|----|------------|
| 1  | Bejarano Carlos |
| 2  | Molina Karen |
| 3  | Guatemal Bryan |
| 4  | Tomás Solis |


**Asignatura:** Aplicaciones Orientadas a Servicios  
**Docente:** Ing. Javier Santiago Vargas Paredes, Mg.  
**Nivel:** Quinto - B  
**Ciclo:** Agosto - Diciembre 2026

---

## 🛠️ Tecnologías Utilizadas

| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| **PHP** | 7.4+ | Lenguaje de programación backend |
| **MySQL** | 5.7+ | Base de datos relacional |
| **Apache** | 2.4+ | Servidor web (XAMPP) |
| **JSON** | - | Formato de intercambio de datos |
| **Postman** | - | Pruebas de API |
| **PDO** | - | Conexión segura a MySQL |
| **Visual Studio Code** | - | Editor de código |

---

## 📋 Requisitos

### Software Necesario
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)
- [Postman](https://www.postman.com/) (para pruebas)
- [Visual Studio Code](https://code.visualstudio.com/) (o cualquier editor)
- Navegador web

### Extensiones PHP Requeridas
- `pdo_mysql`
- `json`
- `mbstring`

### Configuración de XAMPP
- Puerto Apache: `81` (opcional, puede ser 80)
- Puerto MySQL: `3306`

---

## 🗄️ Creación de la Base de Datos

### 1. Crear la Base de Datos

```sql
CREATE DATABASE cafeteria_api;
USE cafeteria_api;
2. Crear las Tablas
sql
-- Tabla de clientes
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(10) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL
);

-- Tabla de productos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE
);

-- Tabla de pedidos
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(20) NOT NULL DEFAULT 'PENDIENTE',
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

-- Tabla de detalles de pedido
CREATE TABLE detalle_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);
3. Datos de Prueba
sql
-- Insertar clientes
INSERT INTO clientes (cedula, nombre, correo) VALUES
('1801234567', 'Ana Pérez', 'ana@correo.com'),
('1802345678', 'Luis Gómez', 'luis@correo.com'),
('1803456789', 'María López', 'maria@correo.com'),
('1804567890', 'Carlos Ruiz', 'carlos@correo.com'),
('1805678901', 'Elena Castro', 'elena@correo.com');

-- Insertar productos
INSERT INTO productos (nombre, categoria, precio, stock, activo) VALUES
('Capuchino', 'Bebidas', 2.50, 20, TRUE),
('Latte', 'Bebidas', 2.75, 15, TRUE),
('Jugo de Naranja', 'Bebidas', 1.50, 25, TRUE),
('Sandwich de Jamón', 'Comidas', 3.50, 10, TRUE),
('Sandwich de Pollo', 'Comidas', 4.00, 8, TRUE),
('Croissant', 'Panadería', 1.50, 30, TRUE),
('Muffin', 'Panadería', 1.75, 20, TRUE),
('Agua Mineral', 'Bebidas', 1.00, 50, TRUE),
('Café Americano', 'Bebidas', 2.00, 30, TRUE),
('Ensalada', 'Comidas', 3.00, 12, TRUE);
4. Diagrama de la Base de Datos
text
┌─────────────┐       ┌─────────────┐       ┌─────────────────┐       ┌─────────────┐
│  clientes   │       │   pedidos   │       │  detalle_pedido │       │  productos  │
├─────────────┤       ├─────────────┤       ├─────────────────┤       ├─────────────┤
│ id (PK)     │◄──────│ cliente_id  │       │ id (PK)         │       │ id (PK)     │
│ cedula      │       │ id (PK)     │───────│ pedido_id       │───────│ producto_id │
│ nombre      │       │ fecha       │       │ producto_id     │       │ nombre      │
│ correo      │       │ estado      │       │ cantidad        │       │ categoria   │
└─────────────┘       │ total       │       │ precio_unitario │       │ precio      │
                      └─────────────┘       │ subtotal        │       │ stock       │
                                            └─────────────────┘       │ activo      │
                                                                      └─────────────┘
📂 Estructura de Carpetas
text
cafeteria_api/
│
├── config/
│   └── database.php          # Configuración de conexión a MySQL
│
├── models/
│   ├── Cliente.php           # Modelo de Cliente (CRUD)
│   ├── Producto.php          # Modelo de Producto (CRUD)
│   └── Pedido.php            # Modelo de Pedido (CRUD)
│
├── services/
│   ├── ClienteService.php    # Lógica de negocio Cliente
│   ├── ProductoService.php   # Lógica de negocio Producto
│   └── PedidoService.php     # Lógica de negocio Pedido
│
├── controllers/
│   ├── ClienteController.php # Controlador de Cliente
│   ├── ProductoController.php# Controlador de Producto
│   └── PedidoController.php  # Controlador de Pedido
│
├── index.php                 # Punto de entrada de la API
├── README.md                 # Documentación del proyecto
└── .htaccess                 # Configuración de rutas (opcional)
Responsabilidades de cada capa
Capa	Archivos	Responsabilidad
Config	database.php	Conexión y configuración de la base de datos
Models	Cliente.php, Producto.php, Pedido.php	Operaciones directas con MySQL (CRUD)
Services	ClienteService.php, ProductoService.php, PedidoService.php	Reglas de negocio, validaciones, cálculos
Controllers	ClienteController.php, ProductoController.php, PedidoController.php	Manejo de peticiones HTTP
index.php	-	Punto de entrada, enrutador principal
🚀 Instalación y Ejecución
1. Clonar o Descargar el Proyecto
bash
# Si usas Git
git clone <url-del-repositorio>

# O descarga el ZIP y extrae en la carpeta de XAMPP
2. Ubicar el Proyecto
Coloca la carpeta cafeteria_api en el directorio de XAMPP:

bash
# Windows
C:\xampp\htdocs\cafeteria_api\

# Linux
/opt/lampp/htdocs/cafeteria_api/

# Mac
/Applications/XAMPP/htdocs/cafeteria_api/
3. Configurar la Base de Datos
Inicia XAMPP

Activa Apache y MySQL

Abre phpMyAdmin: http://localhost/phpmyadmin

Crea la base de datos cafeteria_api

Ejecuta el script SQL (ver sección "Creación de la Base de Datos")

4. Configurar la Conexión
Edita el archivo config/database.php:

php
<?php
class Database {
    private $host = 'localhost';
    private $dbname = 'cafeteria_api';
    private $username = 'root';
    private $password = '';
    private $port = '3306';
    
    public function connect() {
        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
            $pdo = new PDO($dsn, $this->username, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch(PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>
5. Ejecutar la API
bash
# Iniciar XAMPP
# Apache y MySQL deben estar activos

# La API estará disponible en:
http://localhost:81/cafeteria_api/
6. Probar con Postman
Importa la colección de Postman o prueba los endpoints manualmente.

🔗 Endpoints de la API
URL Base
text
http://localhost:81/cafeteria_api/
Clientes
Método	Endpoint	Operación	Código HTTP
GET	/clientes	Listar todos los clientes	200 OK
GET	/clientes?id=1	Consultar cliente específico	200 OK / 404
POST	/clientes	Registrar cliente	201 Created / 400
PUT	/clientes?id=1	Actualizar cliente	200 OK / 400
DELETE	/clientes?id=1	Eliminar cliente	200 OK / 404
Productos
Método	Endpoint	Operación	Código HTTP
GET	/productos	Listar todos los productos	200 OK
GET	/productos?id=1	Consultar producto específico	200 OK / 404
GET	/productos?categoria=Bebidas	Filtrar por categoría	200 OK
GET	/productos?nombre=cafe	Buscar por nombre	200 OK
POST	/productos	Registrar producto	201 Created / 400
PUT	/productos?id=1	Actualizar producto	200 OK / 400
DELETE	/productos?id=1	Eliminar producto	200 OK / 404
Pedidos
Método	Endpoint	Operación	Código HTTP
GET	/pedidos	Listar todos los pedidos	200 OK
GET	/pedidos?id=1	Consultar pedido específico	200 OK / 404
GET	/pedidos?estado=PENDIENTE	Filtrar por estado	200 OK
POST	/pedidos	Crear pedido	201 Created / 400
PUT	/pedidos?id=1	Actualizar estado	200 OK / 400
DELETE	/pedidos?id=1	Cancelar pedido	200 OK / 404
📋 Reglas de Negocio
#	Regla	Descripción	Validación	Código HTTP
1	Precio válido	El precio debe ser mayor a 0	precio > 0	400 Bad Request
2	Stock válido	El stock no puede ser negativo	stock >= 0	400 Bad Request
3	Producto disponible	Solo productos activos en pedidos	activo = true	400 Bad Request
4	Existencia suficiente	Cantidad ≤ stock disponible	cantidad <= stock	409 Conflict
5	Cliente existente	Validar cliente antes del pedido	Cliente existe en BD	404 Not Found
6	Cantidad válida	La cantidad debe ser mayor a 0	cantidad > 0	400 Bad Request
7	Cálculo automático	Precio desde BD, no desde cliente	Subtotal = precio × cantidad	201 Created
8	Estados válidos	Solo estados permitidos	PENDIENTE, PREPARANDO, ENTREGADO, CANCELADO	400 Bad Request
📝 Ejemplos de Peticiones JSON
1. Registrar Cliente (POST /clientes)
Petición:

json
{
    "cedula": "1801234567",
    "nombre": "Ana Pérez",
    "correo": "ana@correo.com"
}
Respuesta:

json
{
    "success": true,
    "mensaje": "Cliente registrado correctamente"
}
2. Registrar Producto (POST /productos)
Petición:

json
{
    "nombre": "Capuchino",
    "categoria": "Bebidas",
    "precio": 2.50,
    "stock": 20,
    "activo": true
}
Respuesta:

json
{
    "success": true,
    "mensaje": "Producto registrado correctamente"
}
3. Crear Pedido (POST /pedidos)
Petición:

json
{
    "cliente_id": 1,
    "productos": [
        {
            "producto_id": 2,
            "cantidad": 2
        },
        {
            "producto_id": 5,
            "cantidad": 1
        }
    ]
}
Respuesta:

json
{
    "success": true,
    "mensaje": "Pedido registrado correctamente",
    "pedido_id": 15,
    "total": 7.50
}
4. Actualizar Estado de Pedido (PUT /pedidos?id=1)
Petición:

json
{
    "estado": "PREPARANDO"
}
Respuesta:

json
{
    "success": true,
    "mensaje": "Estado del pedido actualizado correctamente",
    "nuevo_estado": "PREPARANDO"
}
5. Listar Productos (GET /productos)
Respuesta:

json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "nombre": "Capuchino",
            "categoria": "Bebidas",
            "precio": 2.50,
            "stock": 20,
            "activo": 1
        },
        {
            "id": 2,
            "nombre": "Latte",
            "categoria": "Bebidas",
            "precio": 2.75,
            "stock": 15,
            "activo": 1
        }
    ]
}
🧪 Pruebas Realizadas en Postman
#	Prueba	Método	Endpoint	Código HTTP	Resultado
1	Listar productos	GET	/productos	200 OK	✅ Exitosa
2	Consultar producto existente	GET	/productos?id=1	200 OK	✅ Exitosa
3	Consultar producto inexistente	GET	/productos?id=999	404 Not Found	✅ Exitosa
4	Registrar producto válido	POST	/productos	201 Created	✅ Exitosa
5	Registrar producto con precio negativo	POST	/productos	400 Bad Request	✅ Exitosa
6	Actualizar producto	PUT	/productos?id=1	200 OK	✅ Exitosa
7	Registrar cliente	POST	/clientes	201 Created	✅ Exitosa
8	Registrar pedido válido	POST	/pedidos	201 Created	✅ Exitosa
9	Pedido con cliente inexistente	POST	/pedidos	404 Not Found	✅ Exitosa
10	Pedido con producto inexistente	POST	/pedidos	404 Not Found	✅ Exitosa
11	Pedido con stock insuficiente	POST	/pedidos	409 Conflict	✅ Exitosa
12	Pedido con cantidad negativa	POST	/pedidos	400 Bad Request	✅ Exitosa
13	Consultar pedidos	GET	/pedidos	200 OK	✅ Exitosa
14	Cambiar estado del pedido	PUT	/pedidos?id=1	200 OK	✅ Exitosa
15	Filtrar productos por categoría	GET	/productos?categoria=Bebidas	200 OK	✅ Exitosa
16	Filtrar productos por nombre	GET	/productos?nombre=cafe	200 OK	✅ Exitosa
17	Filtrar pedidos por estado	GET	/pedidos?estado=PENDIENTE	200 OK	✅ Exitosa
18	Estado inválido	PUT	/pedidos?id=1	400 Bad Request	✅ Exitosa
📊 Códigos HTTP Implementados
Código	Significado	Ejemplo de uso
200 OK	Operación exitosa	Consulta de productos
201 Created	Registro creado	Nuevo cliente o producto
400 Bad Request	Datos inválidos	Precio negativo, stock inválido
404 Not Found	Recurso no encontrado	Producto o cliente inexistente
409 Conflict	Conflicto de datos	Stock insuficiente
500 Internal Server Error	Error interno	Error en la base de datos
✅ Conclusiones Técnicas
Desarrollo completo: Se desarrolló una API REST funcional para la gestión de clientes, productos y pedidos de una cafetería universitaria, utilizando PHP, MySQL y JSON como tecnologías principales.

Arquitectura multicapa: La implementación de una arquitectura multicapa (configuración, modelos, servicios y controladores) permitió separar las responsabilidades del sistema, facilitando el mantenimiento y la ampliación de la aplicación.

Operaciones CRUD: Se implementaron operaciones CRUD completas para clientes y productos, permitiendo registrar, consultar, actualizar y eliminar información mediante diferentes métodos HTTP.

Gestión de pedidos: Se implementó el proceso completo de creación de pedidos, relacionando clientes, pedidos, detalles de pedido y productos, con actualización automática del stock.

Reglas de negocio: Se implementaron validaciones de precios, stock, cantidades, existencia de clientes y productos, disponibilidad de productos y estados permitidos para los pedidos.

Cálculo automático: El cálculo de subtotales y totales se realiza en el servidor a partir del precio almacenado en la base de datos, evitando que el cliente pueda modificar manualmente los valores.

Integridad referencial: Se utilizaron claves primarias y foráneas en MySQL para mantener la integridad referencial de la información.

Transacciones: Se implementaron transacciones MySQL para garantizar la integridad de los datos durante el registro de pedidos.

Pruebas exhaustivas: Se realizaron pruebas completas con Postman, verificando códigos HTTP 200, 201, 400, 404 y 409.

Conexión segura: El uso de PDO permitió una comunicación estructurada y segura entre PHP y MySQL.

📎 Anexos
Repositorio del Proyecto: https://github.com/VK0691/CafeteriaAPI

🎓 Carrera: Software

📅 Ciclo: Agosto - Diciembre 2026

📄 Licencia
Este proyecto fue desarrollado con fines académicos para la asignatura de Aplicaciones Orientadas a Servicios.

© 2026 - Universidad Técnica de Ambato - Facultad de Ingeniería en Sistemas Electrónica e Industrial

text

