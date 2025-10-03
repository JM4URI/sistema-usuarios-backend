<?php
    class database {
        public $host = "localhost";
        public $db_name = "usuarios";
        public $username = "root";
        public $password = "";
        public $conn;

        function getConnection() {
            $this->conn = null;
            try {
                $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
                $this->conn->exec("set names utf8");
            } catch (PDOException $exception) {
                echo "Error al conectar la base de datos: " . $exception->getMessage();
            }
            return $this->conn;
        }

    }
?>