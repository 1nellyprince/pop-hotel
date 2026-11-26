
<?php

require_once __DIR__ . "/env.php";

$config = loadProjectEnv();
$host = $config["DB_HOST"] ?? "127.0.0.1";
$port = $config["DB_PORT"] ?? "3306";
$dbname = $config["DB_NAME"] ?? "";
$username = $config["DB_USER"] ?? "";
$password = $config["DB_PASS"] ?? "";

if ($dbname === "" || $username === "") {
    throw new RuntimeException("DB_NAME and DB_USER must be set in the project .env file.");
}

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
