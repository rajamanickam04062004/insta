<?php
session_start();
include("../config/db.php");

$conn->query("INSERT INTO messages (sender_id,receiver_id,message)
VALUES ('".$_SESSION['user_id']."','".$_POST['receiver']."','".$_POST['msg']."')");