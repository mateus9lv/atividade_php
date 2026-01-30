<?php include "../includes/header.php"; ?>

<section class="box">
    <h2>Login</h2>

    <form action="../auth/processa_login.php" method="POST">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>

    <p><a href="cadastro.php">Criar conta</a></p>
</section>

<?php include "../includes/footer.php"; ?>
