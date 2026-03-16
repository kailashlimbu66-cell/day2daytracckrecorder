<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

if(isset($_GET['id'])){

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "DELETE FROM records WHERE id='$id' AND user_id='$user_id'";
$conn->query($sql);

}

header("Location: dashboard.php");
?>