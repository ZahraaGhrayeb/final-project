<?php

include '../db.php';

header("Content-Type: application/json");
$data = json_decode(file_get_contents("php://input"), true);
$commentId = $data["comment_id"];
$commentContent = $data["comment_content"];
if (!$commentId) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Comment id is required"
    ]);
    exit;
}
if (!$commentContent) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "content is required"
    ]);
    exit;
}

$statement = $connection->prepare("UPDATE comments SET content=? WHERE id=?");
$statement->bind_param("si",$commentContent,$commentId);
$statement->execute();
echo json_encode([
    "status" => "success",
    "message"=> "Comment content is updated successfully"
]);
?>