<?php

include '../db.php';

header("Content-Type: application/json");
$data = json_decode(file_get_contents("php://input"), true);
$postId = $data["post_id"];
if (!$postId) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Post id is required"
    ]);
    exit;
}
$statement = $connection->prepare("DELETE FROM posts WHERE id =?");
$statement->bind_param("i",$postId);
$statement->execute();

echo json_encode([
    "status" => "success",
    "message"=> "Post is deleted successfully"
]);
?>