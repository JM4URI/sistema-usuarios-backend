<?php
    // OBTENER TODOS LOS USUARIOS
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Methods: GET");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }

    $sid = $_GET['sid'] ?? '';
    $superior = $_GET['superior'] ?? '';
    
    if(!$sid || !$superior) {
        http_response_code(400);
        echo json_encode(array("message" => "Solicitud incorrecta. Faltan parámetros."));
        exit();
    }
    
    include_once "../CONFIG/database.php";
    include_once "../CLASS/Users.php";

    $objDatabase = new database();
    $db = $objDatabase->getConnection();

    $objUsers = new Users($db);
    $objUsers->superior = $superior;
    $stmt = $objUsers->getUsers();
    $coutingUsers = $stmt->rowCount();

    if($coutingUsers > 0) {
        $users = array();
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            extract($row);
            $fecha_nacimiento = date("d-m-Y", strtotime($fecha_nacimiento));
            $e = array(
                "id" => $id,
                "usuario" => $usuario,
                "contrasenha" => $contrasenha,
                "nombres" => $nombres,
                "apellido_paterno" => $apellido_paterno,
                "apellido_materno" => $apellido_materno,
                "telefono" => $telefono,
                "fecha_nacimiento" => $fecha_nacimiento,
                "correo" => $correo,
                "estatus" => $estatus
            );

            array_push($users, $e);
        }
        http_response_code(200);
        echo json_encode($users);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "No se encontraron usuarios."));
    }
?>