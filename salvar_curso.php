<?php
include "config.php";

if($_SESSION['tipo']!="admin"){
die("Acesso negado");
}

$t=$_POST['titulo'];
$d=$_POST['descricao'];

$conn->query("INSERT INTO cursos(titulo,descricao) VALUES('$t','$d')");

header("Location:admin.php");
