<?php
require('../../servidor/connect.php');
session_start();

$nome = isset($_GET['nome']) ? mysqli_real_escape_string($con, trim($_GET['nome'])) : '';
$email = isset($_GET['email']) ? mysqli_real_escape_string($con, trim($_GET['email'])) : '';
$idA = isset($_GET['idA']) ? mysqli_real_escape_string($con, trim($_GET['idA'])) : '';
$pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$limite = 12;
$offset = ($pagina - 1) * $limite;

$filtros = [];

// filtros
if ($nome != '') $filtros[] = "a.nomeAdm LIKE '%$nome%'";
if ($email != '') $filtros[] = "a.emailAdm LIKE '%$email%'";
if ($idA != '') $filtros[] = "a.idAdm = '$idA'";

// verifica se esta ativo
if (isset($_GET['ativo'])) {
    if ($_GET['ativo'] == '1') {
        $filtros[] = "a.ativoAdm = 1";
    } elseif ($_GET['ativo'] == '0') {
        $filtros[] = "a.ativoAdm <= 0";
    }
}
// verifica se não é o adm principal
$filtros[] = "a.idAdm != 4";

// === Conta total de registros ===
$sqlCount = "SELECT COUNT(*) as total FROM administrador a";
if (count($filtros) > 0) {
    $sqlCount .= " WHERE " . implode(" AND ", $filtros);
}
$resCount = mysqli_query($con, $sqlCount);
$rowCount = mysqli_fetch_assoc($resCount);
$totalRegistros = $rowCount['total'] ?? 0;
$totalPaginas = ceil($totalRegistros / $limite);

// === Consulta principal ===
$sql = "SELECT a.* FROM administrador a";
if (count($filtros) > 0) {
    $sql .= " WHERE " . implode(" AND ", $filtros);
}
$sql .= " LIMIT $limite OFFSET $offset";

$res = mysqli_query($con, $sql);

if(mysqli_num_rows($res) > 0){

    
    echo "<div class='cardsPesquisa'>";
    while ($a = mysqli_fetch_assoc($res)) {
        echo "<div class='card'>";
        if ($a['ativoAdm'] < 0) { echo "<h2> DESATIVADO </h2>"; }
        if ($a['ativoAdm'] == 0) { echo "<h2> EM ANÁLISE </h2>"; }
        echo "<a href='/trail/pessoas/administrador.php?id={$a['idAdm']}'>";
        echo "<p><strong>{$a['nomeAdm']}</strong></p><br>";
        echo "<p><strong>ID: </strong> {$a['idAdm']} <strong>NÍVEL: </strong> {$a['nivelAdm']}</p><br>";
        echo "<p><strong>Email: </strong></p> <p> {$a['emailAdm']} </p><br>";
        echo "<p><strong>CPF: </strong> {$a['cpfAdm']}</p><br>";
        echo "<p><strong>Tel: </strong> {$a['telAdm']}</p><br>";
        echo "</a><br>";
    
        echo "<div>";

        if ($a['ativoAdm'] == 1) {
            echo "<a href='../editar/editarAdm.php?id={$a['idAdm']}&pag=pesq'>Editar</a>";
            echo "<a href='#' onclick=\"return confirmTrail('/trail/excluir/excluir.php?tipo=adm&id={$a['idAdm']}', 'excluir', '{$a['nomeAdm']}', event)\">Excluir</a>";
        } else if ($a['ativoAdm'] == -1) {
            echo "<a href='#' onclick=\"confirmTrail('/trail/excluir/restaurar.php?tipo=adm&id={$a['idAdm']}', 'restaurar', '{$a['nomeAdm']}', event)\">Restaurar</a>";
        }
        echo "</div>";
        echo "</div>";
    }
    echo "</div>";
    // === Paginação ===
    echo "<div class='paginacao'>";
    if ($pagina > 3) {
        $filtros = $_GET;
        $filtros['pagina'] = 1;
        $queryString = http_build_query($filtros);
        echo "<a href='?{$queryString}'>1</a>";
        if ($pagina > 4) echo "<span>...</span>";
    }
    
    $start = max(1, $pagina - 2);
    $end = min($totalPaginas, $pagina + 2);
    
    for ($i = $start; $i <= $end; $i++) {
        $filtros = $_GET;
        $filtros['pagina'] = $i;
        $queryString = http_build_query($filtros);
        $classe = ($i == $pagina) ? 'ativo' : '';
        echo "<a href='?{$queryString}' class='$classe'>$i</a>";
    }
    
    if ($pagina < $totalPaginas - 2) {
        if ($pagina < $totalPaginas - 3) echo "<span>...</span>";
        $filtros = $_GET;
        $filtros['pagina'] = $totalPaginas;
        $queryString = http_build_query($filtros);
        echo "<a href='?{$queryString}'>$totalPaginas</a>";
    }
    echo "</div>";
} else {
    echo "<div class=noresults>Sem Resultados</div>";
}

?>
