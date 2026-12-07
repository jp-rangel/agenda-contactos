<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/auth.php";

function obtenerBaseApiContactos(): string {
    $esHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        || (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strtolower((string)$_SERVER["HTTP_X_FORWARDED_PROTO"]) === "https");
    $protocolo = $esHttps ? "https" : "http";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";
    $base = rtrim(str_replace("\\", "/", dirname(dirname($_SERVER["SCRIPT_NAME"] ?? "/api/contactos/detalle.php"))), "/");
    return $protocolo . "://" . $host . $base;
}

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
    $usuario_id = (int)$usuario["id"];
    $id = $_GET["id"] ?? null;

    if (!$id || !filter_var($id, FILTER_VALIDATE_INT) || (int)$id <= 0) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "ID de contacto no valido."
        ]);
        exit;
    }

    $consulta = $conexion->prepare(
        "SELECT id, nombre, apellido, telefono, email,
                direccion, notas, foto, fecha_creacion
         FROM contactos
         WHERE id = :id
           AND usuario_id = :usuario_id
         LIMIT 1"
    );
    $consulta->execute([
        ":id" => (int)$id,
        ":usuario_id" => $usuario_id
    ]);

    $contacto = $consulta->fetch();

    if (!$contacto) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Contacto no encontrado."
        ]);
        exit;
    }

    $contacto["id"] = (int)$contacto["id"];
    if (!empty($contacto["foto"]) && !preg_match('#^https?://#i', $contacto["foto"])) {
        $rutaFoto = ltrim($contacto["foto"], "/");
        $contacto["foto"] = obtenerBaseApiContactos() . "/" . $rutaFoto;
    }

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "data" => $contacto
    ]);
} catch (PDOException $e) {
    error_log("Error al consultar contacto: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error interno al consultar el contacto."
    ]);
}