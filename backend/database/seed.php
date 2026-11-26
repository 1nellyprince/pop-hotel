<?php

require_once __DIR__ . "/../config/database.php";

$pdo->beginTransaction();

$users = $pdo->prepare("
    INSERT IGNORE INTO users (full_name, email, phone)
    VALUES (?, ?, ?)
");
$users->execute(["Alex Morgan", "alex.morgan@example.test", "555-0101"]);
$users->execute(["Jamie Lee", "jamie.lee@example.test", "555-0102"]);

$rooms = $pdo->prepare("
    INSERT IGNORE INTO rooms (id, name, description, price, image, status)
    VALUES (?, ?, ?, ?, ?, 'available')
");
$rooms->execute([
    1,
    "Standard Room",
    "Comfortable standard room with essential amenities.",
    50.00,
    "https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900",
]);
$rooms->execute([
    2,
    "Deluxe Room",
    "Spacious deluxe room with upgraded amenities.",
    85.00,
    "https://images.unsplash.com/photo-1590490360182-c33d57733427?w=900",
]);
$rooms->execute([
    3,
    "Luxury Suite",
    "Premium suite with extra space and comfort.",
    120.00,
    "https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900",
]);

$pdo->commit();

echo "Seed data is ready (2 demo users and 3 rooms; existing rows were preserved).\n";
