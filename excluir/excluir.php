<?php
session_start();
require('../servidor/connect.php');
require('../servidor/functions.php');

// Obtendo o ID e o tipo
$id_original = $_GET['id']; 
$id = mysqli_real_escape_string($con, $_GET['id']);
$tipo = mysqli_real_escape_string($con, $_GET['tipo']);

$idAdm = $_SESSION['codAdm'];

$destino = '';
$msg = '';

// Deletando de acordo com o tipo
switch ($tipo) {
    // desaparecido
    case 'desap':
        // faz o update para inativar os dados
        $queryD = "UPDATE `desaparecido` SET `deletado` = now() WHERE `idDesaparecido` = '$id'";

        if (mysqli_query($con, $queryD)) {
            // registra no histórico
            registrarLog($con, $idAdm, 'exclusao', 'desaparecido', $id);
            $msg = "Caso Registrado! Informações do Desaparecido " .$id_original. "  inativas no Banco de dados";
        } else {
            $msg = "Falha ao deletar.";
        }

        $destino = "Location: /trail/pesquisar/pesquisarDesaparecido.php";

        break;
    // indigente
    case 'indig':

        // faz o update para inativar os dados
        $queryI = "UPDATE `indigente` SET `deletado` = now() WHERE `idIndigente` = '$id'";

        if (mysqli_query($con, $queryI)) {
            // registra no histórico
            registrarLog($con, $idAdm, 'exclusao', 'indigente', $id);
            $msg = "Caso Registrado! Informações do Indigente " .$id_original. "  inativas no Banco de dados";
        } else {
            $msg = "Falha ao deletar.";
        }

        $destino = "Location: /trail/pesquisar/pesquisarIndigente.php";

        break;
    //usuario
    case 'user':
        // faz o update para inativar os dados
        $queryU = "UPDATE `usuario` SET ativo = -1 WHERE `idUsuario` = '$id'";

        if (mysqli_query($con, $queryU)) {
            // registra no histórico
            registrarLog($con, $idAdm, 'exclusao', 'usuario', $id);
            $msg = "Usuario " . $id . "  desativado no Banco de dados";
        } else {
            $msg = "Falha ao desativar usuario.";
        }
        $destino = "Location: /trail/pesquisar/pesquisarUsuario.php";

        break;
    // administrador
    case 'adm':
        // faz o update para inativar os dados
        $queryA = "UPDATE `administrador` SET ativoAdm = ativoAdm*-1 WHERE `idAdm` = '$id'";

        if (mysqli_query($con, $queryA)) {
            // registra no histórico
            registrarLog($con, $idAdm, 'exclusao', 'administrador', $id);
            $msg = "Administrador " . $id . "  desativado no Banco de dados";
        } else {
            $msg = "Falha ao desativar administrador.";
        }
        $destino = "Location: /trail/pesquisar/pesquisarAdm.php";

        break;
    //defalut
    default:
        $msg = 'ERRO AO DELETAR ' . $tipo;
        $destino = "Location: /trail/index.php";
        break;
}

file_put_contents('log.txt', stripslashes($msg) . PHP_EOL, FILE_APPEND);
// Redirecionar de volta de acordo com o destino
$_SESSION['msg'] = $msg;
header($destino);
exit();
