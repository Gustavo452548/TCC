<?php
extract($_POST);
extract($_FILES);
session_start();
require('../../servidor/connect.php');
require('../../servidor/functions.php');

$msg = "";

// Pegando o id para a foto
$queryI = "SELECT * FROM `indigente` WHERE `idIndigente` = '$id'";
$resultI = mysqli_query($con, $queryI);
$i = mysqli_fetch_array($resultI);

// Buscando dados atuais do indigente
$indigente_atual = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `indigente` WHERE `idIndigente` = '$id'"));

// Buscando dados de endereço
$end_atual = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = '{$i['idEndereco']}'"));

// Buscando dados de aparência
$apar_atual = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `aparencia` WHERE `idAparencia` = '{$i['idAparencia']}'"));

// Inicializando variáveis de comparação
$antes = "";
$depois = "";

// Proteção contra SQL Injection
$estado = mysqli_real_escape_string($con, $estado);
$cidade = mysqli_real_escape_string($con, $cidade);
$bairro = mysqli_real_escape_string($con, $bairro);
$rua = mysqli_real_escape_string($con, $rua);
$caracteristicasUnicas = mysqli_real_escape_string($con, $caracteristicasUnicas);
$localAtual = mysqli_real_escape_string($con, $localAtual);

// Comparando dados do indigente
if ($idadeAparente != $indigente_atual['idadeAparente']) {
    $antes .= "idadeAparente: {$indigente_atual['idadeAparente']} | ";
    $depois .= "idadeAparente: {$idadeAparente} | ";
}

if ($dataEncontrado != $indigente_atual['dataEncontrado']) {
    $antes .= "dataEncontrado: {$indigente_atual['dataEncontrado']} | ";
    $depois .= "dataEncontrado: {$dataEncontrado} | ";
}

if ($localAtual != $indigente_atual['localAtual']) {
    $antes .= "localAtual: {$indigente_atual['localAtual']} | ";
    $depois .= "localAtual: {$localAtual} | ";
}

if ($telContato != $indigente_atual['telContato']) {
    $antes .= "telContato: {$indigente_atual['telContato']} | ";
    $depois .= "telContato: {$telContato} | ";
}

// Verificando se há uma mudança na foto do indigente
if (!empty($fotoIndigente['name'])) {
    $foto = $fotoIndigente;
    $nomeArquivo = md5(time() . $foto['size']) . ".jpg";

    $caminhoServidor = "../../imagens/pessoas/indigentes/" . $nomeArquivo;
    $caminhoParaBanco = "/trail/imagens/pessoas/indigentes/" . $nomeArquivo;

    if (move_uploaded_file($foto['tmp_name'], $caminhoServidor)) {
        $fotoAntiga = $_POST['fotoAntiga'] ?? null;
        if (!empty($fotoAntiga)) {
            $caminhoAntigo = "../../imagens/pessoas/indigentes/" . $fotoAntiga;
            if (file_exists($caminhoAntigo)) {
                unlink($caminhoAntigo);
            }
        }
        $destino = $caminhoParaBanco;
    } else {
        $destino = $_POST['fotoAntiga'] ?? '';
    }
} else {
    $destino = $_POST['fotoAntiga'] ?? '';
}

if ($destino != $indigente_atual['fotoIndigente']) {
    $antes .= "fotoIndigente: {$indigente_atual['fotoIndigente']} | ";
    $depois .= "fotoIndigente: {$destino} | ";
}

// Comparando endereço
if ($estado != $end_atual['estado']) {
    $antes .= "estado: {$end_atual['estado']} | ";
    $depois .= "estado: {$estado} | ";
}

if ($cidade != $end_atual['cidade']) {
    $antes .= "cidade: {$end_atual['cidade']} | ";
    $depois .= "cidade: {$cidade} | ";
}

if ($bairro != $end_atual['bairro']) {
    $antes .= "bairro: {$end_atual['bairro']} | ";
    $depois .= "bairro: {$bairro} | ";
}

