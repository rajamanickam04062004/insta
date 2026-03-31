<?php
session_start();
include("config/db.php");

// AUTO DELETE OLD STORIES (24h)
$conn->query("DELETE FROM stories WHERE created_at < NOW() - INTERVAL 1 DAY");

// FETCH STORIES (LATEST 24h)
$stories = $conn->query("
SELECT stories.*, users.username, users.profile_img 
FROM stories 
JOIN users ON users.id = stories.user_id
WHERE stories.created_at >= NOW() - INTERVAL 1 DAY
ORDER BY stories.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stories</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>InstaClone</h2>
    <a href="auth/logout.php">Logout</a>
</div>

<!-- STORY BAR -->
<div class="story-bar">

    <!-- ADD STORY -->
    <div class="story add-story" onclick="document.getElementById('storyInput').click()">
        <img src="assets/uploads/default.png" width="70">
        <p style="text-align:center;font-size:12px;">Your Story</p>
    </div>

    <form method="POST" enctype="multipart/form-data" id="storyForm">
        <input type="file" name="media" id="storyInput" hidden onchange="document.getElementById('storyForm').submit()">
    </form>

    <!-- SHOW STORIES -->
    <?php while($s = $stories->fetch_assoc()): ?>
        <div class="story" onclick="viewStory('<?= $s['media'] ?>','<?= $s['username'] ?>')">
            <img src="assets/uploads/<?= $s['profile_img'] ?>" width="70">
            <p style="text-align:center;font-size:12px;">
                <?= $s['username'] ?>
            </p>
        </div>
    <?php endwhile; ?>

</div>

<!-- STORY VIEW MODAL -->
<div id="storyModal" class="story-modal">
    <span onclick="closeStory()" class="close">&times;</span>
    <h3 id="storyUser"></h3>
    <img id="storyImage" src="">
</div>

<?php
// HANDLE UPLOAD
if(isset($_FILES['media'])){
    $file = $_FILES['media']['name'];
    $tmp = $_FILES['media']['tmp_name'];

    move_uploaded_file($tmp, "assets/uploads/".$file);

    $conn->query("INSERT INTO stories (user_id, media) 
    VALUES ('".$_SESSION['user_id']."','$file')");

    echo "<script>window.location='stories.php'</script>";
}
?>

<script>
// VIEW STORY
function viewStory(img,user){
    document.getElementById("storyModal").style.display="flex";
    document.getElementById("storyImage").src="assets/uploads/"+img;
    document.getElementById("storyUser").innerText=user;

    // AUTO CLOSE AFTER 5 SEC (Instagram style)
    setTimeout(closeStory,5000);
}

function closeStory(){
    document.getElementById("storyModal").style.display="none";
}
</script>

<style>

/* STORY BAR */
.story-bar{
    display:flex;
    overflow-x:auto;
    padding:15px;
    margin-top:60px;
}

/* STORY CIRCLE */
.story{
    margin-right:10px;
    text-align:center;
    cursor:pointer;
}

.story img{
    width:70px;
    height:70px;
    border-radius:50%;
    border:3px solid #ff004f;
}

/* ADD STORY */
.add-story img{
    border:3px dashed gray;
}

/* MODAL */
.story-modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:black;
    justify-content:center;
    align-items:center;
    flex-direction:column;
}

.story-modal img{
    max-width:90%;
    max-height:80%;
}

.close{
    position:absolute;
    top:20px;
    right:30px;
    font-size:30px;
    color:white;
    cursor:pointer;
}
</style>

</body>
</html>