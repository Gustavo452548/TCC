<?php
session_start();
require('../../servidor/connect.php');
require('../../servidor/functions.php');

extract($_POST);
extract($_FILES);

$msg = "";

// Pegando o id para a foto
$queryD = "SELECT * FROM `desaparecido` WHERE `idDesaparecido` = '$id'";
$resultD = mysqli_query($con, $queryD);
$d = mysqli_fetch_array($resultD);

// Protegendo campos principais
$estado = mysqli_real_escape_string($con, $_POST['estado'] ?? '');
$cidade = mysqli_real_escape_string($con, $_POST['cidade'] ?? '');
$bairro = mysqli_real_escape_string($con, $_POST['bairro'] ?? '');
$rua = mysqli_real_escape_string($con, $_POST['rua'] ?? '');
$caracteristicasUnicas = mysqli_real_escape_string($con, $_POST['caracteristicasUnicas'] ?? '');
$nomeDesap = mysqli_real_escape_string($con, $_POST['nomeDesap'] ?? '');
$dataNascDesap = mysqli_real_escape_string($con, $_POST['dataNascDesap'] ?? '');
$dataDesaparecimento = mysqli_real_escape_string($con, $_POST['dataDesaparecimento'] ?? '');
$rgDesaparecido = mysqli_real_escape_string($con, $_POST['rgDesaparecido'] ?? '');
$cpfDesaparecido = mysqli_real_escape_string($con, $_POST['cpfDesaparecido'] ?? '');
$telContato = mysqli_real_escape_string($con, $_POST['telContato'] ?? '');
$num = mysqli_real_escape_string($con, $_POST['num'] ?? '');
$numApt = mysqli_real_escape_string($con, $_POST['numApt'] ?? '');
$cep = mysqli_real_escape_string($con, $_POST['cep'] ?? '');

$corPele = mysqli_real_escape_string($con, $_POST['corPele'] ?? '');
$corOlhos = mysqli_real_escape_string($con, $_POST['corOlhos'] ?? '');
$corCabelo = mysqli_real_escape_string($con, $_POST['corCabelo'] ?? '');
$tipoCabelo = mysqli_real_escape_string($con, $_POST['tipoCabelo'] ?? '');
$altura = mysqli_real_escape_string($con, $_POST['altura'] ?? '');
$genero = mysqli_real_escape_string($con, $_POST['genero'] ?? '');



// verificando se há uma mudança na foto do desaparecido
if (!empty($fotoDesaparecido['name'])) {
    $foto = $fotoDesaparecido;
    $nomeArquivo = md5(time() . $foto['size']) . ".jpg";

    $caminhoServidor = "../../imagens/pessoas/desaparecidos/" . $nomeArquivo;
    $caminhoParaBanco = "/trail/imagens/pessoas/desaparecidos/" . $nomeArquivo;

    $fotoAntiga = $_POST['fotoAntiga'] ?? null;
    if (!empty($fotoAntiga)) {
        $caminhoAntigo = "../../imagens/pessoas/desaparecidos/" . $fotoAntiga;
        if (file_exists($caminhoAntigo)) {
            unlink($caminhoAntigo);
        }
    }

    move_uploaded_file($foto['tmp_name'], $caminhoServidor);
    $destino = $caminhoParaBanco;
} else {
    $destino = $_POST['fotoAntiga'] ?? '';
}

// --- Antes e Depois
// Buscando dados atuais do desaparecido
$desap_atual = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `desaparecido` WHERE `idDesaparecido` = '$id'"));
$end_atual = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `endereco` WHERE `idEndereco` = '{$d['idEndereco']}'"));
$apar_atual = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM `aparencia` WHERE `idAparencia` = '{$d['idAparencia']}'"));

$antes = "";
$depois = "";

// Comparando dados do desaparecido
if ($nomeDesap != $desap_atual['nomeDesap']) {
    $antes .= "nomeDesap: {$desap_atual['nomeDesap']} | ";
    $depois .= "nomeDesap: {$nomeDesap} | ";
}

if ($dataNascDesap != $desap_atual['dataNascDesap']) {
    $antes .= "dataNascDesap: {$desap_atual['dataNascDesap']} | ";
    $depois .= "dataNascDesap: {$dataNascDesap} | ";
}

if ($dataDesaparecimento != $desap_atual['dataDesaparecimento']) {
    $antes .= "dataDesaparecimento: {$desap_atual['dataDesaparecimento']} | ";
    $depois .= "dataDesaparecimento: {$dataDesaparecimento} | ";
}

if ($rgDesaparecido != $desap_atual['rgDesaparecido']) {
    $antes .= "rgDesaparecido: {$desap_atual['rgDesaparecido']} | ";
    $depois .= "rgDesaparecido: {$rgDesaparecido} | ";
}

if ($cpfDesaparecido != $desap_atual['cpfDesaparecido']) {
    $antes .= "cpfDesaparecido: {$desap_atual['cpfDesaparecido']} | ";
    $depois .= "cpfDesaparecido: {$cpfDesaparecido} | ";
}

if ($telContato != $desap_atual['telContato']) {
    $antes .= "telContato: {$desap_atual['telContato']} | ";
    $depois .= "telContato: {$telContato} | ";
}

if ($destino != $desap_atual['fotoDesaparecido']) {
    $antes .= "fotoDesaparecido: {$desap_atual['fotoDesaparecido']} | ";
    $depois .= "fotoDesaparecido: {$destino} | ";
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

// Fazendo Update dos dados do Desaparecido
$queryD = "UPDATE `desaparecido` SET
    `nomeDesap`= '$nomeDesap',
    `dataNascDesap` = '$dataNascDesap',
    `dataDesaparecimento` = '$dataDesaparecimento',
    `rgDesaparecido` = '$rgDesaparecido',
    `cpfDesaparecido` = '$cpfDesaparecido',
    `telContato` = '$telContato',
    `fotoDesaparecido`= '$destino'
    WHERE `idDesaparecido` = '$id';";

if (mysqli_query($con, $queryD)) {
    // Endereço
    $queryE = "UPDATE `endereco` SET
        `estado`= '$estado',
        `cidade`= '$cidade',
        `bairro`= '$bairro',
        `rua` = '$rua',
        `numero` = '$num',
        `numApartamento` = '$numApt',
        `cep` = '$cep'
        WHERE `idEndereco` = '{$d['idEndereco']}';";

    // Aparência
    $queryA = "UPDATE `aparencia` SET
        `corPele`= '$corPele',
        `corOlhos`= '$corOlhos',
        `corCabelo`= '$corCabelo',
        `tipoCabelo` = '$tipoCabelo',
        `altura` = '$altura',
        `genero` = '$genero',
        `caracteristicasUnicas` = '$caracteristicasUnicas'
        WHERE `idAparencia` = '{$d['idAparencia']}';";

    mysqli_query($con, $queryE);
    mysqli_query($con, $queryA);

    registrarLog($con, $_SESSION['codAdm'], 'edicao', 'desaparecido', $id, $antes, $depois);

    $msg = "Informações do Desaparecido alteradas com sucesso!";
} else {
    $msg = "Erro ao editar as informações do Desaparecido!";
    $_SESSION['msg'] = $msg;
    header("location:/trail/pesquisar/pesquisarDesaparecido.php");
    exit();
}

$_SESSION['msg'] = $msg;
header("location:/trail/pesquisar/pesquisarDesaparecido.php");
