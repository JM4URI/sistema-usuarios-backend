<?php 
    // CREAR USUARIO
    header("Access-Control-Allow-Origin:*");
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

    if(empty($data->usuario) || empty($data->contrasenha) ||
       empty($data->nombres) || empty($data->apellido_paterno) ||
       empty($data->apellido_materno) || empty($data->telefono) ||
       empty($data->fecha_nacimiento) || empty($data->correo)
    ) {
        http_response_code(400);
        echo json_encode(array("message" => "No se pudo crear el usuario. Datos incompletos."));
        exit();
    }   

    if(empty($data->estatus)) {
        $data->estatus = 'activo';
    }

    $objUser->usuario = $data->usuario;
    $objUser->contrasenha = $data->contrasenha;
    $objUser->nombres = $data->nombres;
    $objUser->apellido_paterno = $data->apellido_paterno;
    $objUser->apellido_materno = $data->apellido_materno;
    $objUser->telefono = $data->telefono;
    $objUser->fecha_nacimiento = $data->fecha_nacimiento;
    $objUser->correo = $data->correo;
    $objUser->estatus = $data->estatus;
    $objUser->superior = $superior;

    if($objUser->createUser()) {
        http_response_code(201);
        echo json_encode(
            array(
                "success" => true,
                "message" => "Usuario creado exitosamente."
            )
        );
    } else {
        http_response_code(503);
        echo json_encode(
            array(
                "success" => false,
                "message" => "No se pudo crear el usuario."
                )
        );
    }

?>