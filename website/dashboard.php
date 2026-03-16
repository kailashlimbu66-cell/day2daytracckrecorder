<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM records WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

<h2>Dashboard</h2>

<a href="add_record.php"><button>Add Daily Record</button></a>

<br><br>

<?php

while($row = $result->fetch_assoc()){

echo "<div class='record'>";

echo "<b>Note:</b> ".$row['note']."<br><br>";

if($row['image']){
echo "<img src='uploads/".$row['image']."' width='120'><br><br>";
}

echo "<b>Date:</b> ".$row['date']."<br><br>";

echo "<a href='edit_record.php?id=".$row['id']."'><button>Edit</button></a> ";

echo "<a href='delete_record.php?id=".$row['id']."' 
onclick=\"return confirm('Are you sure you want to delete this record?');\">
<button>Delete</button></a>";

echo "</div>";

}

?>

<br>

<a href="logout.php"><button>Logout</button></a>

</div>

</body>
</html>