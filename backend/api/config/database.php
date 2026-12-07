<?php

function cargarEntorno(): array
{
    $candidatos = [
        dirname(__DIR__, 2) . "/.env",
        dirname(__DIR__, 3) . "/.env",
        __DIR__ . "/.env"
    ];

    $vars = [];
    foreach ($candidatos as $ruta) {
        if (file_exists($ruta) && is_readable($ruta)) {
            $parsed = parse_ini_file($ruta, false, INI_SCANNER_TYPED);
            if (is_array($parsed)) {
                $vars = $parsed;
                break;
            }
        }
    }

    $claves = ["DB_HOST", "DB_PORT", "DB_NAME", "DB_USER", "DB_PASSWORD"];
    foreach ($claves as $clave) {
        $envVal = getenv($clave);
        if ($envVal !== false && $envVal !== "") {
            $vars[$clave] = $envVal;
        } elseif (isset($_ENV[$clave]) && $_ENV[$clave] !== "") {
            $vars[$clave] = $_ENV[$clave];
        }
    }

    return $vars;
}

$config = cargarEntorno();

$host = $config["DB_HOST"] ?? "";
$port = $config["DB_PORT"] ?? "3306";
$dbname = $config["DB_NAME"] ?? "";
$username = $config["DB_USER"] ?? "";
$password = $config["DB_PASSWORD"] ?? "";

if ($host === "" || $dbname === "" || $username === "") {
    error_log("Configuración de base de datos incompleta en .env o entorno.");
    http_response_code(500);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode([
        "success" => false,
        "message" => "Error de configuración en el servidor de base de datos."
    ]);
    exit;
}

try {
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    $conexion = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log("Error de conexión a la base de datos: " . $e->getMessage());
    http_response_code(500);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode([
        "success" => false,
        "message" => "Error interno al conectar con la base de datos."
    ]);
    exit;
}