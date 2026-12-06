<?php
$rutaEnv = dirname(__DIR__, 2) . "/.env";

if (!file_exists($rutaEnv)) {
    die("Error: no se encontró el archivo .env");
}

$config = parse_ini_file($rutaEnv);

if ($config === false) {
    die("Error: no se pudo leer el archivo .env");
}

$host = $config["DB_HOST"] ?? "localhost";
$port = $config["DB_PORT"] ?? "3306";
$dbname = $config["DB_NAME"] ?? "";
$username = $config["DB_USER"] ?? "";
$password = $config["DB_PASSWORD"] ?? "";

try {
    $conexion = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $conexion->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    error_log("Error de conexión a la base de datos: " . $e->getMessage());

    http_response_code(500);

    die("Error interno al conectar con la base de datos.");
}