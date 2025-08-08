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

$statement= $connection->prepare("SELECT * FROM posts WHERE id = ?");
$statement->bind_param("i",$postId);
$statement->execute();
$post = $statement->get_result()->fetch_assoc();
if (!$post) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Post id is not found"
    ]);
    exit;
}
$stm = $connection->prepare("SELECT * FROM comments WHERE comments.post_id= ? ORDER BY id DESC LIMIT 15");
$stm->bind_param("i",$postId);
$stm ->execute();
$comments = $stm->get_result()->fetch_all(MYSQLI_ASSOC);

echo json_encode([
    "status" => "success",
    "data" => [
        "post" => $post,
        "latest 15 comments" => $comments
    ]
]);
?>