
<?php

header("Content-Type: application/json");

require_once "../config/database.php";

try {

    $sql = "SELECT * FROM rooms WHERE status = 'available'";

    $stmt = $pdo->query($sql);

    $rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($rooms);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Failed to fetch rooms"
    ]);

}
