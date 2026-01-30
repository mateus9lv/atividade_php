<?php
include "../includes/header.php";

if (!isset($_SESSION["logado"])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Painel do Usuário</h2>
<p>Você está logado.</p>

<?php include "../includes/footer.php"; ?>
