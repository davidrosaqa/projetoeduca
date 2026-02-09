<?php include "header.php";

$res=$conn->query("SELECT * FROM cursos");

while($c=$res->fetch_assoc()){
echo "<h3>".$c['titulo']."</h3>";
echo "<p>".$c['descricao']."</p>";
}
?>
