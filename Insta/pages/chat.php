<?php
session_start();
include("config/db.php");

$receiver = $_GET['user'];

if(isset($_POST['send'])){
    $msg = $_POST['msg'];

    $conn->query("INSERT INTO messages (sender_id,receiver_id,message)
    VALUES ('".$_SESSION['user_id']."','$receiver','$msg')");
}
?>

<form method="POST">
<input type="text" name="msg">
<button name="send">Send</button>
</form>

<?php
$chat = $conn->query("
SELECT * FROM messages 
WHERE (sender_id=".$_SESSION['user_id']." AND receiver_id=$receiver)
OR (sender_id=$receiver AND receiver_id=".$_SESSION['user_id'].")
");

while($c = $chat->fetch_assoc()){
    echo "<p>".$c['message']."</p>";
}
?>