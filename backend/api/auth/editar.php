<?php
require_once __DIR__ . "/../config/cors.php";
require_once __DIR__ . "/../config/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Método no permitido."
    ]);

    exit;
}

try {
    $usuario = obtenerUsuarioAutenticado($conexion);

    $idUsuario = $usuario["id"];

    $nombreDeUsuario = trim($_POST["nombre_de_usuario"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nombreDeUsuario === "") {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "El nombre de usuario es obligatorio."
        ]);

        exit;
    }

    if (strlen($nombreDeUsuario) > 50) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "El nombre de usuario no puede superar los 50 caracteres."
        ]);

        exit;
    }

    $consulta = $conexion->prepare(
        "SELECT id FROM usuarios
         WHERE nombre_de_usuario = :nombre_de_usuario
         AND id != :id
         LIMIT 1"
    );

    $consulta->execute([
        ":nombre_de_usuario" => $nombreDeUsuario,
        ":id" => $idUsuario
    ]);

    if ($consulta->fetch()) {
        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "El nombre de usuario ya está registrado."
        ]);

        exit;
    }

    $rutaFoto = $usuario["foto"];

    $nuevaFotoGuardada = null;

    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "No se pudo recibir la fotografía."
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

        $nombreArchivo = bin2hex(random_bytes(16))
            . "." . $tiposPermitidos[$tipoArchivo];

        $directorio = __DIR__ . "/../uploads/usuarios/";

        if (!is_dir($directorio) || !is_writable($directorio)) {
            throw new RuntimeException("El directorio de fotografías no está disponible.");
        }

        $destino = $directorio . $nombreArchivo;

        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $destino)) {
            throw new RuntimeException("No se pudo guardar la fotografía.");
        }

        $rutaFoto = "/uploads/usuarios/" . $nombreArchivo;
        $nuevaFotoGuardada = $destino;
    }

    if ($password !== "") {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $actualizar = $conexion->prepare(
            "UPDATE usuarios
             SET nombre_de_usuario = :nombre_de_usuario,
                 password = :password,
                 foto = :foto
             WHERE id = :id"
        );

        $actualizar->execute([
            ":nombre_de_usuario" => $nombreDeUsuario,
            ":password" => $passwordHash,
            ":foto" => $rutaFoto,
            ":id" => $idUsuario
        ]);

    } else {
        $actualizar = $conexion->prepare(
            "UPDATE usuarios
             SET nombre_de_usuario = :nombre_de_usuario,
                 foto = :foto
             WHERE id = :id"
        );

        $actualizar->execute([
            ":nombre_de_usuario" => $nombreDeUsuario,
            ":foto" => $rutaFoto,
            ":id" => $idUsuario
        ]);
    }

    if ($nuevaFotoGuardada !== null && !empty($usuario["foto"])) {
        $fotoAnterior = __DIR__ . "/.." . $usuario["foto"];

        if (is_file($fotoAnterior)) {
            unlink($fotoAnterior);
        }
    }

    $fotoPublica = "";

    if (!empty($rutaFoto)) {
        $protocolo = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https://" : "http://";

        $baseUrl = $protocolo
            . $_SERVER["HTTP_HOST"]
            . dirname(dirname($_SERVER["SCRIPT_NAME"]));

        $fotoPublica = $baseUrl . $rutaFoto;
    }

    http_response_code(200);

    echo json_encode([
        "success" => true,
        "message" => "Perfil actualizado correctamente.",
        "data" => [
            "id" => $idUsuario,
            "nombre_de_usuario" => $nombreDeUsuario,
            "foto" => $fotoPublica
        ]
    ]);

} catch (PDOException $e) {
    if (isset($nuevaFotoGuardada) && $nuevaFotoGuardada !== null && is_file($nuevaFotoGuardada)) {
        unlink($nuevaFotoGuardada);
    }

    error_log("Error en editar.php: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Error interno al actualizar el perfil."
    ]);

} catch (RuntimeException $e) {
    error_log("Error en editar.php: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "No se pudo actualizar el perfil."
    ]);
}