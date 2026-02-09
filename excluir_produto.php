<?php
include "config.php";
if(!isset($_SESSION['admin'])){exit;}

$id=$_GET['id'];

$r=mysqli_query($conn,"SELECT imagem FROM produtos WHERE id=$id");
$p=mysqli_fetch_assoc($r);

unlink("uploads/".$p['imagem']);

mysqli_query($conn,"DELETE FROM produtos WHERE id=$id");

header("Location: admin.php");
?>
