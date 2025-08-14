<?php

require_once('../../servidor/connect.php');
require_once('../../servidor/functions.php');

@session_start();
extract($_POST);

// variaveis
$destino = "";
$msg = "";

// query
$queryR = "INSERT INTO `registro_casos`
            (`idAdm`, `nome`, `aparencia`, `descricao`, `situacao`, `tipo`, `idTipo`, `idEndereco`, `dataCadastro`)
                 VALUES
            ('$idAdm','$nome','$aparencia', '$descricao', '$situacao', '$tipo', '$idTipo', '$idEndereco', now())";

if (mysqli_query($con, $queryR)) {
    $id =  mysqli_insert_id($con);
    if ($tipo == "desaparecido") {
        registrarLog($con, $_SESSION['codAdm'], 'cadastro', 'registro_caso', $id, "Desaparecido ".$id." Ativo", $situacao);
        $destino = "location:/trail/excluir/excluir.php?tipo=desap&id={$idTipo}'";
    } else {
        registrarLog($con, $_SESSION['codAdm'], 'cadastro', 'registro_caso', $id, "Inativo ".$id." Ativo", $situacao);
        $destino = "location:/trail/excluir/excluir.php?tipo=indig&id={$idTipo}'";
    }
} else {
    $destino = "location:/trail/index.php";
}

header($destino);
$_SESSION['msg'];
