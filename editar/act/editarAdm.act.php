<?php
extract($_POST);
session_start();

require('../../servidor/connect.php');
require('../../servidor/functions.php');

$msg = "";

// Protegendo campos principais
$estado = mysqli_real_escape_string($con, $estado);
$cidade = mysqli_real_escape_string($con, $cidade);
$bairro = mysqli_real_escape_string($con, $bairro);
$rua = mysqli_real_escape_string($con, $rua);
$nomeAdm = mysqli_real_escape_string($con, $nomeAdm);

$antes = "";
$depois = "";

// define o numApt como 0 caso n exista
if($numApt == null){
    $numApt = 0;
}

// Buscar dados atuais
$dadosAtuais = mysqli_fetch_assoc(
mysqli_query($con, "SELECT a.*, e.* FROM administrador a JOIN endereco e ON a.idEndereco = e.idEndereco WHERE a.idAdm = '$id'"));

// Comparar e armazenar diferenças
if ($dadosAtuais['nomeAdm'] != $nomeAdm) {
    $antes .= "nome:{$dadosAtuais['nomeAdm']}". " | ";
    $depois .= "nome:$nomeAdm". " | ";
}
if ($dadosAtuais['dataNascAdm'] != $dataAdm) {
    $antes .= "dataNasc:{$dadosAtuais['dataNascAdm']}". " | ";
    $depois .= "dataNasc:$dataAdm". " | ";
}
if ($dadosAtuais['emailAdm'] != $emailAdm) {
    $antes .= "email:{$dadosAtuais['emailAdm']}". " | ";
    $depois .= "email:$emailAdm". " | ";
}
if ($dadosAtuais['cpfAdm'] != $cpfAdm) {
    $antes .= "cpf:{$dadosAtuais['cpfAdm']}". " | ";
    $depois .= "cpf:$cpfAdm". " | ";
}
if ($dadosAtuais['telAdm'] != $telAdm) {
    $antes .= "telefone:{$dadosAtuais['telAdm']}". " | ";
    $depois .= "telefone:$telAdm". " | ";
}
// endereço
if ($dadosAtuais['estado'] != $estado) {
    $antes .= "estado:{$dadosAtuais['estado']}". " | ";
    $depois .= "estado:$estado". " | ";
}
if ($dadosAtuais['cidade'] != $cidade) {
    $antes .= "cidade:{$dadosAtuais['cidade']}". " | ";
    $depois .= "cidade:$cidade". " | ";
}
if ($dadosAtuais['bairro'] != $bairro) {
    $antes .= "bairro:{$dadosAtuais['bairro']}". " | ";
    $depois .= "bairro:$bairro". " | ";
}
if ($dadosAtuais['rua'] != $rua) {
    $antes .= "rua:{$dadosAtuais['rua']}". " | ";
    $depois .= "rua:$rua". " | ";
}
if ($dadosAtuais['numero'] != $num) {
    $antes .= "numero:{$dadosAtuais['numero']}". " | ";
    $depois .= "numero:$num". " | ";
}
if ($dadosAtuais['numApartamento'] != $numApt) {
    $antes .= "numApartamento:{$dadosAtuais['numApartamento']}; ";
    $depois .= "numApartamento:$numApt". " | ";
}
if ($dadosAtuais['cep'] != $cep) {
    $antes .= "cep:{$dadosAtuais['cep']}". " | ";
    $depois .= "cep:$cep". " | ";
}

// Se quiser também logar quando a senha for alterada
if ($senhaAdm != null) {
    $senhaAdmHash = password_hash($senhaAdm, PASSWORD_DEFAULT);
    $depois .= "senha:alterada; ";
} else {
    $senhaAdmHash = $dadosAtuais['senhaAdm'];
}

// Update
$queryA = "UPDATE `administrador` SET
    `nomeAdm`= '$nomeAdm',
    `dataNascAdm` = '$dataAdm',
    `emailAdm` = '$emailAdm',
    `senhaAdm` = '$senhaAdmHash',
    `cpfAdm` = '$cpfAdm',
    `telAdm` = '$telAdm'
    WHERE `idAdm` = '$id'";

if ($result = mysqli_query($con, $queryA)) {
    $queryE = "UPDATE `endereco` SET
        `estado`= '$estado',
        `cidade`= '$cidade',
        `bairro`= '$bairro',
        `rua` = '$rua',
        `numero` = '$num',
        `numApartamento` = '$numApt',
        `cep` = '$cep'
        WHERE `idEndereco` = '{$dadosAtuais['idEndereco']}';";
    mysqli_query($con, $queryE);

    // Aqui você pode registrar esse log de antes/depois, ou exibir:
    registrarLog($con, $_SESSION['codAdm'], 'edicao', 'administrador', $id, $antes, $depois);

    $msg = "Informações da conta editadas com sucesso!";
} else {
    $msg = "Erro ao editar as informações da conta!";
    if (isset($pag) && $pag == 'conta') {
        header("location:/trail/contas/contaAdm.php");
        exit();
    } else {
        header("location:/trail/pesquisar/pesquisarAdm.php");
        exit();
    }
}

$_SESSION['msg'] = $msg;

if (isset($pag) && $pag == 'conta') {
    header("location:/trail/contas/contaAdm.php");
} else {
    header("location:/trail/pesquisar/pesquisarAdm.php");
}
