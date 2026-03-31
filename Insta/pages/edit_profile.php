<?php
session_start();
include("config/db.php");

if(isset($_POST['save'])){
    $username = $_POST['username'];
    $bio = $_POST['bio'];

    if($_FILES['img']['name']){
        $img = $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], "assets/uploads/".$img);

        $conn->query("UPDATE users SET profile_img='$img' WHERE id=".$_SESSION['user_id']);
    }

    $conn->query("UPDATE users SET username='$username', bio='$bio' WHERE id=".$_SESSION['user_id']);
}
?>

<form method="POST" enctype="multipart/form-data">
<input type="text" name="username">
<textarea name="bio"></textarea>
<input type="file" name="img">
<button name="save">Save</button>
</form>