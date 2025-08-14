<?php

// ------ função para criar a log do historico ------- //
function registrarLog($con, $idAdm, $acao, $tabelaAfetada, $idRegistro, $antes = null, $depois = null) {
    $ipOrigem = $_SERVER['REMOTE_ADDR'];

    $sql = "INSERT INTO log_acoes 
        (idAdm, acao, tabelaAfetada, idRegistro, antes, depois, ipOrigem) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);

    $stmt->bind_param("ississs", $idAdm, $acao, $tabelaAfetada, $idRegistro, $antes, $depois, $ipOrigem);
    $executado = $stmt->execute();
    $stmt->close();

    return $executado;
}

// ------ função para colocar os btns no card -------- //
function controleAdmD($d){
    echo "<div>";
    echo "<a href='../editar/editarDesaparecido.php?id={$d['idDesaparecido']}'>Editar</a>";
    if ($d['deletado'] != null) {
        echo "<a href=# onclick=\"confirmTrail(
            '/trail/excluir/restaurar.php?tipo=desap&id={$d['idDesaparecido']}',
            'restaurar',
            '$d[nomeDesap],
            event)'\">
            Restaurar</a>";
    } else {
        echo "<a href='#' onclick=\"return confirmTrail(
            '/trail/registroCasos/registrarCaso.php?tipo=desap&id={$d['idDesaparecido']}',
            'excluir',
            '$d[nomeDesap]',
            event)\">
            Excluir</a>";
    }
    echo "</div>";
}
function controleAdmI($i){
    echo "<div>";
    echo "<a href='../editar/editarIdigente.php?id={$i['idIndigente']}'>Editar</a>";
    if ($i['deletado'] != null) {
        echo "<a href=# onclick=\"confirmTrail(
            '/trail/excluir/restaurar.php?tipo=indig&id={$i['idIndigente']}',
            'restaurar',
            'indigente',
            event)'\">
            Restaurar</a>";
    } else {
        echo "<a href='#' onclick=\"return confirmTrail(
            '/trail/registroCasos/registrarCaso.php?tipo=indig&id={$i['idIndigente']}',
            'excluir',
            'indigente',
            event)\">
            Excluir</a>";
    }
    echo "</div>";
}