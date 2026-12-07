<?php
require_once __DIR__ . "/database.php";

function obtenerEncabezadoAuthorization(): string {
    if (!empty($_SERVER["HTTP_AUTHORIZATION"])) {
        return trim($_SERVER["HTTP_AUTHORIZATION"]);
    }
    if (!empty($_SERVER["REDIRECT_HTTP_AUTHORIZATION"])) {
        return trim($_SERVER["REDIRECT_HTTP_AUTHORIZATION"]);
    }
    if (function_exists("getallheaders")) {
        $headers = getallheaders();
        foreach ($headers as $clave => $valor) {
            if (strtolower((string)$clave) === "authorization") {
                return trim((string)$valor);
            }
        }
    }
    return "";
}

function responderNoAutorizado(string $mensaje): void {
    http_response_code(401);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode([
        "success" => false,
        "message" => $mensaje
    ]);
    exit;
}

function obtenerUsuarioAutenticado(PDO $conexion): array {
    $encabezado = obtenerEncabezadoAuthorization();

    if ($encabezado === "" || !preg_match('/^Bearer\s+(.+)$/i', $encabezado, $coincidencias)) {
        responderNoAutorizado("Token de autenticación no proporcionado.");
    }

    $token = trim($coincidencias[1]);
    if ($token === "") {
        responderNoAutorizado("Token de autenticación no proporcionado.");
    }

    $consulta = $conexion->prepare(
        "SELECT id, nombre_de_usuario, foto
         FROM usuarios
         WHERE token = :token
           AND token_expiracion > NOW()
         LIMIT 1"
    );

    $consulta->execute([
        ":token" => $token
    ]);

    $usuario = $consulta->fetch();

    if (!$usuario) {
        responderNoAutorizado("Token inválido o expirado.");
    }

    return $usuario;
}