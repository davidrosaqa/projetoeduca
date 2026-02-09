<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/style.css">
<link rel="icon" href="image/icon.png" type="image/png">
<title>ProjetoEduca</title>
</head>
<body>

<nav>

<a href="index.php">Home</a>
<a href="cursos.php">Cursos</a>

<?php if(isset($_SESSION['user'])): ?>
    
    <!-- Usuário logado -->
    <a href="aluno.php">Área do Aluno</a>
    <a href="logout.php">Sair</a>

<?php else: ?>

    <!-- Visitante -->
    <a href="login.php">Login</a>
    <a href="registrar.php">Registrar</a>

<?php endif; ?>

<?php if(isset($_SESSION['tipo']) && $_SESSION['tipo']=="admin"): ?>
    <!-- Só admin vê -->
    <a href="admin.php">Admin</a>
<?php endif; ?>

</nav>
