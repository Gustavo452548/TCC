<?php require("servidor/header.php");

require_once("servidor/connect.php");
// query dos desaparecidos
$queryD = "SELECT * FROM `desaparecido`  WHERE `deletado` IS NULL ORDER BY `dataDesaparecimento` DESC LIMIT 4";
$resD = mysqli_query($con, $queryD);

// query dos indigentes
$queryI = "SELECT * FROM `indigente`  WHERE `deletado` IS NULL  ORDER BY `dataEncontrado` DESC LIMIT 4";
$resI = mysqli_query($con, $queryI);
?>

<main>

    <div class="imagemPrincipal"></div>


    <div id="btns">
        <a href="/trail/menu/informacoes.php" class="flip-link">
            <div class="flip-front">
                <div class="info"></div>
            </div>
            <div class="flip-back">
                <h2>Informações</h2>
                <p>Saiba mais sobre como ajudamos na busca de pessoas desaparecidas.</p>
            </div>
        </a>

        <a href="/trail/menu/trail.php" class="flip-link">
            <div class="flip-front">
                <div class="sobreNos"></div>
            </div>
            <div class="flip-back">
                <h2>Sobre Nós</h2>
                <p>Conheça a missão, visão e valores da Trail.</p>
            </div>
        </a>

        <a href="/trail/menu/ajudadosTrail" class="flip-link">
            <div class="flip-front">
                <div class="ajudadas"></div>
            </div>
            <div class="flip-back">
                <h2>Pessoas Ajudadas</h2>
                <p>Veja histórias de pessoas encontradas com nossa ajuda.</p>
            </div>
        </a>
    </div>

    <div id="recentes">

        <h1>Pessoas Desaparecidas Recentemente</h1>
        <div id="cont-desap">
            <?php
            while ($d = mysqli_fetch_assoc($resD)) {
                $query = mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = $d[idEndereco]");
                $e = mysqli_fetch_assoc($query);

                echo "<div class='card'>";

                echo "<a href='/trail/pessoas/desaparecido.php?id={$d['idDesaparecido']}'>";
                echo "<h1><strong></strong> {$d['nomeDesap']}</h1>";
                echo "<img src='{$d['fotoDesaparecido']}' alt='Foto de {$d['nomeDesap']}'>";
                echo "<p><strong>Data de Nascimento:</strong> " . date('d/m/Y', strtotime($d['dataNascDesap'])) . "</p>";
                echo "<p><strong>Data Desaparecimento:</strong> " . date('d/m/Y', strtotime($d['dataDesaparecimento'])) . "</p>";
                echo "<p><strong>Estado:</strong> {$e['estado']}</p>";
                echo "</a>";

                echo "</div>";
            }
            ?>
        </div>
        <a href="/trail/pesquisar/pesquisarDesaparecido.php"> Saiba Mais </a>

        <h1>Indigentes Encontrados Recentemente</h1>
        <div id="cont-indig">
            <?php
            while ($i = mysqli_fetch_assoc($resI)) {
                $query = mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = $i[idEndereco]");
                $e = mysqli_fetch_assoc($query);

                echo "<div class='card'>";

                echo "<a href='/trail/pessoas/indigente.php?id={$i['idIndigente']}'>";
                echo "<p><strong>Local Atual: </strong> </p>";
                echo "<p>" . $i['localAtual'] . "</p>";
                echo "<img src='{$i['fotoIndigente']}' alt='Foto do Indigente'>";
                echo "<p><strong>Data Encontrado:</strong> " . date('d/m/Y', strtotime($i['dataEncontrado'])) . "</p>";
                echo "<p><strong>Idade Aparente: </strong> " . $i['idadeAparente'] . "</p>";
                echo "<p><strong>Estado:</strong> {$e['estado']}</p>";
                echo "</a>";

                echo "</div>";
            }
            ?>
        </div>
        <a href="/trail/pesquisar/pesquisarIndigente.php"> Saiba Mais </a>
    </div>

</main>

<?php require("servidor/footer.php"); ?>