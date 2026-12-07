<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/auth.php";

function obtenerBaseApiContactos(): string {
    $esHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        || (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strtolower((string)$_SERVER["HTTP_X_FORWARDED_PROTO"]) === "https");
    $protocolo = $esHttps ? "https" : "http";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";
    $base = rtrim(str_replace("\\", "/", dirname(dirname($_SERVER["SCRIPT_NAME"] ?? "/api/contactos/listar.php"))), "/");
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
    $baseApi = obtenerBaseApiContactos();

    foreach ($contactos as &$contacto) {
        $contacto["id"] = (int)$contacto["id"];
        if (!empty($contacto["foto"]) && !preg_match('#^https?://#i', $contacto["foto"])) {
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