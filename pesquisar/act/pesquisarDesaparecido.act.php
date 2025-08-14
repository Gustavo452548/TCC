<?php
require('../../servidor/connect.php');
session_start();

// Coleta e sanitiza os parâmetros
$texto = isset($_GET['texto']) ? mysqli_real_escape_string($con, trim($_GET['texto'])) : '';

$estado = isset($_GET['estado']) ? mysqli_real_escape_string($con, trim($_GET['estado'])) : '';
$cidade = isset($_GET['cidade']) ? mysqli_real_escape_string($con, trim($_GET['cidade'])) : '';
$bairro = isset($_GET['bairro']) ? mysqli_real_escape_string($con, trim($_GET['bairro'])) : '';
$rua = isset($_GET['rua']) ? mysqli_real_escape_string($con, trim($_GET['rua'])) : '';

$idd = $_GET['idd'] ?? '';
$mediaIdade = $_GET['mediaIdade'] ?? '';
$altura = $_GET['altura'] ?? '';
$corPele = $_GET['corPele'] ?? '';
$corOlhos = $_GET['corOlhos'] ?? '';
$corCabelo = $_GET['corCabelo'] ?? '';
$tipoCabelo = $_GET['tipoCabelo'] ?? '';
$genero = $_GET['genero'] ?? '';

$tempo = $_GET['tempo'] ?? '';

$historico = isset($_GET['historico']) && $_GET['historico'] == 1;
$pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$limite = 12;
$offset = ($pagina - 1) * $limite;

// Monta cláusulas WHERE dinamicamente
// arrey com os filtros
$filtros = [];

// filtro do nome
if ($texto != '') {
    $filtros[] = "d.nomeDesap LIKE '%$texto%'";
}

// filtro ID
if ($idd != '') {
    $filtros[] = "d.idDesaparecido = '$idd'";
}

// filtro do estado
if ($estado != '') {
    $filtros[] = "e.estado = '$estado'";
}

// filtro do bairro
if ($bairro != '') {
    $filtros[] = "e.bairro LIKE '%$bairro%'";
}

// filtro do cidade
if ($cidade != '') {
    $filtros[] = "e.cidade LIKE '%$cidade%'";
}

// filtro do rua
if ($rua != '') {
    $filtros[] = "e.rua LIKE '%$rua%'";
}

// filtro do tempo desaparecido
if ($tempo != '') {
    $hoje = date('Y-m-d');
    switch ($tempo) {
        case 'esse_mes':
            $primeiroDia = date('Y-m-01');
            $filtros[] = "d.dataDesaparecimento BETWEEN '$primeiroDia' AND '$hoje'";
            break;
        case 'menos_6_meses':
            $dataLimite = date('Y-m-d', strtotime('-6 months'));
            $filtros[] = "d.dataDesaparecimento >= '$dataLimite'";
            break;
        case 'mais_6_meses':
            $dataLimite = date('Y-m-d', strtotime('-6 months'));
            $filtros[] = "d.dataDesaparecimento < '$dataLimite'";
            break;
        case '1_ano':
            $dataLimite = date('Y-m-d', strtotime('-1 year'));
            $filtros[] = "d.dataDesaparecimento < '$dataLimite'";
            break;
        case 'mais_2_anos':
            $dataLimite = date('Y-m-d', strtotime('-2 years'));
            $filtros[] = "d.dataDesaparecimento < '$dataLimite'";
            break;
        case 'mais_5_anos':
            $dataLimite = date('Y-m-d', strtotime('-5 years'));
            $filtros[] = "d.dataDesaparecimento < '$dataLimite'";
            break;
        case 'mais_10_anos':
            $dataLimite = date('Y-m-d', strtotime('-10 years'));
            $filtros[] = "d.dataDesaparecimento < '$dataLimite'";
            break;
    }
}


// filtro da media de idade
if ($mediaIdade != '') {
    switch ($mediaIdade) {
        case '0-7':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) BETWEEN 0 AND 7";
            break;
        case '8-12':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) BETWEEN 8 AND 12";
            break;
        case '13-16':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) BETWEEN 13 AND 16";
            break;
        case '17-18':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) BETWEEN 17 AND 18";
            break;
        case '19-25':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) BETWEEN 19 AND 25";
            break;
        case '26-35':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) BETWEEN 26 AND 35";
            break;
        case '36-55':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) BETWEEN 36 AND 55";
            break;
        case '56-60':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) BETWEEN 56 AND 60";
            break;
        case '60+':
            $filtros[] = "TIMESTAMPDIFF(YEAR, d.dataNascDesap, CURDATE()) >= 60";
            break;
    }
}

