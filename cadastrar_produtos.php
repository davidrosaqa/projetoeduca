<?php
include "config.php";
if(!isset($_SESSION['admin'])){header("Location: login.php");exit;}

$msg="";

if($_POST){

$nome=$_POST['nome'];
$desc=$_POST['descricao'];
$preco=$_POST['preco'];

$img=$_FILES['imagem']['name'];
$tmp=$_FILES['imagem']['tmp_name'];
$novo=time().$img;

move_uploaded_file($tmp,"uploads/".$novo);

mysqli_query($conn,"INSERT INTO produtos
(nome,descricao,preco,imagem)
VALUES('$nome','$desc','$preco','$novo')");

$msg="Produto cadastrado!";
}
?>

<h2>Novo Produto</h2>
<p><?= $msg ?></p>

<form method="POST" enctype="multipart/form-data">

<input name="nome" placeholder="Nome" required>

<textarea name="descricao" placeholder="Descrição do produto"></textarea>

<input type="number" step="0.01" name="preco" placeholder="Preço">

<input type="file" name="imagem" required>

<button>Salvar</button>
</form>

<a href="admin.php">Voltar</a>
