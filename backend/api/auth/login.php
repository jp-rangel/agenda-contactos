<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Método no permitido."
    ]);

    exit;
}

$datos = json_decode(file_get_contents("php://input"), true);

$nombreDeUsuario = trim($datos["nombre_de_usuario"] ?? "");
$password = $datos["password"] ?? "";

if ($nombreDeUsuario === "" || $password === "") {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Debes proporcionar el usuario y la contraseña."
    ]);

    exit;
}

try {
    $consulta = $conexion->prepare(
        "SELECT id, nombre_de_usuario, password, foto
         FROM usuarios
         WHERE nombre_de_usuario = :nombre_de_usuario
         LIMIT 1"
    );

    $consulta->execute([
        ":nombre_de_usuario" => $nombreDeUsuario
    ]);

    $usuario = $consulta->fetch();

    if (!$usuario || !password_verify($password, $usuario["password"])) {
        http_response_code(401);

        echo json_encode([
            "success" => false,
            "message" => "Usuario o clave incorrectos."
        ]);

        exit;
    }

    $token = bin2hex(random_bytes(32));

    $actualizar = $conexion->prepare(
        "UPDATE usuarios
         SET token = :token,
             token_expiracion = DATE_ADD(NOW(), INTERVAL 8 HOUR)
         WHERE id = :id"
    );

    $actualizar->execute([
        ":token" => $token,
        ":id" => $usuario["id"]
    ]);

    $fotoPublica = "";

    if (!empty($usuario["foto"])) {
        $protocolo = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https://" : "http://";

        $baseUrl = $protocolo
            . $_SERVER["HTTP_HOST"]
            . dirname(dirname($_SERVER["SCRIPT_NAME"]));

        $fotoPublica = $baseUrl . $usuario["foto"];
    }

    http_response_code(200);

    echo json_encode([
        "success" => true,
        "message" => "Inicio de sesión exitoso",
        "token" => $token,
        "usuario" => [
            "id" => $usuario["id"],
            "nombre_de_usuario" => $usuario["nombre_de_usuario"],
            "foto" => $fotoPublica
        ]
    ]);

} catch (PDOException $e) {
    error_log("Error en login.php: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Error interno al iniciar sesión."
    ]);
}