if ($rua != $end_atual['rua']) {
    $antes .= "rua: {$end_atual['rua']} | ";
    $depois .= "rua: {$rua} | ";
}

if ($num != $end_atual['numero']) {
    $antes .= "numero: {$end_atual['numero']} | ";
    $depois .= "numero: {$num} | ";
}

if ($numApt != $end_atual['numApartamento']) {
    $antes .= "numApartamento: {$end_atual['numApartamento']} | ";
    $depois .= "numApartamento: {$numApt} | ";
}

if ($cep != $end_atual['cep']) {
    $antes .= "cep: {$end_atual['cep']} | ";
    $depois .= "cep: {$cep} | ";
}

// Comparando aparência
if ($corPele != $apar_atual['corPele']) {
    $antes .= "corPele: {$apar_atual['corPele']} | ";
    $depois .= "corPele: {$corPele} | ";
}

if ($corOlhos != $apar_atual['corOlhos']) {
    $antes .= "corOlhos: {$apar_atual['corOlhos']} | ";
    $depois .= "corOlhos: {$corOlhos} | ";
}

if ($corCabelo != $apar_atual['corCabelo']) {
    $antes .= "corCabelo: {$apar_atual['corCabelo']} | ";
    $depois .= "corCabelo: {$corCabelo} | ";
}

if ($tipoCabelo != $apar_atual['tipoCabelo']) {
    $antes .= "tipoCabelo: {$apar_atual['tipoCabelo']} | ";
    $depois .= "tipoCabelo: {$tipoCabelo} | ";
}

if ($altura != $apar_atual['altura']) {
    $antes .= "altura: {$apar_atual['altura']} | ";
    $depois .= "altura: {$altura} | ";
}

if ($genero != $apar_atual['genero']) {
    $antes .= "genero: {$apar_atual['genero']} | ";
    $depois .= "genero: {$genero} | ";
}

if ($caracteristicasUnicas != $apar_atual['caracteristicasUnicas']) {
    $antes .= "caracteristicasUnicas: {$apar_atual['caracteristicasUnicas']} | ";
    $depois .= "caracteristicasUnicas: {$caracteristicasUnicas} | ";
}

//Fazendo Update dos dados do Desaparecido
$queryI = "UPDATE `indigente` SET
        `idadeAparente` = '$idadeAparente',
        `dataEncontrado` = '$dataEncontrado',
        `localAtual` = '$localAtual',
        `telContato` = '$telContato',
        `fotoIndigente`= '$destino'
        WHERE `idIndigente` = '$id';";

if (mysqli_query($con, $queryI)) {
    //endereço
    $queryE = "UPDATE `endereco` SET
        `estado`= '$estado',
        `cidade`= '$cidade',
        `bairro`= '$bairro',
        `rua` = '$rua',
        `numero` = '$num',
        `numApartamento` = '$numApt',
        `cep` = '$cep'
        WHERE `idEndereco` = '$i[idEndereco]';";

    //aparencia
    $queryA = "UPDATE `aparencia` SET
    `corPele`= '$corPele',
    `corOlhos`= '$corOlhos',
    `corCabelo`= '$corCabelo',
    `tipoCabelo` = '$tipoCabelo',
    `altura` = '$altura',
    `genero` = '$genero',
    `caracteristicasUnicas` = '$caracteristicasUnicas'
    WHERE `idAparencia` = '$i[idAparencia]';";

    mysqli_query($con, $queryE);
    mysqli_query($con, $queryA);

    registrarLog($con,$_SESSION['codAdm'], 'edicao', 'indigente',$id, $antes, $depois);

    $msg = "Informações do Indigente alteradas com sucesso!";
} else {
    $msg = "Erro ao editar as informações do Indigente!";
    header("location:/trail/pesquisar/pesquisarIndigente.php");
    exit();
}

$_SESSION['msg'] = $msg;

header("location:/trail/pesquisar/pesquisarIndigente.php");
