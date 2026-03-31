<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if(password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        header("Location: ../index.php");
    }
}
?>

<form method="POST">
<input type="email" name="email">
<input type="password" name="password">
<button name="login">Login</button>
</form>