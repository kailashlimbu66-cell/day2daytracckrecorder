<?php
include "config.php";

$id = $_GET['id'];

if(isset($_POST['update'])){

$note = $_POST['note'];

$sql = "UPDATE records SET note='$note' WHERE id='$id'";

$conn->query($sql);

header("Location: dashboard.php");
}

$result = $conn->query("SELECT * FROM records WHERE id='$id'");
$row = $result->fetch_assoc();
?>

<h2>Edit Record</h2>

<form method="POST">

<textarea name="note"><?php echo $row['note']; ?></textarea><br><br>

<button name="update">Update</button>

</form>