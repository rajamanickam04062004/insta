<?php
session_start();
include("config/db.php");

$posts = $conn->query("
SELECT posts.*, users.username, users.profile_img 
FROM posts 
JOIN users ON posts.user_id = users.id 
ORDER BY posts.id DESC
");
?>

<h2>Feed</h2>

<?php while($row = $posts->fetch_assoc()): ?>
<div class="post">
    <h4><?= $row['username'] ?></h4>
    <img src="assets/uploads/<?= $row['image'] ?>" width="300">
    <p><?= $row['caption'] ?></p>

    <button onclick="likePost(<?= $row['id'] ?>)">❤️ Like</button>

    <form method="POST" action="ajax/comment.php">
        <input type="hidden" name="post_id" value="<?= $row['id'] ?>">
        <input type="text" name="comment">
        <button>Comment</button>
    </form>
</div>
<?php endwhile; ?>