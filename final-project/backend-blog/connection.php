<?php

$connection = new mysqli("localhost", "root", "zahraa123", "db_1");

if ($connection->connect_error) {
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode([
        "status" => "failed",
        "message" => "Failed to connect to database"
    ]);
    exit;
}
?>