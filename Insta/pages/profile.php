<?php
session_start();
include("config/db.php");

$id = $_GET['id'];

$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
$posts = $conn->query("SELECT * FROM posts WHERE user_id=$id");
?>

<h2><?= $user['username'] ?></h2>
<img src="assets/uploads/<?= $user['profile_img'] ?>" width="100">
<p><?= $user['bio'] ?></p>

<?php while($row = $posts->fetch_assoc()): ?>
<img src="assets/uploads/<?= $row['image'] ?>" width="150">
<?php endwhile; ?>