// filtro da altura
if ($altura != '') {
    switch ($altura) {
        case '-1m':
            $filtros[] = "a.altura < 1.00";
            break;
        case '1m-1.20m':
            $filtros[] = "a.altura BETWEEN 1.00 AND 1.20";
            break;
        case '1.21m-1.40m':
            $filtros[] = "a.altura BETWEEN 1.21 AND 1.40";
            break;
        case '1.41m-1.60m':
            $filtros[] = "a.altura BETWEEN 1.41 AND 1.60";
            break;
        case '1.61m-1.70m':
            $filtros[] = "a.altura BETWEEN 1.61 AND 1.70";
            break;
        case '1.71m-1.80m':
            $filtros[] = "a.altura BETWEEN 1.71 AND 1.80";
            break;
        case '1.81m-1.90m':
            $filtros[] = "a.altura BETWEEN 1.81 AND 1.90";
            break;
        case '1.91m-2m':
            $filtros[] = "a.altura BETWEEN 1.91 AND 2.00";
            break;
        case '+2m':
            $filtros[] = "a.altura > 2";
            break;
    }
}

// filtros Aparencia 
if ($genero != '') {
    $filtros[] = "a.genero = '$genero'";
}

if ($corOlhos != '') {
    $filtros[] = "a.corOlhos = '$corOlhos'";
}

if ($corPele != '') {
    $filtros[] = "a.corPele = '$corPele'";
}

if ($corCabelo != '') {
    $filtros[] = "a.corCabelo = '$corCabelo'";
}

if ($tipoCabelo != '') {
    $filtros[] = "a.tipoCabelo = '$tipoCabelo'";
}


// ----- histórico ------- //
if ($historico) {
    $filtros[] = "d.deletado IS NOT NULL"; // Mostrar os históricos
} else {
    $filtros[] = "d.deletado IS NULL"; // Mostrar ativos
}

// ---- Monta a query SQL ---- //
$sql = "
    SELECT d.*, e.cidade, e.estado
    FROM desaparecido d
    JOIN endereco e ON d.idEndereco = e.idEndereco
    JOIN aparencia a ON d.idAparencia = a.idAparencia
";

if (count($filtros) > 0) {
    $sql .= " WHERE  " . implode(" AND ", $filtros);
}

$sql .= " ORDER BY d.dataDesaparecimento DESC LIMIT $offset, $limite";

// Executa a consulta
$res = mysqli_query($con, $sql);

