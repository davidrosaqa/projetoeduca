<?php
include "header.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<h1>Área do Aluno</h1>

<p>Bem-vindo, <?=$_SESSION['user']?> 👋</p>

<h3>Seus Cursos:</h3>

<?php
$res = $conn->query("SELECT * FROM cursos");

while($c = $res->fetch_assoc()){
    echo "<div>";
    echo "<h4>".$c['titulo']."</h4>";
    echo "<p>".$c['descricao']."</p>";
    echo "<a href='ver_curso.php?id=".$c['id']."'>Assistir</a>";
    echo "</div><hr>";
}
?>
