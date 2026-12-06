<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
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

    $datos = json_decode(file_get_contents("php://input"), true);
    $id = $datos["id"] ?? null;

    if (!$id || !filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "ID de contacto no valido."
        ]);
        exit;
    }

    $consulta = $conexion->prepare(
        "SELECT foto
         FROM contactos
         WHERE id = :id
         AND usuario_id = :usuario_id
         LIMIT 1"
    );

    $consulta->execute([
        ":id" => $id,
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

    $consulta = $conexion->prepare(
        "DELETE FROM contactos
         WHERE id = :id
         AND usuario_id = :usuario_id"
    );

    $consulta->execute([
        ":id" => $id,
        ":usuario_id" => $usuario_id
    ]);

    $rutaFoto = $contacto["foto"];

    if (!empty($rutaFoto)) {
        $rutaArchivo = parse_url($rutaFoto, PHP_URL_PATH);
        $nombreArchivo = basename($rutaArchivo ?: $rutaFoto);

        $rutaCompleta = __DIR__ . "/../uploads/contactos/" . $nombreArchivo;

        if (is_file($rutaCompleta) && !unlink($rutaCompleta)) {
            error_log("No se pudo eliminar la fotografia del contacto ID: " . $id);
        }
    }

    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Contacto eliminado correctamente."
    ]);

} catch (PDOException $e) {
    error_log("Error al eliminar contacto: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error interno al eliminar el contacto."
    ]);
}