if (mysqli_num_rows($res) > 0) {

    // --- Exibe os cards --- //
    echo "<div class='cardsPesquisa'>";
    while ($d = mysqli_fetch_assoc($res)) {
        echo "<div class='card'>";

        if($d['deletado'] != null) {
            $query = mysqli_query($con, "SELECT * FROM `registro_casos` WHERE `idTipo` = '$d[idDesaparecido]'");
            $r = mysqli_fetch_assoc($query);
            switch($r['situacao']){
                case "achado_vivo":
                    echo "<h2> Achado vivo </h2>";
                    break;
                case "achado_falecido":
                    echo "<h2> Achado Falecido </h2>";
                    break;
                case "caso_arquivado":
                    echo "<h2> Caso Arquivado </h2>";
                    break;
                case "reconhecido":
                    echo "<h2> Reconhecido </h2>";
                    break;
            }
        }

        echo "<a href='/trail/pessoas/desaparecido.php?id={$d['idDesaparecido']}'>";
        echo "<h1><strong></strong> {$d['nomeDesap']}</h1>";
        echo "<img src='{$d['fotoDesaparecido']}' alt='Foto de {$d['nomeDesap']}'>";
        echo "<p><strong>Data de Nascimento:</strong> " . date('d/m/Y', strtotime($d['dataNascDesap'])) . "</p>";
        echo "<p><strong>Data de Desaparecimento:</strong> " . date('d/m/Y', strtotime($d['dataDesaparecimento'])) . "</p>";
        echo "<p><strong>Estado:</strong> {$d['estado']}</p>";
        echo "</a>";

        // caso tenha um adm com permissão para editar
        if (
            isset($_SESSION["ativo"]) && $_SESSION["ativo"] == 1
            && isset($_SESSION["nivel"]) && $_SESSION["nivel"] >= 2
        ) {
            controleAdm($d);
        } else if (isset($_SESSION["codAdm"]) && $_SESSION["codAdm"] == $d["idAdm"]) {
            controleAdm($d);
        }

        echo "</div>";
    }
    echo "</div>";

    $sqlCount = "SELECT COUNT(idDesaparecido) as total FROM desaparecido";
    $resCount = mysqli_query($con, $sqlCount);
    $rowCount = mysqli_fetch_assoc($resCount);
    $totalRegistros = $rowCount['total'] ?? 0;
    $totalPaginas = ceil($totalRegistros / $limite);

    echo "<div class='paginacao'>";

    // Exibe link para primeira página, se estiver longe do início
    if ($pagina > 3) {
        echo "<a href='?pagina=1" .
            "&texto=" . urlencode($texto) .
            "&estado=" . urlencode($estado) .
            "&tempo=" . urlencode($tempo) .
            "&idd=" . urlencode($idd) .
            "&rua=" . urlencode($rua) .
            "&cidade=" . urlencode($cidade) .
            "&bairro=" . urlencode($bairro) .
            "&altura=" . urlencode($altura) .
            "&mediaIdade=" . urlencode($mediaIdade) .
            "&genero=" . urlencode($genero) .
            "&corPele=" . urlencode($corPele) .
            "&corOlhos=" . urlencode($corOlhos) .
            "&corCabelo=" . urlencode($corCabelo) .
            "&tipoCabelo=" . urlencode($tipoCabelo) . "'>1</a>";

        if ($pagina > 4) {
            echo "<span>...</span>";
        }
    }

    // Define o range de páginas que vai exibir ao redor da página atual
    $start = max(1, $pagina - 2);
    $end = min($totalPaginas, $pagina + 2);

    for ($i = $start; $i <= $end; $i++) {
        $classe = ($i == $pagina) ? "class='ativo'" : '';
        echo "<a href='?pagina=$i" .
            "&texto=" . urlencode($texto) .
            "&estado=" . urlencode($estado) .
            "&tempo=" . urlencode($tempo) .
            "&idd=" . urlencode($idd) .
            "&rua=" . urlencode($rua) .
            "&cidade=" . urlencode($cidade) .
            "&bairro=" . urlencode($bairro) .
            "&altura=" . urlencode($altura) .
            "&mediaIdade=" . urlencode($mediaIdade) .
            "&genero=" . urlencode($genero) .
            "&corPele=" . urlencode($corPele) .
            "&corOlhos=" . urlencode($corOlhos) .
            "&corCabelo=" . urlencode($corCabelo) .
            "&tipoCabelo=" . urlencode($tipoCabelo) . "' $classe>$i</a>";
    }

    // Exibe link para última página, se estiver longe do fim
    if ($pagina < $totalPaginas - 2) {
        if ($pagina < $totalPaginas - 3) {
            echo "<span>...</span>";
        }
        echo "<a href='?pagina=$totalPaginas" .
            "&texto=" . urlencode($texto) .
            "&estado=" . urlencode($estado) .
            "&tempo=" . urlencode($tempo) .
            "&idd=" . urlencode($idd) .
            "&rua=" . urlencode($rua) .
            "&cidade=" . urlencode($cidade) .
            "&bairro=" . urlencode($bairro) .
            "&altura=" . urlencode($altura) .
            "&mediaIdade=" . urlencode($mediaIdade) .
            "&genero=" . urlencode($genero) .
            "&corPele=" . urlencode($corPele) .
            "&corOlhos=" . urlencode($corOlhos) .
            "&corCabelo=" . urlencode($corCabelo) .
            "&tipoCabelo=" . urlencode($tipoCabelo) . "'>$totalPaginas</a>";
    }

    echo "</div>";
} else {
    echo "<div class=noresults>Sem Resultados</div>";
}

// caso seja um adm com permissão para editar
function controleAdm($d)
{
    $nomeDesap = addslashes($d['nomeDesap']);

    echo "<div>";
    if ($d['deletado'] != null) {

        echo "<a href='#' onclick=\"return confirmTrail(
            '/trail/excluir/restaurar.php?tipo=desap&id={$d['idDesaparecido']}',
            'restaurar',
            '{$nomeDesap}',
            event)\"
            >Restaurar</a>";
    } else {
        echo "<a href='../editar/editarDesaparecido.php?id={$d['idDesaparecido']}'>Editar</a>";
        echo "<a href='#' onclick=\"return confirmTrail(
            '/trail/registroCasos/registrarCaso.php?tipo=desap&id={$d['idDesaparecido']}',
            'excluir',
            '{$nomeDesap}',
            event)\">
            Excluir</a>";
    }
    echo "</div>";
}
