<?php
session_start();
include("config/db.php");

$user_id = $_SESSION['user_id'];

if(isset($_POST['upload'])){
    $file = $_FILES['media']['name'];
    move_uploaded_file($_FILES['media']['tmp_name'], "assets/uploads/".$file);

    $conn->query("INSERT INTO stories (user_id, media) VALUES ('$user_id','$file')");
}
?>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="media">
<button name="upload">Add Story</button>
</form>