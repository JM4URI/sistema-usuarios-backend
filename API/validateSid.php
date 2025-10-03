<?php
    // VALIDAR EL SID PROPORCIONADO EN UN JSON A TRAVES DE LA PETICION
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    $sid = $data->sid ?? '';

    if(!$sid) {
        http_response_code(400);
        echo json_encode(array("message" => "SID no proporcionado."));
        exit();
    }

    include_once '../CONFIG/database.php';
    include_once '../CLASS/Users.php';

    $objDatabase = new Database();
    $db = $objDatabase->getConnection();

    $objUser = new Users($db);
    $objUser->token = $sid;
    
    if($objUser->validateToken()) {
        http_response_code(200);
        echo json_encode(
            array(
                "success" => true, 
                "user" => $objUser
            )
        );
    } else {
        http_response_code(401);
        echo json_encode(
            array(
                "success" => false,
                "message" => "SID no válido."
            )
        );
    }
    
?>