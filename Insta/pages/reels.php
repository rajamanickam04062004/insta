<?php
session_start();
include("config/db.php");

if(isset($_POST['upload'])){
    $video = $_FILES['video']['name'];
    $caption = $_POST['caption'];
    move_uploaded_file($_FILES['video']['tmp_name'], "assets/uploads/".$video);

    $conn->query("INSERT INTO reels (user_id, video, caption)
    VALUES ('".$_SESSION['user_id']."','$video','$caption')");
}

$reels = $conn->query("SELECT * FROM reels ORDER BY id DESC");
?>

<?php while($r = $reels->fetch_assoc()): ?>
<video width="300" controls>
    <source src="assets/uploads/<?= $r['video'] ?>">
</video>
<p><?= $r['caption'] ?></p>
<?php endwhile; ?>