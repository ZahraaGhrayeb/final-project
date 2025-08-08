<?php

include '../db.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$userId = $data["user_id"];
if (!$userId) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "User id is required"
    ]);
    exit;
}

$statement = $connection->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY id DESC LIMIT 10");
$statement->bind_param("i",$userId);
$statement ->execute();
$posts = $statement->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    "status" => "success",
    "data" => $posts
]);
?>