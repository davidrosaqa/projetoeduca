<?php
include "header.php";

$id=$_GET['id'];

$res=$conn->query("SELECT * FROM cursos WHERE id=$id");
$curso=$res->fetch_assoc();
?>

<h1><?= $curso['titulo'] ?></h1>

<p><?= $curso['descricao'] ?></p>

<?php if($curso['video']): ?>
<iframe width="560" height="315"
src="<?= $curso['video'] ?>"
frameborder="0"
allowfullscreen>
</iframe>
<?php endif; ?>

<h3>Conteúdo</h3>
<p><?= nl2br($curso['conteudo']) ?></p>
