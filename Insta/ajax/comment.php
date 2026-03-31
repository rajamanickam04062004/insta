<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];
$comment = $_POST['comment'];

$conn->query("INSERT INTO comments (user_id, post_id, comment)
VALUES ('$user_id','$post_id','$comment')");

header("Location: ../index.php");