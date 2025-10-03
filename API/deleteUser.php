<?php
    // ELIMINAR USUARIO (CAMBIAR ESTATUS)
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Methods: POST");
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

    $objUser = new Users($db);
    $data = json_decode(file_get_contents("php://input"));

    if(!isset($data->id)) {
        http_response_code(400);
        echo json_encode(array("message" => "No se han proporcionado todos los datos requeridos."));
        die();
    }

    $objUser->id = $data->id;
    $objUser->estatus = 'inactivo';
    
    if($objUser->deleteUser()) {
        http_response_code(200);
        echo json_encode(array("message" => "Usuario eliminado."));
    } else {
        http_response_code(503);
        echo json_encode(array("message" => "No se pudo eliminar el usuario."));
    }
?>