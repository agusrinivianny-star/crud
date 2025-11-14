<?php
namespace Config;

use PDO;
use PDOException;

class Database
{
    private $host = "localhost";
    private $dbname = "db_api_native";
    private $username = "root";
    private $password = "";

    public function connect()
    {
        try {
            $conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname}",
                $this->username,
                $this->password
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;

        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    }
}