<?php
require_once __DIR__ . "/database.php";

function obtenerUsuarioAutenticado($conexion) {
    $encabezado = $_SERVER["HTTP_AUTHORIZATION"] ?? "";

    if (!preg_match('/Bearer\s+(.+)/i', $encabezado, $coincidencias)) {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "Token de autenticación no proporcionado."
        ]);
        exit;
    }

    $token = trim($coincidencias[1]);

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
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "message" => "Token inválido o expirado."
        ]);
        exit;
    }

    return $usuario;
}