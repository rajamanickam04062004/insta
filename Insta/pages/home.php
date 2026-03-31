<?php
session_start();
include("../config/db.php");

$posts = $conn->query("
SELECT posts.*, users.username, users.profile_img 
FROM posts 
JOIN users ON users.id=posts.user_id 
ORDER BY posts.id DESC LIMIT 5
");
?>

<div class="story-bar">
<?php
$stories = $conn->query("SELECT * FROM stories WHERE created_at >= NOW() - INTERVAL 1 DAY");
while($s=$stories->fetch_assoc()){
    echo "<div class='story'><img src='../assets/uploads/".$s['media']."' width='70'></div>";
}
?>
</div>

<div id="feed">
<?php while($p=$posts->fetch_assoc()): ?>
<div class="post">
    <h4><?= $p['username'] ?></h4>
    <img src="../assets/uploads/<?= $p['image'] ?>">
    <p><?= $p['caption'] ?></p>

    <button onclick="likePost(<?= $p['id'] ?>)">❤️</button>
</div>
<?php endwhile; ?>
</div>