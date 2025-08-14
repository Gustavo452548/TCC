<?php
require('../../servidor/connect.php');
session_start();

// Coleta e sanitiza os parâmetros
$nome = isset($_GET['nome']) ? mysqli_real_escape_string($con, trim($_GET['nome'])) : '';
$email = isset($_GET['email']) ? mysqli_real_escape_string($con, trim($_GET['email'])) : '';
$idU = $_GET['idU'] ?? '';
$pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$limite = 12;
$offset = ($pagina - 1) * $limite;

// Monta cláusulas WHERE dinamicamente
$filtros = [];

if ($nome != '') {
    $filtros[] = "u.nomeUser LIKE '%$nome%'";
}

if ($email != '') {
    $filtros[] = "u.emailUser LIKE '%$email%'";
}

if ($idU != '') {
    $filtros[] = "u.idUsuario = '$idU'";
}

// verifica se esta ativo
if (isset($_GET['ativo'])) {
    if ($_GET['ativo'] == '1') {
        $filtros[] = "u.ativo= 1";
    } elseif ($_GET['ativo'] == '0') {
        $filtros[] = "u.ativo <= 0";
    }
}

// Monta a cláusula WHERE
$whereSQL = '';
if (count($filtros) > 0) {
    $whereSQL = " WHERE " . implode(" AND ", $filtros);
}

// Consulta para contar total de registros
$sqlTotal = "SELECT COUNT(*) as total FROM usuario u $whereSQL";
$resTotal = mysqli_query($con, $sqlTotal);
$rowTotal = mysqli_fetch_assoc($resTotal);
$totalRegistros = $rowTotal['total'];
$totalPaginas = ceil($totalRegistros / $limite);

// Monta a query SQL com LIMIT e OFFSET
$sql = "
    SELECT u.*
    FROM usuario u
    $whereSQL
    LIMIT $limite OFFSET $offset
";

// Executa a consulta
$res = mysqli_query($con, $sql);

// verifica se há resultados
if (mysqli_num_rows($res) > 0) {

    // Exibe os cards
    echo "<div class='cardsPesquisa'>";
    while ($u = mysqli_fetch_assoc($res)) {
        echo "<div class='card'>";
        if ($u['ativo'] < 0) { echo "<h2> DESATIVADO </h2>"; }
        echo "<a href='/trail/pessoas/usuario.php?id={$u['idUsuario']}'>";
        echo "<p><strong>{$u['nomeUser']}</strong></p><br>";
        echo "<p><strong>ID: </strong> {$u['idUsuario']}</p><br>";
        echo "<p><strong>Email: </strong></p> <p> {$u['emailUser']} </p><br>";
        echo "<p><strong>CPF: </strong> {$u['cpfUser']}</p><br>";
        echo "<p><strong>Tel: </strong> {$u['telUser']}</p><br>";
        echo "</a><br>";
    
        echo "<div>";
        if ($u['ativo'] != 1) {
            echo "<a href='#' onclick=\"confirmTrail(
                '/trail/excluir/restaurar.php?tipo=user&id={$u['idUsuario']}',
                'restaurar',
                '{$u['nomeUser']}',
                event)\">
                Restaurar</a>";
            } else {
            echo "<a href='../editar/editarUsuario.php?id={$u['idUsuario']}&pag=pesq'>Editar</a>";
            echo "<a href='#' onclick=\"return confirmTrail(
                '/trail/excluir/excluir.php?tipo=user&id={$u['idUsuario']}',
                'excluir',
                '{$u['nomeUser']}',
                event)\">
                Excluir</a>";
        }
        echo "</div>";
    
        echo "</div>";
    }
    echo "</div>";
    
    // Botões de paginação (dinâmicos)
    echo "<div class='paginacao'>";
    
    // Mostrar "Primeira página"
    if ($pagina > 3) {
        $filtrosGet = $_GET;
        $filtrosGet['pagina'] = 1;
        $queryString = http_build_query($filtrosGet);
        echo "<a href='?{$queryString}'>1</a>";
        if ($pagina > 4) {
            echo "<span>...</span>";
        }
    }
    
    // Janela dinâmica: de $pagina -2 até $pagina +2
    $start = max(1, $pagina - 2);
    $end = min($totalPaginas, $pagina + 2);
    
    for ($i = $start; $i <= $end; $i++) {
        $filtrosGet = $_GET;
        $filtrosGet['pagina'] = $i;
        $queryString = http_build_query($filtrosGet);
    
        $classe = ($i == $pagina) ? 'ativo' : '';
    
        echo "<a href='?{$queryString}' class='$classe'>$i</a>";
    }
    
    // Mostrar "Última página"
    if ($pagina < $totalPaginas - 2) {
        if ($pagina < $totalPaginas - 3) {
            echo "<span>...</span>";
        }
        $filtrosGet = $_GET;
        $filtrosGet['pagina'] = $totalPaginas;
        $queryString = http_build_query($filtrosGet);
        echo "<a href='?{$queryString}'>$totalPaginas</a>";
    }
    
    echo "</div>";
} else {
    echo "<div class=noresults>Sem Resultados</div>";
}
