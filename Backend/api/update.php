<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, PUT, OPTIONS");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"), true);
$id = $data["id"] ?? null;

if (!$id) {
    http_response_code(422);
    echo json_encode(["success" => false, "message" => "Student ID is required"]);
    exit;
}

try {
    $fields = [];
    $allowed = ["name", "email", "phone", "course", "year", "status", "balance"];
    $values = ["id" => $id];

    foreach ($allowed as $field) {
        if (array_key_exists($field, $data)) {
            $fields[] = "$field = :$field";
            $values[$field] = $field === "balance" ? (float) $data[$field] : trim((string) $data[$field]);
        }
    }

    if (!$fields) {
        http_response_code(422);
        echo json_encode(["success" => false, "message" => "No fields to update"]);
        exit;
    }

    $stmt = $conn->prepare("UPDATE students SET " . implode(", ", $fields) . " WHERE id = :id");
    $stmt->execute($values);

    echo json_encode(["success" => true]);
} catch (PDOException $error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => $error->getMessage()]);
}