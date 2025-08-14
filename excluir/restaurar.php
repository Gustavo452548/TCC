<?php
session_start();
require('../servidor/connect.php');
require('../servidor/functions.php');

// Obtendo o ID e o tipo
$id = mysqli_real_escape_string($con, $_GET['id']);
$tipo = mysqli_real_escape_string($con, $_GET['tipo']);

$idAdm = $_SESSION['codAdm'];

$destino = '';
$msg = '';

// Restaura de acordo com o tipo
switch ($tipo) {
    // desaparecido
    case 'desap':
        // faz o update para ativar os dados
        $queryD = "UPDATE `desaparecido` SET `deletado` = NULL WHERE `idDesaparecido` = '$id'";

        if (mysqli_query($con, $queryD)) {
            // registra no histórico
            registrarLog($con, $idAdm, 'restauracao', 'desaparecido', $id);
            $msg = "Informações do desaparecido reativas no Banco de dados";
            // registro_casos
            $query = mysqli_query($con, "SELECT * FROM `registro_casos` WHERE `idTipo` = '$id'");
            $r = mysqli_fetch_assoc($query);

           if ($r) {
                registrarLog($con, $idAdm, 'restauracao', 'registro_casos', $r['id'], $r['situacao'], "restaurado");
                mysqli_query($con, "UPDATE `registro_casos` SET `situacao` = 'restaurado' WHERE `idTipo` = '$id'");
            }
        } else {
            $msg = "Falha ao deletar.";
        }

        $destino = "Location: /trail/pesquisar/pesquisarDesaparecido.php";

        break;
    // indigente
    case 'indig':

        // faz o update para ativar os dados
        $queryI = "UPDATE `indigente` SET `deletado` = NULL WHERE `idIndigente` = '$id'";

        if (mysqli_query($con, $queryI)) {
            // registra no histórico
            registrarLog($con, $idAdm, 'restauracao', 'indigente', $id);
            $msg = "Informações do Indigente reativas no Banco de dados";
            // registro_casos
            $query = mysqli_query($con, "SELECT * FROM `registro_casos` WHERE `idTipo` = '$id'");
            $r = mysqli_fetch_assoc($query);
            // registro_casos
            if ($r) {
                registrarLog($con, $idAdm, 'restauracao', 'registro_casos', $r['id'], $r['situacao'], "restaurado");
                mysqli_query($con, "UPDATE `registro_casos` SET `situacao` = 'restaurado' WHERE `idTipo` = '$id'");
            }
        } else {
            $msg = "Falha ao restaurar.";
        }

        $destino = "Location: /trail/pesquisar/pesquisarIndigente.php";

        break;
    //usuario
    case 'user':
        // faz o update para ativar os dados
        $queryU = "UPDATE `usuario` SET ativo = 1 WHERE `idUsuario` = '$id'";

        if (mysqli_query($con, $queryU)) {
            // registra no histórico
            registrarLog($con, $idAdm, 'restauracao', 'usuario', $id);
            $msg = "Usuario ativado no Banco de dados";
        } else {
            $msg = "Falha ao ativar usuario.";
        }
        $destino = "Location: /trail/pesquisar/pesquisarUsuario.php";

        break;
    // administrador
    case 'adm':
        // faz o update para ativar os dados
        $queryA = "UPDATE `administrador` SET ativoAdm = ativoAdm*-1 WHERE `idAdm` = '$id'";

        if (mysqli_query($con, $queryA)) {
            // registra no histórico
            registrarLog($con, $idAdm, 'restauracao', 'administrador', $id);
            $msg = "Administrador ativado no Banco de dados";
        } else {
            $msg = "Falha ao ativar administrador.";
        }
        $destino = "Location: /trail/pesquisar/pesquisarAdm.php";

        break;
    //defalut
    default:
        $msg = 'ERRO AO RESTAURAR ' . $tipo;
        $destino = "Location: /trail/index.php";
        break;
}


// Redirecionar de volta de acordo com o destino
$_SESSION['msg'] = $msg;
header($destino);
exit();
