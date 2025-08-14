<!-- HEADER -->
<?php require("../servidor/header.php"); ?>

<!-- Requer que o Adm esteja logado -->
<?php require("../servidor/admLogado.php");

extract($_GET);

// pagando os dados do BD
require("../servidor/connect.php");
$queryA = mysqli_query($con, "SELECT * FROM `administrador` WHERE `idAdm` = '$id'");
$a = mysqli_fetch_assoc($queryA);

// erifica se as informações do ADM existem para prosseguir
if ($a) {
    // endereço
    $queryE = mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = '$a[idEndereco]'");
    $e = mysqli_fetch_assoc($queryE);
} else {
    $_SESSION['msg'] = "Administrador não encontrado no banco de dados";
    header("location: ../index.php");
    exit;
}
// verifica se o ADM foi aprovado
if ($a['ativoAdm'] < 1) {
    $_SESSION['msg'] = "Administrador ainda em analize.";
    // volta uma página
    $voltar = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';
    header("Location: $voltar");
    exit;
}

// -- somente adms de nivel 3 ou maior podem entrar, aelm do dono da conta -- //
$nivelAdmin = $_SESSION['nivel'];
if (isset($_SESSION['codAdm']) && ($_SESSION['codAdm'] != $a['idAdm'])) {
    if ($nivelAdmin < 3) {
        $_SESSION['msg'] = "Acesso restrito a administradores de Nivel 3.";
        header("location: ../index.php");
        exit;
    }
}
?>

