<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty(trim($data["name"] ?? "")) || empty(trim($data["email"] ?? ""))) {
    http_response_code(422);
    echo json_encode(["success" => false, "message" => "Name and email are required"]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "INSERT INTO students (name, email, phone, course, year, status, balance)
         VALUES (:name, :email, :phone, :course, :year, :status, :balance)"
    );
    $stmt->execute([
        "name" => trim($data["name"]),
        "email" => trim($data["email"]),
        "phone" => trim($data["phone"] ?? ""),
        "course" => trim($data["course"] ?? ""),
        "year" => trim($data["year"] ?? ""),
        "status" => $data["status"] ?? "Active",
        "balance" => (float) ($data["balance"] ?? 0),
    ]);

    echo json_encode(["success" => true, "id" => $conn->lastInsertId()]);
} catch (PDOException $error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => $error->getMessage()]);
}