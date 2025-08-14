<!-- HEADER -->
<?php require("../servidor/header.php"); ?>
<!-- Requer que o usuário esteja logado -->
<?php require("../servidor/logado.php");
require("../servidor/connect.php");

// pegando id do desaparecido
$id = mysqli_escape_string($con, $_GET["id"]);
$queryD =  mysqli_query($con, "SELECT * FROM `desaparecido` WHERE `idDesaparecido` = '$id'");
$d = mysqli_fetch_assoc($queryD);

// pegando os dados do BD
if ($d) {

    // endereço
    $queryE = mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = '$d[idEndereco]'");
    $e = mysqli_fetch_assoc($queryE);

    // aparencia 
    $queryA = mysqli_query($con, "SELECT * FROM `aparencia` WHERE `idAparencia` = '$d[idAparencia]'");
    $a = mysqli_fetch_assoc($queryA);

    $queryAdm = mysqli_query($con, "SELECT * FROM `administrador` WHERE `idAdm` = '$d[idAdm]'");
    $adm = mysqli_fetch_assoc($queryAdm);
} else {
    $_SESSION['msg'] = "Erro ao encontrar o desaparecido no Banco de dados";
    header("location:/trail/pesquisar/pesquisarDesaparecido");
}

?>

<!-- CONTEÚDO -->
<main>

    <div class="content-left">
        <div class="imagem">
            <img src="<?php echo $d['fotoDesaparecido']; ?>" alt="foto de <?php echo $d['nomeDesap']; ?>">
        </div>
    </div>

    <div class="content-rigth">
        <h1>Desaparecid<?php if ($a['genero'] == 'Masculino' || $a['genero'] == "Outro") {
                echo "o";
            } else {
                echo "a";
            }; ?>
        </h1>
        <h2><?php echo $d['nomeDesap']; ?> </h2>

        <div class="info">

            <div>
                <h1>Data Nascimento</h1>
                <p><?php echo $d['dataNascDesap'] ?></p>
            </div>

            <div>
                <h1>Data Desaparecimento</h1>
                <p><?php echo $d['dataDesaparecimento'] ?></p>
            </div>

            <div>
                <h1>Último Local Visto:</h1>
                <p><?php echo $d['ultimoLocal'] ?></p>
            </div>

            <div>
                <h1>CPF</h1>
                <p><?php echo $d['cpfDesaparecido'] ?></p>
            </div>

            <div>
                <h1>RG</h1>
                <p><?php echo $d['rgDesaparecido'] ?></p>
            </div>

            <div>
                <h1>Telefone Contato</h1>
                <p><?php echo $d['telContato'] ?></p>
            </div>

        </div>

        <div class="endereco">
            <h1>Endereço:</h1>
            <?php
            if ($e['numApartamento'] == 0) {
                echo  "<p> $e[rua], $e[numero] $e[bairro]; </p>";
            } else {
                echo  "<p> $e[rua], $e[numero], apto $e[numApartamento] $e[bairro]; </p>";
            }
            ?>
            <p> <?php echo $e['cep'] . " " . $e['cidade'] . "-" . $e['estado'] ?> </p>
        </div>

        <div class="aparencia">
            <div>
                <h1>Gênero</h1>
                <p><?php echo $a['genero'] ?></p>
            </div>

            <div>
                <h1>Cor da Pele</h1>
                <p><?php echo $a['corPele'] ?></p>
            </div>

            <div>
                <h1>Cor dos olhos</h1>
                <p><?php echo $a['corOlhos'] ?></p>
            </div>

            <div>
                <h1>Cor do cabelo </h1>
                <p><?php echo $a['corCabelo'] ?></p>
            </div>

            <div>
                <h1>Tipo cabelo</h1>
                <p><?php echo $a['tipoCabelo'] ?></p>
            </div>

            <div>
                <h1>Altura</h1>
                <p><?php echo $a['altura'] ?></p>
            </div>

        </div>

        <div class="carUnicas">
            <h1>Características Únicas</h1>
            <p><?php echo $a['caracteristicasUnicas'] ?></p>
        </div>

        <?php 
            if (isset($_SESSION['codAdm']) && $_SESSION['codAdm'] != 0){
                echo "<div class=adm>";
                echo "<h1> Administrador Responsável </h1>";
                echo "<p> <strong>Nome:</strong> $adm[nomeAdm] </p>";
                echo "<p> <strong>ID:</strong> $adm[idAdm] </p>";
                echo "</div>";
            }
        ?>

    </div>

</main>

<!-- FOOTER -->
<?php require("../servidor/footer.php"); ?>