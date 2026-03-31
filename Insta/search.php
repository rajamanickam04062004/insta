<?php
include("config/db.php");

if(isset($_GET['q'])){
    $q = $_GET['q'];
    $res = $conn->query("SELECT * FROM users WHERE username LIKE '%$q%'");

    while($row = $res->fetch_assoc()){
        echo "<p><a href='profile.php?id=".$row['id']."'>".$row['username']."</a></p>";
    }
}
?>

<form>
<input type="text" name="q" placeholder="Search users">
</form>