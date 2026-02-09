<?php include "header.php";

if($_POST){
$email=$_POST['email'];
$senha=$_POST['senha'];

$res=$conn->query("SELECT * FROM usuarios WHERE email='$email'");
$user=$res->fetch_assoc();

if($user && password_verify($senha,$user['senha'])){
    $_SESSION['user']=$user['nome'];
    $_SESSION['tipo']=$user['tipo'];
    header("Location:index.php");
}
else{
    echo "Login inválido";
}
}
?>

<form method="POST">
<input name="email" placeholder="Email">
<input name="senha" type="password" placeholder="Senha">
<button>Login</button>
</form>
