<?php

class Database
{
    private $connection;
    private $statement;

    public function __construct()
    {
        // Configuración para tu base de datos db_atw en Windows (XAMPP/Herd)
        $host = '127.0.0.1'; 
        $port = '3306'; 
        $dbname = 'db_atw'; 
        $user = 'root';     
        $password = '';     

        try {
            // Usamos mysql en lugar de pgsql
            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
            
            $this->connection = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    public function query($sql, $params = [])
    {
        $this->statement = $this->connection->prepare($sql);
        $this->statement->execute($params);
        
        // Retornamos $this para poder encadenar métodos como ->get() o ->firstOrFail()
        return $this;
    }

    public function get()
    {
        return $this->statement->fetchAll();
    }

    public function firstOrFail()
    {
        $result = $this->statement->fetch();

        if (!$result) {
            http_response_code(404);
            exit('404 Not Found: El registro no existe.');
        }

        return $result;
    }
}