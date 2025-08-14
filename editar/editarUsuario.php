<!-- HEADER -->
<?php require("../servidor/header.php"); ?>
<!-- Requer que o Adm esteja logado -->
<?php require("../servidor/logado.php");

require_once('../servidor/connect.php');
extract($_GET);
// somente o ususario ou adms de nivel 2 ou maior podem entrar
if(isset($_SESSION["codUser"]) && $_SESSION['codUser'] != $id) {
    $nivelAdmin = $_SESSION['nivel'];
    if ($nivelAdmin < 2) {
        $_SESSION['msg'] = "Acesso restrito a administradores de Nivel 2 ou superior.";
        header("location: ../index.php");
        exit;
    }
}
// dados do usuário
$queryU = "SELECT * FROM `usuario` WHERE `idUsuario` = '$id'";
$resultU = mysqli_query($con, $queryU);
$u = mysqli_fetch_array($resultU);
?>


<!-- CONTEÚDO -->
<main>
    <div class="cont-left">
        <div class="imagem">

        </div>
    </div>

    <div class="cont-rigth">
        <div class="containerCadastro">
            <form action="../editar/act/editarUsuario.act.php" method="post" id="cadastroAdm" enctype="multipart/form-data">
                <input type="hidden" name="id" value=<?php echo $id ?>>
                <input type="hidden" name="pag" value="<?php echo $pag ?>">
                <h2>Editar Conta</h2>

                <div class="parte open">
                    <!-- Dados do Usuario -->
                    <div class="dados">
                        <h1>Dados do Administrador</h1>
                        <div>
                            <!-- Nome -->
                            <label for="nomeUser">Nome:</label>
                            <input type="text" id="nomeUser" name="nomeUser" placeholder="Digite o nome completo" value="<?php echo $u['nomeUser'] ?>" required>

                        </div>

                        <div>
                            <!-- Email -->
                            <label for="emailUser">E-mail:</label>
                            <input type="email" id="emailUser" name="emailUser" placeholder="E-mail" value="<?php echo $u['emailUser'] ?>" required>

                        </div>

                        <div>
                                <!-- Senha -->
                                <label for="senhaUser">Senha:</label>
                                <input type="password" id="senhaUser" name="senhaUser" placeholder="Altere a senha">
                                
                        </div>

                        <div>
                            <!-- Data de Nascimento -->
                            <label for="dataNascUser">Data de Nascimento:</label>
                            <input type="date" id="dataNascUser" name="dataNascUser" value=<?php echo $u['dataNascUser'] ?> required>

                        </div>

                        <div>
                            <!-- CPF -->
                            <label for="cpfUser">CPF:</label>
                            <input type="text" class="cpf" id="cpfUser" name="cpfUser" placeholder="Digite o CPF" value=<?php echo $u['cpfUser'] ?> required>
                        </div>

                        <div>
                            <!-- Telefone para Contato -->
                            <label for="telUser">Telefone para Contato:</label>
                            <input type="text" class="tel" id="telUser" name="telUser" placeholder="(00) 00000-0000" value="<?php echo $u['telUser'] ?>" required>
                        </div>
                </div>

                <button type="submit" class="btnParte">Editar</button>
        </div>
        </form>
    </div>
    </div>
</main>

<!-- FOOTER -->
<?php require("../servidor/footer.php"); ?>