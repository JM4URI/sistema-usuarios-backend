<?php
    // EDITAR USUARIO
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
    
    if(!$sid) {
        http_response_code(400);
        echo json_encode(array("message" => "Solicitud incorrecta. Faltan parámetros."));
        exit();
    }

    include_once '../CONFIG/database.php';
    include_once '../CLASS/Users.php';

    $database = new Database();
    $db = $database->getConnection();

    $user = new Users($db);
    $data = json_decode(file_get_contents("php://input"));

    if(!isset($data->id)) {
        http_response_code(400);
        echo json_encode(array("message" => "No se ha proporcionado el ID del usuario."));
        exit();
    }

    $user->id = $data->id;
    $user->getUser();
    if($user->usuario == null){
        http_response_code(404);
        echo json_encode(array("message" => "El usuario no existe."));
        exit();
    }
    
    $user->usuario = $data->usuario ?? $user->usuario;
    $user->contrasenha = $data->contrasenha ?? $user->contrasenha;
    $user->nombres = $data->nombres ?? $user->nombres;
    $user->apellido_paterno = $data->apellido_paterno ?? $user->apellido_paterno;
    $user->apellido_materno = $data->apellido_materno ?? $user->apellido_materno;
    $user->telefono = $data->telefono ?? $user->telefono;
    $user->fecha_nacimiento = $data->fecha_nacimiento ?? $user->fecha_nacimiento;
    $user->correo = $data->correo ?? $user->correo;
    $user->estatus = $data->estatus ?? $user->estatus;

    if($user->updateUser()){
        http_response_code(200);
        echo json_encode(
            array(
                "success" => true,
                "message" => "El usuario ha sido actualizado."
            )
        );
    } else {
        http_response_code(503);
        echo json_encode(
            array(
                "success" => false,
                "message" => "No se pudo actualizar el usuario."
            )
        );
    }

?>