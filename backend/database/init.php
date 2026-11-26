<?php

require_once __DIR__ . "/../config/env.php";

$config = loadProjectEnv();
$host = $config["DB_HOST"] ?? "127.0.0.1";
$port = $config["DB_PORT"] ?? "3306";
$dbname = $config["DB_NAME"] ?? "";
$username = $config["DB_USER"] ?? "";
$password = $config["DB_PASS"] ?? "";

if ($dbname === "" || !preg_match('/^[A-Za-z0-9_]+$/', $dbname) || $username === "") {
    throw new RuntimeException("Set a valid DB_NAME and DB_USER in the project .env file.");
}

$pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `$dbname`");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INT NOT NULL AUTO_INCREMENT,
        full_name VARCHAR(150) NOT NULL,
        email VARCHAR(190) NOT NULL,
        phone VARCHAR(30) DEFAULT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY users_email_unique (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS rooms (
        id INT NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        description TEXT DEFAULT NULL,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(500) DEFAULT NULL,
        status ENUM('available','unavailable') NOT NULL DEFAULT 'available',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS bookings (
        id INT NOT NULL AUTO_INCREMENT,
        user_id INT DEFAULT NULL,
        guest_name VARCHAR(150) NOT NULL,
        email VARCHAR(150) NOT NULL,
        phone VARCHAR(30) DEFAULT NULL,
        room_id INT NOT NULL,
        check_in DATE NOT NULL,
        check_out DATE NOT NULL,
        guests INT NOT NULL DEFAULT 1,
        status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY bookings_room_id_index (room_id),
        KEY bookings_user_id_index (user_id),
        CONSTRAINT fk_bookings_room FOREIGN KEY (room_id) REFERENCES rooms (id)
            ON UPDATE CASCADE ON DELETE RESTRICT,
        CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users (id)
            ON UPDATE CASCADE ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

function ensureColumn(PDO $pdo, string $table, string $column, string $definition): void
{
    $statement = $pdo->prepare("
        SELECT COUNT(*)
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?
    ");
    $statement->execute([$table, $column]);

    if ((int)$statement->fetchColumn() === 0) {
        $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
    }
}

function ensureForeignKey(PDO $pdo, string $column, string $referencedTable, string $constraint, string $onDelete): void
{
    $statement = $pdo->prepare("
        SELECT COUNT(*)
        FROM information_schema.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'bookings'
            AND COLUMN_NAME = ?
            AND REFERENCED_TABLE_NAME = ?
    ");
    $statement->execute([$column, $referencedTable]);

    if ((int)$statement->fetchColumn() === 0) {
        $pdo->exec("
            ALTER TABLE bookings
            ADD CONSTRAINT `$constraint`
            FOREIGN KEY (`$column`) REFERENCES `$referencedTable` (id)
            ON UPDATE CASCADE ON DELETE $onDelete
        ");
    }
}

ensureColumn($pdo, "rooms", "created_at", "TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP");
ensureColumn($pdo, "rooms", "updated_at", "TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
ensureColumn($pdo, "bookings", "user_id", "INT DEFAULT NULL");
ensureColumn($pdo, "bookings", "updated_at", "TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
ensureForeignKey($pdo, "room_id", "rooms", "fk_bookings_room", "RESTRICT");
ensureForeignKey($pdo, "user_id", "users", "fk_bookings_user", "SET NULL");

echo "Database schema is ready.\n";
