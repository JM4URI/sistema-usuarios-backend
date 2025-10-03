<?php
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
    header("Access-Control-Allow-Credentials: true");
    header("Content-Type: application/json; charset=UTF-8");

    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $data = json_decode(file_get_contents("php://input"));

        if(empty($data->usuario) || empty($data->contrasenha)) {
            http_response_code(400);
            echo json_encode(array("message" => "Datos incompletos."));
            exit();
        }

        include_once "../CONFIG/database.php";
        include_once "../CLASS/Users.php";

        $objDatabase = new database();
        $db = $objDatabase->getConnection();

        $objUser = new Users($db);
        $objUser->usuario = $data->usuario;
        $objUser->contrasenha = $data->contrasenha;

        if($objUser->verifyUser()) {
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
                    "message" => "Credenciales no válidas."
                )
            );
        }
        
    } else {
        // ★ Si intentan otro método que no sea POST
        http_response_code(405);
        echo json_encode(array("message" => "Método no permitido."));
    }
?>