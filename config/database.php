<?php
// ============================================================
// config/database.php
// ============================================================

class Database
{
    private string $host = "localhost";
    private string $db_name = "cafeteria_api";
    private string $username = "root";
    private string $password = "";

    public function connect(): PDO
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return $pdo;
        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode([
                "success" => false,
                "mensaje" => "Error de conexión con la base de datos"
            ]);

            exit;
        }
    }
}