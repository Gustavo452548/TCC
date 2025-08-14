<?php
extract($_POST);
session_start();

require('../../servidor/connect.php');
require('../../servidor/functions.php');


$msg = "";

// Protegendo campos principais
$nomeUser = mysqli_real_escape_string($con, $nomeUser);

// Buscando os dados atuais do usuário
$u_atual = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `usuario` WHERE `idUsuario` = '$id'"));

// Inicializando variáveis para armazenar o antes e depois
$antes = "";
$depois = "";

// Comparando os campos e armazenando alterações
if ($nomeUser != $u_atual['nomeUser']) {
    $antes .= "nomeUser: " . $u_atual['nomeUser'] . " | ";
    $depois .= "nomeUser: " . $nomeUser . " | ";
}

if ($dataNascUser != $u_atual['dataNascUser']) {
    $antes .= "dataNascUser: " . $u_atual['dataNascUser'] . " | ";
    $depois .= "dataNascUser: " . $dataNascUser . " | ";
}

if ($emailUser != $u_atual['emailUser']) {
    $antes .= "emailUser: " . $u_atual['emailUser'] . " | ";
    $depois .= "emailUser: " . $emailUser . " | ";
}

if ($cpfUser != $u_atual['cpfUser']) {
    $antes .= "cpfUser: " . $u_atual['cpfUser'] . " | ";
    $depois .= "cpfUser: " . $cpfUser . " | ";
}

if ($telUser != $u_atual['telUser']) {
    $antes .= "telUser: " . $u_atual['telUser'] . " | ";
    $depois .= "telUser: " . $telUser . " | ";
}

// Se senha for alterada
if (!empty($senhaUser)) {
    $antes .= "senhaUser: [criptografada] | ";
    $depois .= "senhaUser: [nova criptografada] | ";
}

if ($senhaUser != null) {
    $senhaUser =  password_hash($senhaUser, PASSWORD_DEFAULT);

    //Fazendo Update dos dados do Desaparecido, caso tenha senha diferente
    $queryU = "UPDATE `usuario` SET
        `nomeUser`= '$nomeUser',
        `dataNascUser` = '$dataNascUser',
        `emailUser` = '$emailUser',
        `senhauser` = '$senhaUser',
        `cpfUser` = '$cpfUser',
        `telUser` = '$telUser'
        WHERE `idUsuario` = '$id'";
} else {
    //Fazendo Update dos dados do Desaparecido
    $queryU = "UPDATE `usuario` SET
        `nomeUser`= '$nomeUser',
        `dataNascUser` = '$dataNascUser',
        `emailUser` = '$emailUser',
        `cpfUser` = '$cpfUser',
        `telUser` = '$telUser'
        WHERE `idUsuario` = '$id'";
}

if ($result = mysqli_query($con, $queryU)) {
    $u = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `usuario` WHERE `idUsuario` = '$id'"));

    if (isset($_SESSION['codAdm']) && $_SESSION['codAdm'] != 0){
        registrarLog($con, $_SESSION['codAdm'], 'edicao', 'administrador', $id, $antes, $depois);
        $msg = "Informações da conta editadas com sucesso!";
    } else {
        $msg = "Suas informações foram editadas com sucesso"." ".$u['nomeUser']."!";
    }

} else {
    $msg = "Erro ao editar as informações da conta!";
    if (isset($pag) && $pag == 'conta') {
        header("location:/trail/contas/contaUsuario.php");
        exit();
    } else {
        header("location:/trail/pesquisar/pesquisarUsuario.php");
        exit();
    }
}

$_SESSION['msg'] = $msg;

if (isset($pag) && $pag == 'conta') {
    header("location:/trail/contas/contaUsuario.php");
} else {
    header("location:/trail/pesquisar/pesquisarUsuario.php");
}