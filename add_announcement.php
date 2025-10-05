<?php
session_start();
if(!isset($_SESSION['username'])){ header("Location: login.php"); exit(); }
include 'db.php';

if(isset($_POST['message'])){
    $msg = $_POST['message'];
    $sql = "INSERT INTO announcements(message) VALUES('$msg')";
    $conn->query($sql);
}
header("Location: index.php");
?>
