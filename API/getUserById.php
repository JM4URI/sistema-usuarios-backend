<?php
    // OBTENER UN SOLO USUARIO A PARTIR DE SU ID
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

    if(!$sid) {
        http_response_code(400);
        echo json_encode(array("message" => "SID no proporcionado."));
        exit();
    }

    include_once "../CONFIG/database.php";
    include_once "../CLASS/Users.php";

    $objDatabase = new database();
    $db = $objDatabase->getConnection();

    $objUser = new Users($db);
    $objUser->id = isset($_GET['id']) ? $_GET['id'] : die();
    $objUser->getUser();

    if($objUser->usuario != null) {
        $user_arr = array(
            "id" => $objUser->id,
            "usuario" => $objUser->usuario,
            "contrasenha" => $objUser->contrasenha,
            "nombres" => $objUser->nombres,
            "apellido_paterno" => $objUser->apellido_paterno,
            "apellido_materno" => $objUser->apellido_materno,
            "telefono" => $objUser->telefono,
            "fecha_nacimiento" => $objUser->fecha_nacimiento,
            "correo" => $objUser->correo,
            "estatus" => $objUser->estatus
        );
        http_response_code(200);
        echo json_encode($user_arr);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "Usuario no encontrado."));
    }
?>