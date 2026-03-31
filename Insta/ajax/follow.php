<?php
include("config/db.php");

$id = $_GET['id'];

$res = $conn->query("
SELECT users.* FROM follows
JOIN users ON users.id = follows.follower_id
WHERE follows.following_id = $id
");

while($row = $res->fetch_assoc()){
    echo "<p>".$row['username']."</p>";
}