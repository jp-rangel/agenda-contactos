<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/auth.php";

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
        "data" => [
            "id" => $usuario["id"],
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