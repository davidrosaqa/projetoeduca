<?php include "header.php"; ?>

<?php
if($_POST){
    $nome=$_POST['nome'];
    $email=$_POST['email'];
    $senha=password_hash($_POST['senha'],PASSWORD_DEFAULT);

    $conn->query("INSERT INTO usuarios(nome,email,senha) VALUES('$nome','$email','$senha')");

    echo "<p style='color:green'>Registrado com sucesso!</p>";
}
?>

<h2>Cadastro</h2>

<form method="POST">
<input name="nome" placeholder="Nome" required>
<input name="email" placeholder="Email" required>
<input name="senha" type="password" placeholder="Senha" required>
<button>Cadastrar</button>
</form>
