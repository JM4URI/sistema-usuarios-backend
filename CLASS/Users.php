<?php
   
    class Users {
        
        private $conn;
        private $tabla = "usuarios";
        public $id;
        public $usuario;
        public $contrasenha;
        public $nombres;
        public $apellido_paterno;
        public $apellido_materno;
        public $telefono;
        public $fecha_nacimiento;
        public $correo;
        public $estatus;
        public $token;
        public $superior;

        public function __construct($db) {
            $this->conn = $db;
        }

        // Lista de usuarios
        public function getUsers() {
            $consultaSQL = "SELECT id, usuario, contrasenha, nombres, apellido_paterno, apellido_materno, telefono, fecha_nacimiento, correo, estatus, token, superior FROM " . $this->tabla . " WHERE superior = :superior AND estatus = 'activo'";
            $stmt = $this->conn->prepare($consultaSQL);
            $stmt->bindParam(":superior", $this->superior);
            $stmt->execute();
            return $stmt;
        }

        // Obtener un solo usuario
        public function getUser() {
            $consultaSQL = "SELECT id, usuario, contrasenha, nombres, apellido_paterno, apellido_materno, telefono, fecha_nacimiento, correo, estatus, token, superior FROM " . $this->tabla . " WHERE id = :id LIMIT 0,1";
            $stmt = $this->conn->prepare($consultaSQL);
            $this->id = htmlspecialchars(strip_tags($this->id));
            $stmt->bindParam(":id", $this->id);
            $stmt->execute();
            $dataRow = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($dataRow) {
                $this->id = $dataRow['id'];
                $this->usuario = $dataRow['usuario'];
                $this->contrasenha = $dataRow['contrasenha'];
                $this->nombres = $dataRow['nombres'];
                $this->apellido_paterno = $dataRow['apellido_paterno'];
                $this->apellido_materno = $dataRow['apellido_materno'];
                $this->telefono = $dataRow['telefono'];
                $this->fecha_nacimiento = $dataRow['fecha_nacimiento'];
                $this->correo = $dataRow['correo'];
                $this->estatus = $dataRow['estatus'];
                $this->token = $dataRow['token'];
            } else {
                $this->usuario = null;
            }
        }

        // Crear usuario
        public function createUser() {
            $consultaSQL = "INSERT INTO " . $this->tabla . " SET usuario = :usuario, contrasenha = :contrasenha, nombres = :nombres, apellido_paterno = :apellido_paterno, apellido_materno = :apellido_materno, telefono = :telefono, fecha_nacimiento = :fecha_nacimiento, correo = :correo, estatus = :estatus, token = :token, superior = :superior";
            $stmt = $this->conn->prepare($consultaSQL);
            
            $this->usuario = htmlspecialchars(strip_tags($this->usuario));
            $this->contrasenha = htmlspecialchars(strip_tags($this->contrasenha));
            $this->nombres = htmlspecialchars(strip_tags($this->nombres));
            $this->apellido_paterno = htmlspecialchars(strip_tags($this->apellido_paterno));
            $this->apellido_materno = htmlspecialchars(strip_tags($this->apellido_materno));
            $this->telefono = htmlspecialchars(strip_tags($this->telefono));
            $this->fecha_nacimiento = htmlspecialchars(strip_tags($this->fecha_nacimiento));
            $this->correo = htmlspecialchars(strip_tags($this->correo));
            $this->estatus = htmlspecialchars(strip_tags($this->estatus));

            $this->contrasenha = $this->hashPassword($this->contrasenha);
            $this->token = bin2hex(random_bytes(16));

            $stmt->bindParam(":usuario", $this->usuario);
            $stmt->bindParam(":contrasenha", $this->contrasenha);
            $stmt->bindParam(":nombres", $this->nombres);
            $stmt->bindParam(":apellido_paterno", $this->apellido_paterno);
            $stmt->bindParam(":apellido_materno", $this->apellido_materno);
            $stmt->bindParam(":telefono", $this->telefono);
            $stmt->bindParam(":fecha_nacimiento", $this->fecha_nacimiento);
            $stmt->bindParam(":correo", $this->correo);
            $stmt->bindParam(":estatus", $this->estatus);
            $stmt->bindParam(":token", $this->token);
            $stmt->bindParam(":superior", $this->superior);
            
            return $stmt->execute();
        }

        // Editar usuario
        public function updateUser() {
            $consultaSQL = "UPDATE " . $this->tabla . " SET usuario = :usuario, contrasenha = :contrasenha, nombres = :nombres, apellido_paterno = :apellido_paterno, apellido_materno = :apellido_materno, telefono = :telefono, fecha_nacimiento = :fecha_nacimiento, correo = :correo, estatus = :estatus, token = :token WHERE id = :id";
            $stmt = $this->conn->prepare($consultaSQL);
            
            $this->id = htmlspecialchars(strip_tags($this->id));
            $this->usuario = htmlspecialchars(strip_tags($this->usuario));
            $this->contrasenha = htmlspecialchars(strip_tags($this->contrasenha));
            $this->nombres = htmlspecialchars(strip_tags($this->nombres));
            $this->apellido_paterno = htmlspecialchars(strip_tags($this->apellido_paterno));
            $this->apellido_materno = htmlspecialchars(strip_tags($this->apellido_materno));
            $this->telefono = htmlspecialchars(strip_tags($this->telefono));
            $this->fecha_nacimiento = htmlspecialchars(strip_tags($this->fecha_nacimiento));
            $this->correo = htmlspecialchars(strip_tags($this->correo));
            $this->estatus = htmlspecialchars(strip_tags($this->estatus));
            $this->token = htmlspecialchars(strip_tags($this->token));

            $this->contrasenha = $this->hashPassword($this->contrasenha);

            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":usuario", $this->usuario);
            $stmt->bindParam(":contrasenha", $this->contrasenha);
            $stmt->bindParam(":nombres", $this->nombres);
            $stmt->bindParam(":apellido_paterno", $this->apellido_paterno);
            $stmt->bindParam(":apellido_materno", $this->apellido_materno);
            $stmt->bindParam(":telefono", $this->telefono);
            $stmt->bindParam(":fecha_nacimiento", $this->fecha_nacimiento);
            $stmt->bindParam(":correo", $this->correo);
            $stmt->bindParam(":estatus", $this->estatus);
            $stmt->bindParam(":token", $this->token);
            
            return $stmt->execute();
        }

        // Eliminar usuario(cambiar estatus)
        public function deleteUser() {
            $consultaSQL = "UPDATE " . $this->tabla . " SET estatus = :estatus WHERE id = :id";
            $stmt = $this->conn->prepare($consultaSQL);
            
            $this->id = htmlspecialchars(strip_tags($this->id));
            $this->estatus = htmlspecialchars(strip_tags($this->estatus));

            $stmt->bindParam(":id", $this->id);
            $stmt->bindParam(":estatus", $this->estatus);
            
            return $stmt->execute();
        }

        // Verificar usuario (login)
        public function verifyUser() {
            $consultaSQL = "SELECT id, usuario, nombres, contrasenha, token FROM " . $this->tabla . " WHERE usuario = :usuario LIMIT 0,1";
            $stmt = $this->conn->prepare($consultaSQL);
            
            $this->usuario = htmlspecialchars(strip_tags($this->usuario));
            $this->contrasenha = htmlspecialchars(strip_tags($this->contrasenha));

            $stmt->bindParam(":usuario", $this->usuario);
            $stmt->execute();
            $dataRow = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($dataRow && password_verify($this->contrasenha, $dataRow['contrasenha'])) {
                $this->id = $dataRow['id'];
                $this->usuario = $dataRow['usuario'];
                $this->nombres = $dataRow['nombres'];
                $this->token = $dataRow['token'];
                return true;
            }
            
            return false;
        }

        // Validar el token de un usuario
        public function validateToken() {
            $consultaSQL = "SELECT id, usuario, token FROM " . $this->tabla . " WHERE token = :token LIMIT 0,1";
            $stmt = $this->conn->prepare($consultaSQL);

            $this->token = htmlspecialchars(strip_tags($this->token));

            $stmt->bindParam(":token", $this->token);
            $stmt->execute();
            $dataRow = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($dataRow) {
                $this->id = $dataRow['id'];
                $this->usuario = $dataRow['usuario'];
                $this->token = $dataRow['token'];
                return true;
            } else {
                return false;
            }
        }

        // Encriptar la contraseña del usuario
        public function hashPassword($password) {
            return password_hash($password, PASSWORD_DEFAULT);
        }

    }
?>
