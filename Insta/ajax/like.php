<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];
$post_id = $_POST['post_id'];

$conn->query("INSERT INTO likes (user_id, post_id) 
VALUES ('$user_id','$post_id')");