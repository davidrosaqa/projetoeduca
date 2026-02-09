<?php include "header.php"; ?>
<?php
include "config.php";
$res=mysqli_query($conn,"SELECT * FROM produtos ORDER BY id DESC");
?>

<h1>Nossos Produtos</h1>

<div class="galeria">

<?php while($p=mysqli_fetch_assoc($res)){ ?>

<div class="card">
<img src="uploads/<?= $p['imagem'] ?>">

<h3><?= $p['nome'] ?></h3>

<p><?= $p['descricao'] ?></p>

<strong>R$ <?= $p['preco'] ?></strong>

<a target="_blank"
href="https://wa.me/5599999999999?text=Olá, quero comprar <?= urlencode($p['nome']) ?>">
Comprar
</a>

</div>

<?php } ?>

</div>
<?php include "footer.php"; ?>