
<?php

header("Content-Type: application/json");

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "error" => "Only POST requests are allowed"
    ]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data["guest_name"] ?? "");
$email = trim($data["email"] ?? "");
$phone = trim($data["phone"] ?? "");
$room_id = (int)($data["room_id"] ?? 0);
$check_in = $data["check_in"] ?? "";
$check_out = $data["check_out"] ?? "";
$guests = (int)($data["guests"] ?? 1);

if (
    $name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $room_id < 1 ||
    $guests < 1 ||
    $check_in === "" ||
    $check_out <= $check_in
) {
    http_response_code(422);
    echo json_encode(["error" => "Invalid booking information"]);
    exit;
}

try {

    $stmt = $pdo->prepare(
        "INSERT INTO bookings
        (guest_name, email, phone, room_id, check_in, check_out, guests)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $name,
        $email,
        $phone,
        $room_id,
        $check_in,
        $check_out,
        $guests
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Booking submitted successfully!"
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Booking failed"
    ]);

}
