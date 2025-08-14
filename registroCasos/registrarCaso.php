<?php require("../servidor/header.php"); ?>
<?php require("../servidor/admLogado.php");

require_once('../servidor/connect.php');
extract($_GET);

//pega os dados de acordo com o tipo
if ($tipo == 'desap') {
    $query = mysqli_query($con, "SELECT * FROM `desaparecido` WHERE `idDesaparecido` = '$id'");
} else {
    $query = mysqli_query($con, "SELECT * FROM `indigente` WHERE `idIndigente` = '$id'");
}
$p = mysqli_fetch_assoc($query);

// verifica se o adm pode acessar essa pag
if (isset($_SESSION['nivel']) && $_SESSION['nivel'] != 3) {
    if (isset($_SESSION['codAdm']) && $_SESSION['codAdm'] != $p['idAdm']) {
        $_SESSION['msg'] = "Acesso restrito a administradores de Nivel 3 ou superior.";
        header("location: ../index.php");
    }
}

// pega os dados das demais tabelas
if ($p) {
    $queryE = mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = '$p[idEndereco]'");
    $e = mysqli_fetch_assoc($queryE);
    $queryA = mysqli_query($con, "SELECT * FROM `aparencia` WHERE `idAparencia` = '$p[idAparencia]'");
    $a = mysqli_fetch_assoc($queryA);
}
?>

<main>

    <div class="cont-left">
        <div class="imagem">

        </div>
    </div>

    <div class="cont-rigth">
         <div class="containerCadastro">
                <form action="../registroCasos/act/registrarCaso.act.php" method="post" id="registrarCaso" enctype="multipart/form-data">
                    <h2>Registrar Caso</h2>

                    <div class="parte open">
                        <!-- Dados do Usuario -->
                        <div class="dados">
                            <!-- dados escondidos -->
                            <input type="hidden" name="idAdm" value="<?php echo $p['idAdm']; ?>">
                            <input type="hidden" name="idEndereco" value="<?php echo $p['idEndereco']; ?>">
                            <input type="hidden" name="tipo" value="<?php if($tipo =='desap'){ echo "desaparecido"; } else { echo "indigente"; } ?>">

                            <h1>Dados do Caso:</h1>
                            <div>
                                <!-- Nome -->
                                <label for="nome">Nome:</label>
                                <input type="text" id="nome" name="nome" placeholder="Digite o nome completo" value="<?php
                                    if($tipo == "desap"){
                                        echo "$p[nomeDesap]";
                                    } else {
                                        echo '';
                                    }
                                ?>" required>
                            </div>
    
                            <!-- Endereço -->
                            <div>
                                <label>Endereço:</label>
                                <?php
                                if ($e['numApartamento'] == 0) {
                                    echo  "<p> $e[rua], $e[numero] $e[bairro]; </p>";
                                } else {
                                    echo  "<p> $e[rua], $e[numero], apto $e[numApartamento] $e[bairro]; </p>";
                                }
                                ?>
                                <p> <?php echo $e['cep'] . " " . $e['cidade'] . "-" . $e['estado'] ?> </p>
                            </div>
    
                            <div>
                                <!-- aparencia -->
                                <input type="hidden" name="aparencia" value="<?php echo $p['idAparencia']; ?>">
                                <label>Aparencia:</label>
                                <?php
                                    echo "<p>
                                    <strong> Gênero: </strong> $a[genero];"." "."  <strong> Altura: </strong> $a[altura]cm;
                                    </p>";
                                    echo "<p>
                                    <strong> Pele: </strong> $a[corPele];"." "."  <strong> Olhos: </strong> $a[corOlhos];
                                    </p>";
                                    echo "<p>
                                    <strong> Cabelo: </strong> $a[tipoCabelo]"." "."  <strong> Cor: </strong> $a[corCabelo];
                                    </p>";
                                ?>
                            </div>
                            <div>
                                <!-- situação -->
                                <label for="situacao">Situação:</label>
                                <select id="situacao" name="situacao" required>
                                    <option value="">Selecione uma situação</option>
                                    <option value="achado_vivo">Achado Vivo</option>
                                    <option value="achado_falecido">Achado Falecido</option>
                                    <?php if($tipo != "desap"):?>
                                    <option value="reconhecido">Reconhecido</option>
                                    <?php endif ?>
                                    <option value="caso_arquivado">Caso Arquivado</option>
                                </select>
                            </div>
    
                            <div>
                                <!-- tipo -->
                                <label>Tipo:</label>
                                <p>  <?php if($tipo =='desap'){ echo"Desaparecido"; } else { echo"Indigente"; }?> </p>
                            </div>
    
                            <div>
                                <!-- id -->
                                <input type="hidden" name="idTipo" value="<?php if($tipo =='desap'){ echo"$p[idDesaparecido]"; } else { echo"$p[idIndigente]"; }?>">
                                <label for="idTipo">ID:</label>
                                <p>  <?php if($tipo =='desap'){ echo"$p[idDesaparecido]"; } else { echo"$p[idIndigente]"; }?> </p>
                            </div>
    
                            <div id="caracUnicas">
                              
                              <label for="descricao">Descrição:</label>
                              <textarea id="descricao" name="descricao" rows="4" placeholder="Descreva o caso"></textarea>
      
                            </div>

                        <div class="btns registrar">
                            <button type="submit" class="btnParte">Cadastrar</button>
                        </div>

                    </div>
                </form>
            </div>
    </div>

</main>

<?php require('../servidor/footer.php') ?>