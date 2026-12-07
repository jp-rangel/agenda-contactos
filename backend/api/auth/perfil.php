<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/auth.php";

function construirUrlApi(string $rutaRelativa): string {
    $esHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        || (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strtolower((string)$_SERVER["HTTP_X_FORWARDED_PROTO"]) === "https");
    $protocolo = $esHttps ? "https://" : "http://";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";
    $baseApi = dirname(dirname($_SERVER["SCRIPT_NAME"] ?? "/api/auth/perfil.php"));
    $baseApi = rtrim(str_replace("\\", "/", $baseApi), "/");
    return $protocolo . $host . $baseApi . "/" . ltrim($rutaRelativa, "/");
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Método no permitido."
    ]);
    exit;
}

try {
    $usuario = obtenerUsuarioAutenticado($conexion);
    $fotoPublica = !empty($usuario["foto"]) ? construirUrlApi($usuario["foto"]) : "";

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "data" => [
            "id" => (int)$usuario["id"],
            "nombre_de_usuario" => $usuario["nombre_de_usuario"],
            "foto" => $fotoPublica
        ]
    ]);
} catch (PDOException $e) {
    error_log("Error en perfil.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error interno al consultar el perfil."
    ]);
}