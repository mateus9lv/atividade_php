<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Projeto PHP</title>
    <link rel="stylesheet" href="/atividade_php/css/estilo.css">
</head>
<body>

<header>
    <nav>
        <a href="/atividade_php/index.php">Home</a>
        <a href="/atividade_php/pages/produtos.php">Produtos</a>
        <a href="/atividade_php/pages/sobre.php">Sobre</a>
        <a href="/atividade_php/pages/servicos.php">Serviços</a>

        <?php if (isset($_SESSION["logado"])): ?>
            <a href="/atividade_php/pages/painel.php">Painel</a>
            <a href="/atividade_php/auth/logout.php">Sair</a>
        <?php else: ?>
            <a href="/atividade_php/pages/login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>

<main>



