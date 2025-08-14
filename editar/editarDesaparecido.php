<!-- HEADER -->
<?php require("../servidor/header.php"); ?>
<!-- Requer que o Adm esteja logado -->
<?php require("../servidor/admLogado.php");

require("../servidor/connect.php");

extract($_GET);
@session_start();

//pega os dados do Desaparecido
$query = "SELECT * FROM `desaparecido` WHERE `idDesaparecido` = $id";
$result = mysqli_query($con, $query);
if (mysqli_num_rows($result) == 1) {
    // --- ASSOCIANDO COM AS TABELAS DO BANCO DE DADOS --- //
    //desaparecido
    $d = mysqli_fetch_assoc($result);
    //endereço
    $queryE = mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = '$d[idEndereco]'");
    $e = mysqli_fetch_assoc($queryE);
    //aparencia
    $queryA = mysqli_query($con, "SELECT * FROM `aparencia` WHERE `idAparencia` = '$d[idAparencia]'");
    $a = mysqli_fetch_assoc($queryA);
} else {
    $_SESSION['msg'] = "Desaparecido Não encontrado no banco de dados!!";
    header("location: ../index.php");
    exit;
}

// somente adms de nivel 2 ou maior podem editar
if (isset($_SESSION["ativo"]) && $_SESSION["ativo"] == 1) {
    // virifica se o nivel do adm é alto o suficiente para editar
    $nivelAdmin = $_SESSION['nivel'];

    if ($d["idAdm"] != $_SESSION["codAdm"]) {
        if ($nivelAdmin < 2) {
            $_SESSION['msg'] = "Acesso restrito a administradores de Nivel 3 ou superior.";
            header("location: ../index.php");
            exit;
        }
    }
} else {
    $_SESSION['msg'] = "Acesso restrito a administradores de Nivel 3 ou superior.";
    header("location: ../index.php");
    exit;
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
            <form action="../editar/act/editarDesaparecido.act.php" method="post" id="cadastroDesaparecido" enctype="multipart/form-data">
                <h2>Editar Desaparecido</h2>
                <input type="text" name="id" value="<?php echo "$d[idDesaparecido]"; ?>" hidden>

                <div class="parte open">
                    <!-- Dados do Usuario -->
                    <div class="dados">
                        <h1>Dados do Desaparecido</h1>
                        <div>
                            <!-- Nome -->
                            <label for="nomeDesap">Nome:</label>
                            <input type="text" id="nomeDesap" name="nomeDesap" placeholder="Digite o nome completo" value="<?php echo "$d[nomeDesap]"; ?>" required>

                        </div>

                        <div>
                            <!-- Data de Nascimento -->
                            <label for="dataNascDesap">Data de Nascimento:</label>
                            <input type="date" id="dataNascDesap" name="dataNascDesap" value="<?php echo "$d[dataNascDesap]"; ?>" required>

                        </div>

                        <div>
                            <!-- Data do Desaparecimento -->
                            <label for="dataDesaparecimento">Data do Desaparecimento:</label>
                            <input type="date" id="dataDesaparecimento" name="dataDesaparecimento" value="<?php echo "$d[dataDesaparecimento]"; ?>" required>

                        </div>

                        <div>
                            <!-- ultimo Local Visto -->
                            <label for="ultimoLocal">Último Local Visto:</label>
                            <input type="text" id="ultimoLocal" name="ultimoLocal" placeholder="Rua, num, bairro, estado..." value="<?php echo "$d[ultimoLocal]"; ?>">

                        </div>

                        <div>
                            <!-- RG -->
                            <label for="rgDesaparecido">RG:</label>
                            <input type="text" class="rg" id="rgDesaparecido" name="rgDesaparecido" placeholder="Digite o RG" value="<?php echo "$d[rgDesaparecido]"; ?>" required>

                        </div>

                        <div>
                            <!-- CPF -->
                            <label for="cpfDesaparecido">CPF:</label>
                            <input type="text" class="cpf" id="cpfDesaparecido" name="cpfDesaparecido" placeholder="Digite o CPF" value="<?php echo "$d[cpfDesaparecido]"; ?>" required>

                        </div>

                        <div>
                            <!-- Telefone para Contato -->
                            <label for="telContato">Telefone para Contato:</label>
                            <input type="tel" class="tel" id="telContato" name="telContato" placeholder="(00) 00000-0000" value="<?php echo "$d[telContato]"; ?>" required>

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

                    <button type="button" class="btnParte" onclick="proxParte()">Próximo</button>

                </div>

                <div class="parte">
                    <!-- caracteristicas Usuario -->
                    <div class="caracteristicas">
                        <h1>Características do desaparecido</h1>

                        <!-- Altura -->
                        <label for="altura" id="altura">Altura:</label>
                        <input type="number" id="altura" name="altura" step="0.01" placeholder="Digite a altura em metros" value="<?php echo "$a[altura]"; ?>" required>

                        <div class="radios">
                            <!-- Gênero -->
                            <label>Gênero:</label>
                            <div>
                                <label for="generoMasculino">Masculino</label>
                                <input type="radio" id="generoMasculino" name="genero" value="Masculino" <?php if (isset($a['genero']) && $a['genero'] == 'Masculino') echo 'checked'; ?> required>

                                <label for="generoFeminino">Feminino</label>
                                <input type="radio" id="generoFeminino" name="genero" value="Feminino" <?php if (isset($a['genero']) && $a['genero'] == 'Feminino') echo 'checked'; ?> required>

                                <label for="generoOutro">Outro</label>
                                <input type="radio" id="generoOutro" name="genero" value="Outro" <?php if (isset($a['genero']) && $a['genero'] == 'Outro') echo 'checked'; ?> required>
                            </div>
                        </div>

                        <div class="radios">
                            <!-- Cor da Pele -->
                            <label>Cor da Pele:</label>
                            <div>
                                <label for="corPeleBranca">Branca</label>
                                <input type="radio" id="corPeleBranca" name="corPele" value="Branca" <?php if (isset($a['corPele']) && $a['corPele'] == 'Branca') echo 'checked'; ?> required>

                                <label for="corPeleNegra">Negra</label>
                                <input type="radio" id="corPeleNegra" name="corPele" value="Negra" <?php if (isset($a['corPele']) && $a['corPele'] == 'Negra') echo 'checked'; ?> required>

                                <label for="corPeleParda">Parda</label>
                                <input type="radio" id="corPeleParda" name="corPele" value="Parda" <?php if (isset($a['corPele']) && $a['corPele'] == 'Parda') echo 'checked'; ?> required>

                                <label for="corPeleAmarela">Amarela</label>
                                <input type="radio" id="corPeleAmarela" name="corPele" value="Amarela" <?php if (isset($a['corPele']) && $a['corPele'] == 'Amarela') echo 'checked'; ?> required>

                                <label for="corPeleIndigena">Indígena</label>
                                <input type="radio" id="corPeleIndigena" name="corPele" value="Indígena" <?php if (isset($a['corPele']) && $a['corPele'] == 'Indígena') echo 'checked'; ?> required>
                            </div>
                        </div>

                        <div class="radios">
                            <!-- Cor dos Olhos -->
                            <label>Cor dos Olhos:</label>
                            <div>
                                <label for="corOlhosCastanhos">Castanhos</label>
                                <input type="radio" id="corOlhosCastanhos" name="corOlhos" value="Castanhos" <?php if (isset($a['corOlhos']) && $a['corOlhos'] == 'Castanhos') echo 'checked'; ?> required>

                                <label for="corOlhosAzuis">Azuis</label>
                                <input type="radio" id="corOlhosAzuis" name="corOlhos" value="Azuis" <?php if (isset($a['corOlhos']) && $a['corOlhos'] == 'Azuis') echo 'checked'; ?> required>

                                <label for="corOlhosVerdes">Verdes</label>
                                <input type="radio" id="corOlhosVerdes" name="corOlhos" value="Verdes" <?php if (isset($a['corOlhos']) && $a['corOlhos'] == 'Verdes') echo 'checked'; ?> required>

                                <label for="corOlhosPretos">Pretos</label>
                                <input type="radio" id="corOlhosPretos" name="corOlhos" value="Pretos" <?php if (isset($a['corOlhos']) && $a['corOlhos'] == 'Pretos') echo 'checked'; ?> required>
                            </div>
                        </div>

                        <div class="radios">
                            <!-- Tipo de Cabelo -->
                            <label>Tipo de Cabelo:</label>
                            <div>
                                <label for="tipoCabeloLiso">Liso</label>
                                <input type="radio" id="tipoCabeloLiso" name="tipoCabelo" value="Liso" <?php if (isset($a['tipoCabelo']) && $a['tipoCabelo'] == 'Liso') echo 'checked'; ?> required>

                                <label for="tipoCabeloOndulado">Ondulado</label>
                                <input type="radio" id="tipoCabeloOndulado" name="tipoCabelo" value="Ondulado" <?php if (isset($a['tipoCabelo']) && $a['tipoCabelo'] == 'Ondulado') echo 'checked'; ?> required>

                                <label for="tipoCabeloCrespo">Crespo</label>
                                <input type="radio" id="tipoCabeloCrespo" name="tipoCabelo" value="Crespo" <?php if (isset($a['tipoCabelo']) && $a['tipoCabelo'] == 'Crespo') echo 'checked'; ?> required>

                                <label for="tipoCabeloCareca">Careca</label>
                                <input type="radio" id="tipoCabeloCareca" name="tipoCabelo" value="Careca" <?php if (isset($a['tipoCabelo']) && $a['tipoCabelo'] == 'Careca') echo 'checked'; ?> required>
                            </div>
                        </div>

                        <div class="radios">
                            <!-- Cor do Cabelo -->
                            <label>Cor do Cabelo:</label>
                            <div>
                                <label for="corCabeloPreto">Preto</label>
                                <input type="radio" id="corCabeloPreto" name="corCabelo" value="Preto" <?php if (isset($a['corCabelo']) && $a['corCabelo'] == 'Preto') echo 'checked'; ?> required>

                                <label for="corCabeloCastanho">Castanho</label>
                                <input type="radio" id="corCabeloCastanho" name="corCabelo" value="Castanho" <?php if (isset($a['corCabelo']) && $a['corCabelo'] == 'Castanho') echo 'checked'; ?> required>

                                <label for="corCabeloLoiro">Loiro</label>
                                <input type="radio" id="corCabeloLoiro" name="corCabelo" value="Loiro" <?php if (isset($a['corCabelo']) && $a['corCabelo'] == 'Loiro') echo 'checked'; ?> required>

                                <label for="corCabeloRuivo">Ruivo</label>
                                <input type="radio" id="corCabeloRuivo" name="corCabelo" value="Ruivo" <?php if (isset($a['corCabelo']) && $a['corCabelo'] == 'Ruivo') echo 'checked'; ?> required>

                                <label for="corCabeloGrisalho">Grisalho</label>
                                <input type="radio" id="corCabeloGrisalho" name="corCabelo" value="Grisalho" <?php if (isset($a['corCabelo']) && $a['corCabelo'] == 'Grisalho') echo 'checked'; ?> required>

                                <label for="corCabeloOutro">Outro</label>
                                <input type="radio" id="corCabeloOutro" name="corCabelo" value="Outro" <?php if (isset($a['corCabelo']) && $a['corCabelo'] == 'Outro') echo 'checked'; ?> required>
                            </div>
                        </div>

                    </div>

                    <!-- Características Físicas -->
                    <div class="radios" id="caracUnicas">
                        <label for="caracteristicasUnicas">Características Físicas:</label>
                        <textarea id="caracteristicasUnicas" name="caracteristicasUnicas" rows="4" placeholder="Descreva as características físicas únicas do desaparecido"><?php echo isset($a['caracteristicasUnicas']) ? $a['caracteristicasUnicas'] : ''; ?></textarea>
                    </div>

                    <button type="button" class="btnParte" onclick="voltarParte()">Voltar</button>
                    <button type="button" class="btnParte" onclick="proxParte()">Próximo</button>

                </div>

                <div class="parte">
                    <!-- Foto do Desaparecido -->
                    <div id="imgContent">
                        <div class="img">
                            <img id="previewImagem" src="<?php echo "$d[fotoDesaparecido]" ?>" alt="Pré-visualização da Imagem">
                        </div>
                        <div>
                            <label for="foto">Foto do Desaparecido:</label>
                            <input type="file" id="foto" class="custom-file-label" name="fotoDesaparecido" value="<?php echo "$d[fotoDesaparecido]"; ?>">
                            <input type="hidden" name="fotoAntiga" class="inputImagem" value="<?php echo "$d[fotoDesaparecido]"; ?>" hidden>
                        </div>

                    </div>


                    <!-- Botão -->
                    <button type="button" class="btnParte" onclick="voltarParte()">Voltar</button>
                    <button type="submit" class="btnParte">Editar</button>
                </div>
            </form>
        </div>
    </div>
</main>

<!-- FOOTER -->
<?php require("../servidor/footer.php"); ?>