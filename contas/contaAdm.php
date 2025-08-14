<!-- HEADER -->
<?php require("../servidor/header.php");

require_once("../servidor/admLogado.php");
require_once("../servidor/functions.php");

@session_start();
require('../servidor/connect.php');

// Buscando o ADM no banco de dados
$query = mysqli_query($con, "SELECT * FROM `administrador` WHERE `idAdm` = $_SESSION[codAdm]");
if (mysqli_num_rows($query) == 0) {
    header('location:../servidor/logout.php');
}
$adm = mysqli_fetch_assoc($query);

// Buscando o endereço do ADM no banco de dados
$queryE = mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = $adm[idEndereco]");
$endereco = mysqli_fetch_assoc($queryE);
?>

<!-- CONTEÚDO -->
<main>

    <!-- sair -->
    <div id="confirmBox" class="hidden">
        <div class="confirm-content">
            <div>
                <h2 class="logo"></h2>
            </div>
            <p id="msng"></p>
            <div>
                <button onclick="confirmYes()">Sim</button>
                <button onclick="confirmNo()">Não</button>
            </div>
        </div>
    </div>

    <!-- Alerta se a conta está em analise -->
    <?php
    if (!isset($_SESSION['ativo']) || $_SESSION['ativo'] != 1) {
        echo "<p id='alerta'>";
        echo "Sua conta ainda está em analise como Administrador.";
        echo "</p>";
    }
    ?>

    <div class="content-left">

        <h1>ADMINISTRADOR</h1>
        <div id="infoAdm">
            <!-- Nome -->
            <div>
                <h1>Nome:</h1>
                <p> <?php echo $adm['nomeAdm']; ?> </p>
            </div>

            <!-- Email -->
            <div>
                <h1>Email:</h1>
                <p> <?php echo $adm['emailAdm']; ?> </p>
            </div>

            <!-- Id Nivel ADM -->
            <div>
                <h1>Sistema:</h1>
                <p> <?php echo "<strong> ID:</strong>" . " " . $adm['idAdm']; ?> </p>
                <p> <?php echo "<strong> Nível:</strong>" . " " . $adm['nivelAdm']; ?> </p>
            </div>

            <!-- Telefone -->
            <div>
                <h1>Telefone:</h1>
                <p> <?php echo $adm['telAdm']; ?> </p>
            </div>

            <!-- CPF -->
            <div>
                <h1>CPF:</h1>
                <p> <?php echo $adm['cpfAdm']; ?> </p>
            </div>

            <!-- Data de Nascimento -->
            <div>
                <h1>Data de Nascimento:</h1>
                <p> <?php echo $adm['dataNascAdm']; ?> </p>
            </div>

            <!-- Endereço -->
            <div>
                <h1>Endereço:</h1>
                <?php
                if ($endereco['numApartamento'] == 0) {
                    echo  "<p> $endereco[rua], $endereco[numero] $endereco[bairro]; </p>";
                } else {
                    echo  "<p> $endereco[rua], $endereco[numero], apto $endereco[numApartamento] $endereco[bairro]; </p>";
                }
                ?>
                <p> <?php echo $endereco['cep'] . " " . $endereco['cidade'] . "-" . $endereco['estado'] ?> </p>
            </div>

        </div>

        <div id="btns">
            <a href="../editar/editarAdm.php?pag=conta&id=<?php echo $adm['idAdm']; ?>"> Editar </a>
            <?php
            if ($_SESSION['nivel'] == 3) {
                echo '<a href=../servidor/historicoLogs.php> Logs </a>';
            }
            ?>
            <a href="#" onclick="return confirmTrail('/trail/servidor/logout','sairAdm', '<?php echo $adm['nomeAdm'] ?>',event)">Sair</a>
        </div>

    </div>
    
    <?php if ($_SESSION['nivel'] != 0):?>
    <div class="content-rigth">
        <h1>CADASTROS</h1>
        <div class="content">

            <div class="cadastros">
                <?php
                // pegando os dados dos desaparecidos e do indigentes cadastrados por esse ADM
                $queryD = "SELECT * FROM `desaparecido` WHERE `idAdm` = '$adm[idAdm]' AND `deletado` IS NULL";
                $queryI = "SELECT * FROM `indigente` WHERE `idAdm` = '$adm[idAdm]' AND `deletado` IS NULL";
                $resD = mysqli_query($con, $queryD);
                $resI = mysqli_query($con, $queryI);

                // coloca os cadastros em arreys
                $desaparecidos = [];
                $indigentes = [];

                while ($row = mysqli_fetch_assoc($resD)) {
                    $desaparecidos[] = $row;
                }

                while ($row = mysqli_fetch_assoc($resI)) {
                    $indigentes[] = $row;
                }

                // pegando o numero de cadastros
                $num = mysqli_num_rows($resD) + mysqli_num_rows($resI);
                // apresentando os cards
                for ($ii = 0; $ii <= $num; $ii++) {
                    // desaparecidos
                    if ($ii < count($desaparecidos)) {
                        $d = $desaparecidos[$ii];
                        echo "<div class='card'>";
                        echo "<a href='/trail/pessoas/desaparecido.php?id={$d['idDesaparecido']}'>";
                        echo "<h1><strong>DESAPARECIDO</strong></h1>";
                        echo "<img src='{$d['fotoDesaparecido']}' alt='Foto de {$d['nomeDesap']}'>";
                        echo "<p>{$d['nomeDesap']}</p>";
                        echo "<p><strong>Data de Nascimento:</strong> " . date('d/m/Y', strtotime($d['dataNascDesap'])) . "</p>";
                        echo "<p><strong>Data Desaparecimento:</strong> " . date('d/m/Y', strtotime($d['dataDesaparecimento'])) . "</p>";
                        echo "</a>";
                        controleAdmD($d);
                        echo "</div>";
                    }
                    // indigentes
                    if ($ii < count($indigentes)) {
                        $i = $indigentes[$ii];
                        echo "<div class='card'>";
                        echo "<a href='/trail/pessoas/indigente.php?id={$i['idIndigente']}'>";
                        echo "<h1><strong>INDIGENTE</strong></h1>";
                        echo "<img src='{$i['fotoIndigente']}' alt='Foto do Indigente'>";
                        echo "<p>{$i['localAtual']}</p>";
                        echo "<p><strong>Data Encontrado:</strong> " . date('d/m/Y', strtotime($i['dataEncontrado'])) . "</p>";
                        echo "<p><strong>Idade Aparente:</strong> {$i['idadeAparente']}</p>";
                        echo "</a>";
                        controleAdmI($i);
                        echo "</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

</main>

<script>
    function scrollCards(direction) {
        const container = document.getElementById('cadastros');
        const scrollAmount = 220; // distância em pixels

        if (direction === 'left') {
            container.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        } else {
            container.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        }
    }
</script>

<!-- FOOTER -->
<?php require("../servidor/footer.php"); ?>