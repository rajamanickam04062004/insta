<?php
session_start();
include("../config/db.php");

$res=$conn->query("SELECT * FROM notifications WHERE user_id=".$_SESSION['user_id']." ORDER BY id DESC");

while($n=$res->fetch_assoc()){
    echo "<p>".$n['message']."</p>";
}