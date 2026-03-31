<?php
session_start();
include("config/db.php");

if(isset($_POST['upload'])){
    $user_id = $_SESSION['user_id'];
    $caption = $_POST['caption'];

    $img = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "assets/uploads/".$img);

    $conn->query("INSERT INTO posts (user_id,image,caption) 
    VALUES ('$user_id','$img','$caption')");
}
?>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="image">
<input type="text" name="caption">
<button name="upload">Post</button>
</form>