<?php
session_start();
include "config.php";

$user_id = $_SESSION['user_id'];

if(isset($_POST['save'])){

$note = $_POST['note'];

$image = $_FILES['image']['name'];

$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$image);

$sql = "INSERT INTO records(user_id,note,image)
VALUES('$user_id','$note','$image')";

$conn->query($sql);

header("Location: dashboard.php");

}
?>

<h2>Add Daily Record</h2>

<form method="POST" enctype="multipart/form-data">

<textarea name="note" placeholder="Your daily note"></textarea><br><br>

<input type="file" name="image"><br><br>

<button name="save">Save</button>

</form>