<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/database.php";

function construirUrlApi(string $rutaRelativa): string {
    $esHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        || (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && strtolower((string)$_SERVER["HTTP_X_FORWARDED_PROTO"]) === "https");

    $protocolo = $esHttps ? "https://" : "http://";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";
    $baseApi = dirname(dirname($_SERVER["SCRIPT_NAME"] ?? "/api/auth/registrar.php"));
    $baseApi = rtrim(str_replace("\\", "/", $baseApi), "/");

    return $protocolo . $host . $baseApi . "/" . ltrim($rutaRelativa, "/");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Método no permitido."
    ]);
    exit;
}

$nombreDeUsuario = trim($_POST["nombre_de_usuario"] ?? "");
$password = $_POST["password"] ?? "";

if ($nombreDeUsuario === "" || $password === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "El nombre de usuario y la contraseña son obligatorios."
    ]);
    exit;
}

if (strlen($nombreDeUsuario) < 3 || strlen($nombreDeUsuario) > 50) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "El nombre de usuario debe tener entre 3 y 50 caracteres."
    ]);
    exit;
}

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "La contraseña debe tener al menos 6 caracteres."
    ]);
    exit;
}

$archivoFotoGuardado = null;

try {
    $consulta = $conexion->prepare(
        "SELECT id FROM usuarios
         WHERE nombre_de_usuario = :nombre_de_usuario
         LIMIT 1"
    );

    $consulta->execute([
        ":nombre_de_usuario" => $nombreDeUsuario
    ]);

    if ($consulta->fetch()) {
        http_response_code(409);
        echo json_encode([
            "success" => false,
            "message" => "El nombre de usuario ya está registrado."
        ]);
        exit;
    }

    $rutaFoto = null;

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "No se pudo recibir la fotografía."
            ]);
            exit;
        }

        if (($_FILES["foto"]["size"] ?? 0) > 5 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "La fotografía no debe superar los 5 MB."
            ]);
            exit;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipoArchivo = $finfo->file($_FILES["foto"]["tmp_name"]);

        $tiposPermitidos = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!isset($tiposPermitidos[$tipoArchivo])) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "La fotografía debe ser JPG, PNG o WEBP."
            ]);
            exit;
        }

        $nombreArchivo = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipoArchivo];
        $directorio = __DIR__ . "/../uploads/usuarios/";

        if (!is_dir($directorio)) {
            @mkdir($directorio, 0755, true);
        }

        if (!is_dir($directorio) || !is_writable($directorio)) {
            throw new RuntimeException("El directorio de fotografías no está disponible.");
        }

        $destino = $directorio . $nombreArchivo;

        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $destino)) {
            throw new RuntimeException("No se pudo guardar la fotografía.");
        }

        $archivoFotoGuardado = $destino;

        $rutaFoto = "/uploads/usuarios/" . $nombreArchivo;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertar = $conexion->prepare(
        "INSERT INTO usuarios (nombre_de_usuario, password, foto)
         VALUES (:nombre_de_usuario, :password, :foto)"
    );

    $insertar->execute([
        ":nombre_de_usuario" => $nombreDeUsuario,
        ":password" => $passwordHash,
        ":foto" => $rutaFoto
    ]);

    $idUsuario = (int)$conexion->lastInsertId();
    $fotoPublica = $rutaFoto !== null ? construirUrlApi($rutaFoto) : "";

    http_response_code(201);
    echo json_encode([
        "success" => true,
        "message" => "Usuario registrado correctamente.",
        "usuario" => [
            "id" => $idUsuario,
            "nombre_de_usuario" => $nombreDeUsuario,
            "foto" => $fotoPublica
        ]
    ]);

} catch (PDOException $e) {
    if ($archivoFotoGuardado !== null && is_file($archivoFotoGuardado)) {
        @unlink($archivoFotoGuardado);
    }

    error_log("Error en registrar.php: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error interno al registrar el usuario."
    ]);

} catch (RuntimeException $e) {
    if ($archivoFotoGuardado !== null && is_file($archivoFotoGuardado)) {
        @unlink($archivoFotoGuardado);
    }

    error_log("Error en registrar.php: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "No se pudo completar el registro."
    ]);
}