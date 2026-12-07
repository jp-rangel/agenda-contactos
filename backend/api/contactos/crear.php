<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../config/auth.php";

function obtenerBaseApiContactos(): string {
    $esHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        || (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strtolower((string)$_SERVER["HTTP_X_FORWARDED_PROTO"]) === "https");
    $protocolo = $esHttps ? "https" : "http";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";
    $base = rtrim(str_replace("\\", "/", dirname(dirname($_SERVER["SCRIPT_NAME"] ?? "/api/contactos/crear.php"))), "/");
    return $protocolo . "://" . $host . $base;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Metodo no permitido."
    ]);
    exit;
}

$rutaFotoNueva = null;

try {
    $usuario = obtenerUsuarioAutenticado($conexion);
    $usuario_id = (int)$usuario["id"];

    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $notas = trim($_POST["notas"] ?? "");

    if ($nombre === "" || $telefono === "") {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "El nombre y telefono son obligatorios."
        ]);
        exit;
    }

    if (
        mb_strlen($nombre) > 100 ||
        mb_strlen($apellido) > 100 ||
        mb_strlen($telefono) > 20 ||
        mb_strlen($email) > 120 ||
        mb_strlen($direccion) > 255
    ) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Uno o mas campos exceden la longitud permitida."
        ]);
        exit;
    }

    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "El correo electronico no es valido."
        ]);
        exit;
    }

    if (!isset($_FILES["foto"]) || $_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "La fotografia del contacto es obligatoria."
        ]);
        exit;
    }

    $foto = $_FILES["foto"];

    if (($foto["size"] ?? 0) > 5 * 1024 * 1024) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "La fotografia no debe superar los 5 MB."
        ]);
        exit;
    }

    $tiposPermitidos = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipoFoto = $finfo->file($foto["tmp_name"]);

    if (!isset($tiposPermitidos[$tipoFoto])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Formato de fotografia no permitido. Utiliza JPG, PNG o WEBP."
        ]);
        exit;
    }

    $directorio = __DIR__ . "/../uploads/contactos/";

    if (!is_dir($directorio)) {
        if (!@mkdir($directorio, 0755, true)) {
            throw new RuntimeException("No se pudo crear el directorio de fotografias.");
        }
    }

    if (!is_writable($directorio)) {
        throw new RuntimeException("El directorio de fotografias no tiene permisos de escritura.");
    }

    $nombreFoto = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipoFoto];
    $rutaFotoNueva = $directorio . $nombreFoto;
    $rutaFoto = "uploads/contactos/" . $nombreFoto;

    if (!move_uploaded_file($foto["tmp_name"], $rutaFotoNueva)) {
        throw new RuntimeException("No se pudo guardar la fotografia.");
    }

    $consulta = $conexion->prepare(
        "INSERT INTO contactos
        (usuario_id, nombre, apellido, telefono, email, direccion, notas, foto)
        VALUES
        (:usuario_id, :nombre, :apellido, :telefono, :email, :direccion, :notas, :foto)"
    );

    $consulta->execute([
        ":usuario_id" => $usuario_id,
        ":nombre" => $nombre,
        ":apellido" => $apellido !== "" ? $apellido : null,
        ":telefono" => $telefono,
        ":email" => $email !== "" ? $email : null,
        ":direccion" => $direccion !== "" ? $direccion : null,
        ":notas" => $notas !== "" ? $notas : null,
        ":foto" => $rutaFoto
    ]);

    $idContacto = (int)$conexion->lastInsertId();
    $fotoPublica = obtenerBaseApiContactos() . "/" . $rutaFoto;
    $rutaFotoNueva = null;

    http_response_code(201);
    echo json_encode([
        "success" => true,
        "message" => "Contacto creado correctamente.",
        "data" => [
            "id" => $idContacto,
            "nombre" => $nombre,
            "apellido" => $apellido,
            "telefono" => $telefono,
            "email" => $email,
            "direccion" => $direccion,
            "notas" => $notas,
            "foto" => $fotoPublica
        ]
    ]);
} catch (PDOException $e) {
    if ($rutaFotoNueva !== null && is_file($rutaFotoNueva)) {
        @unlink($rutaFotoNueva);
    }
    error_log("Error al crear contacto: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error interno al crear el contacto."
    ]);
} catch (Throwable $e) {
    if ($rutaFotoNueva !== null && is_file($rutaFotoNueva)) {
        @unlink($rutaFotoNueva);
    }
    error_log("Error al procesar contacto: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error interno al procesar el contacto."
    ]);
}