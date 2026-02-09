<h1>Loja Vitrine</h1>

<a href="produtos.php">Ver Produtos</a><br>
<a href="login.php">Área Admin</a>

<?php
include "config.php";
if(!isset($_SESSION['admin'])){header("Location: login.php");exit;}

$res=mysqli_query($conn,"SELECT * FROM produtos");
?>

<h1>Painel Admin</h1>

<a href="cadastrar_produto.php">Cadastrar Produto</a>
<a href="logout.php">Sair</a>

<h2>Produtos Cadastrados</h2>

<table border="1">
<tr>
<th>Nome</th>
<th>Preço</th>
<th>Ação</th>
</tr>

<?php while($p=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $p['nome'] ?></td>
<td>R$ <?= $p['preco'] ?></td>
<td>
<a href="excluir_produto.php?id=<?= $p['id'] ?>">Excluir</a>
</td>
</tr>
<?php } ?>

</table>
