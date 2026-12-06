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
