<?php

namespace Config;

use PDO;
use PDOException;

class Database {
    private $host = "localhost";
    private $db_name = "agronova";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            // En un entorno real, loggear el error en lugar de mostrarlo
            echo "Error de conexión: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
