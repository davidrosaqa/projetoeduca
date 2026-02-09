<?php
session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "educa"
);

if(!$conn){
    die("Erro no banco");
}
?>
