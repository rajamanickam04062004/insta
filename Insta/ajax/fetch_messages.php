<?php
session_start();
include("../config/db.php");

$r=$_GET['user'];

$res=$conn->query("
SELECT * FROM messages 
WHERE (sender_id=".$_SESSION['user_id']." AND receiver_id=$r)
OR (sender_id=$r AND receiver_id=".$_SESSION['user_id'].")
");

while($row=$res->fetch_assoc()){
    echo "<p>".$row['message']."</p>";
}