<?php include "../includes/header.php"; ?>

<section class="box">
    <h2>Cadastro</h2>

    <form action="../auth/processa_cadastro.php" method="POST">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Cadastrar</button>
    </form>
</section>

<?php include "../includes/footer.php"; ?>
