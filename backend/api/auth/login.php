<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";

function construirUrlApi(string $rutaRelativa): string {
    $esHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        || (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strtolower((string)$_SERVER["HTTP_X_FORWARDED_PROTO"]) === "https");
    $protocolo = $esHttps ? "https://" : "http://";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";
    $baseApi = dirname(dirname($_SERVER["SCRIPT_NAME"] ?? "/api/auth/login.php"));
    $baseApi = rtrim(str_replace("\\", "/", $baseApi), "/");
    return $protocolo . $host . $baseApi . "/" . ltrim($rutaRelativa, "/");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Método no permitido."
    ]);
    exit;
}

$crudo = file_get_contents("php://input");
$datos = json_decode($crudo ?: "{}", true);
if (!is_array($datos) || empty($datos)) {
    $datos = $_POST;
}

$nombreDeUsuario = trim((string)($datos["nombre_de_usuario"] ?? ""));
$password = (string)($datos["password"] ?? "");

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

    $fotoPublica = !empty($usuario["foto"]) ? construirUrlApi($usuario["foto"]) : "";

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Inicio de sesión exitoso",
        "token" => $token,
        "usuario" => [
            "id" => (int)$usuario["id"],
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