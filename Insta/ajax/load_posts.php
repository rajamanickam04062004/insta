<?php

$page = $_GET['page'];
$limit = 5;
$offset = ($page-1)*$limit;

$res = $conn->query("SELECT * FROM posts LIMIT $limit OFFSET $offset");

while($row = $res->fetch_assoc()){
    echo "<div>".$row['caption']."</div>";
}

?>