<!-- CONTEÚDO -->
<main>
    <div class="cont-left">
        <div class="imagem">

        </div>
    </div>

    <div class="cont-rigth">
        <div class="containerCadastro">
            <form action="../editar/act/editarAdm.act.php" method="post" id="cadastroAdm" enctype="multipart/form-data">
                <input type="hidden" name="id" value=<?php echo $id ?>>
                <input type="hidden" name="pag" value="<?php echo $pag ?>">
                <h2>Editar Conta</h2>

                <div class="parte open">
                    <!-- Dados do Usuario -->
                    <div class="dados">
                        <h1>Dados do Administrador</h1>
                        <div>
                            <!-- Nome -->
                            <label for="nomeDesap">Nome:</label>
                            <input type="text" id="nomeAdm" name="nomeAdm" placeholder="Digite o nome completo" value="<?php echo $a['nomeAdm'] ?>" required>

                        </div>

                        <div>
                            <!-- Email -->
                            <label for="emailAdm">E-mail:</label>
                            <input type="email" id="emailAdm" name="emailAdm" placeholder="E-mail" value="<?php echo $a['emailAdm'] ?>" required>

                        </div>

                        <div>
                                <!-- Senha -->
                                <label for="senhaAdm">Senha:</label>
                                <input type="password" id="senhaAdm" name="senhaAdm" placeholder="Altere a senha">
                                
                        </div>
                        
                        <div>
                            <!-- Data de Nascimento -->
                            <label for="dataNascAdm">Data de Nascimento:</label>
                            <input type="date" id="dataNascAdm" name="dataAdm" value=<?php echo $a['dataNascAdm'] ?> required>

                        </div>

                        <div>
                            <!-- CPF -->
                            <label for="cpfAdm">CPF:</label>
                            <input type="text" class="cpf" id="cpfAdm" name="cpfAdm" placeholder="Digite o CPF" value="<?php echo $a['cpfAdm'] ?>" required>
                        </div>

                        <div>
                            <!-- Telefone para Contato -->
                            <label for="telADm">Telefone para Contato:</label>
                            <input type="text" class="tel" id="telAdm" name="telAdm" placeholder="(00) 00000-0000" value="<?php echo $a['telAdm'] ?>" required>
                        </div>


                        <h1>Endereço</h1>

                        <div>
                            <!-- CEP -->
                            <label for="cep">CEP <p class="import">*</p>:</label>
                            <input type="text" class="cep" id="cep" name="cep" placeholder="Digite o cep" value="<?php echo "$e[cep]"; ?>" required>

                        </div>

                        <div>
                            <!-- Rua -->
                            <label for="rua">Rua:</label>
                            <input type="text" id="rua" name="rua" placeholder="Digite a rua" value="<?php echo "$e[rua]"; ?>" required>


                        </div>

                        <div>
                            <!-- bairro -->
                            <label for="bairro">Bairro:</label>
                            <input type="text" id="bairro" name="bairro" placeholder="Digite o bairro" value="<?php echo "$e[bairro]"; ?>" required>

                        </div>

                        <div>
                            <!-- cidade -->
                            <label for="cidade">Cidade:</label>
                            <input type="text" id="cidade" name="cidade" placeholder="Digite a cidade" value="<?php echo "$e[cidade]"; ?>" required>

                        </div>

                        <div class="endereco">
                            <!-- Estado -->
                            <label for="estado">Estado:</label>
                            <select id="estado" name="estado" required>
                                <option value="">Selecione um estado</option>
                                <option value="AC" <?php if ($e['estado'] == 'AC') echo 'selected'; ?>>Acre</option>
                                <option value="AL" <?php if ($e['estado'] == 'AL') echo 'selected'; ?>>Alagoas</option>
                                <option value="AP" <?php if ($e['estado'] == 'AP') echo 'selected'; ?>>Amapá</option>
                                <option value="AM" <?php if ($e['estado'] == 'AM') echo 'selected'; ?>>Amazonas</option>
                                <option value="BA" <?php if ($e['estado'] == 'BA') echo 'selected'; ?>>Bahia</option>
                                <option value="CE" <?php if ($e['estado'] == 'CE') echo 'selected'; ?>>Ceará</option>
                                <option value="DF" <?php if ($e['estado'] == 'DF') echo 'selected'; ?>>Distrito Federal</option>
                                <option value="ES" <?php if ($e['estado'] == 'ES') echo 'selected'; ?>>Espírito Santo</option>
                                <option value="GO" <?php if ($e['estado'] == 'GO') echo 'selected'; ?>>Goiás</option>
                                <option value="MA" <?php if ($e['estado'] == 'MA') echo 'selected'; ?>>Maranhão</option>
                                <option value="MT" <?php if ($e['estado'] == 'MT') echo 'selected'; ?>>Mato Grosso</option>
                                <option value="MS" <?php if ($e['estado'] == 'MS') echo 'selected'; ?>>Mato Grosso do Sul</option>
                                <option value="MG" <?php if ($e['estado'] == 'MG') echo 'selected'; ?>>Minas Gerais</option>
                                <option value="PA" <?php if ($e['estado'] == 'PA') echo 'selected'; ?>>Pará</option>
                                <option value="PB" <?php if ($e['estado'] == 'PB') echo 'selected'; ?>>Paraíba</option>
                                <option value="PR" <?php if ($e['estado'] == 'PR') echo 'selected'; ?>>Paraná</option>
                                <option value="PE" <?php if ($e['estado'] == 'PE') echo 'selected'; ?>>Pernambuco</option>
                                <option value="PI" <?php if ($e['estado'] == 'PI') echo 'selected'; ?>>Piauí</option>
                                <option value="RJ" <?php if ($e['estado'] == 'RJ') echo 'selected'; ?>>Rio de Janeiro</option>
                                <option value="RN" <?php if ($e['estado'] == 'RN') echo 'selected'; ?>>Rio Grande do Norte</option>
                                <option value="RS" <?php if ($e['estado'] == 'RS') echo 'selected'; ?>>Rio Grande do Sul</option>
                                <option value="RO" <?php if ($e['estado'] == 'RO') echo 'selected'; ?>>Rondônia</option>
                                <option value="RR" <?php if ($e['estado'] == 'RR') echo 'selected'; ?>>Roraima</option>
                                <option value="SC" <?php if ($e['estado'] == 'SC') echo 'selected'; ?>>Santa Catarina</option>
                                <option value="SP" <?php if ($e['estado'] == 'SP') echo 'selected'; ?>>São Paulo</option>
                                <option value="SE" <?php if ($e['estado'] == 'SE') echo 'selected'; ?>>Sergipe</option>
                                <option value="TO" <?php if ($e['estado'] == 'TO') echo 'selected'; ?>>Tocantins</option>
                            </select>
                        </div>

                        <div class="endereco">
                            <!-- Rua -->
                            <label for="num">Número:</label>
                            <input type="text" id="num" name="num" placeholder="Digite o número" value="<?php echo "$e[numero]"; ?>" required>

                        </div>

                        <div class="endereco">
                            <!-- Rua -->
                            <label for="numApt">Número Apt:</label>
                            <input type="text" id="numApt" name="numApt" placeholder="Digite o numéro do apmt" value="<?php if ($e['numApartamento'] != 0) echo "$e[numApartamento]"; ?>">

                        </div>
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