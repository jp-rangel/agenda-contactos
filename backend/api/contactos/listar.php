<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Metodo no permitido."
    ]);

    exit;
}

try {
    $usuario = obtenerUsuarioAutenticado($conexion);

    $usuario_id = $usuario["id"];

    $consulta = $conexion->prepare(
        "SELECT id, nombre, apellido, telefono, email, direccion, notas, foto
         FROM contactos
         WHERE usuario_id = :usuario_id
         ORDER BY id DESC"
    );

    $consulta->execute([
        ":usuario_id" => $usuario_id
    ]);

    $contactos = $consulta->fetchAll();

    $protocolo = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";

    $baseApi = $protocolo . "://"
        . $_SERVER["HTTP_HOST"]
        . rtrim(dirname(dirname($_SERVER["SCRIPT_NAME"])), "/\\");

    foreach ($contactos as &$contacto) {
        if (!empty($contacto["foto"])) {
            if (preg_match('#^https?://#i', $contacto["foto"])) {
                continue;
            }

            $rutaFoto = ltrim($contacto["foto"], "/");
            $contacto["foto"] = $baseApi . "/" . $rutaFoto;
        }
    }

    unset($contacto);

    http_response_code(200);

    echo json_encode([
        "success" => true,
        "data" => $contactos
    ]);

} catch (PDOException $e) {
    error_log("Error al listar contactos: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Error interno al consultar los contactos."
    ]);
}
