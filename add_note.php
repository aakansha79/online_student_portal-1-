<?php
session_start();
if(!isset($_SESSION['username'])){ header("Location: login.php"); exit(); }
include 'db.php';

if(isset($_POST['title']) && isset($_POST['link'])){
    $title = $_POST['title'];
    $link = $_POST['link'];
    $sql = "INSERT INTO notes(title, link) VALUES('$title','$link')";
    $conn->query($sql);
}
header("Location: index.php");
?>
