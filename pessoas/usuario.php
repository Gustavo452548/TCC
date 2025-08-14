<!-- HEADER -->
<?php require("../servidor/header.php"); ?>
<!-- Requer que o usuário esteja logado -->
<?php require("../servidor/admLogado.php"); 
// somente ads de nivel 2 ou maior podem entrar
$nivelAdmin = $_SESSION['nivel'];
if ($nivelAdmin < 2) {
   $_SESSION['msg'] = "Acesso restrito a administradores de Nivel 2 ou superior.";
   header("location: ../index.php");
   exit;
}
?>

    <!-- CONTEÚDO -->
    <main>

    </main>

<!-- FOOTER -->
<?php require("../servidor/footer.php");?>