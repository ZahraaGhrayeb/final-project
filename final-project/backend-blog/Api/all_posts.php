<?php

include '../db.php';

header("Content-Type: application/json");
$sql = "SELECT *,(SELECT COUNT(*) FROM comments  WHERE comments.post_id = posts.id) AS comment_count
        FROM posts
        JOIN users ON posts.user_id = users.id ORDER BY posts.id DESC";

$result = $connection->query($sql);
$posts = [];
while ($row = $result->fetch_assoc()) {
    $posts[] = $row;
}
echo json_encode([
    "status" => "success",
    "data" => $posts
]);  
?>  
