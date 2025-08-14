<?php
require("../../servidor/connect.php");
require("../../servidor/functions.php");
session_start();

extract($_POST);
extract($_FILES);

// Proteção contra SQL Injection
$estado = mysqli_real_escape_string($con, $estado);
$cidade = mysqli_real_escape_string($con, $cidade);
$bairro = mysqli_real_escape_string($con, $bairro);
$rua = mysqli_real_escape_string($con, $rua);
$localEncontrado = mysqli_real_escape_string($con, $localEncontrado);
$caracteristicasUnicas = mysqli_real_escape_string($con, $caracteristicasUnicas);
$localAtual = mysqli_real_escape_string($con, $localAtual);

var_dump($_FILES);

// Tratamento da foto
// if (isset($fotoIndigente) && $fotoIndigente['error'] === UPLOAD_ERR_OK) {
//     $foto = $fotoIndigente;
//     $nomeArquivo = md5(time() . $foto['size']) . ".jpg";

//     // Caminho físico no servidor (para mover o arquivo)
//     $caminhoServidor = $_SERVER['DOCUMENT_ROOT'] . "/trail/imagens/pessoas/indigentes/" . $nomeArquivo;

//     // Caminho a ser salvo no banco e usado pelo navegador
//     $destino = "/trail/imagens/pessoas/indigentes/" . $nomeArquivo;

//     // Move o arquivo
//     if (!move_uploaded_file($foto['tmp_name'], $caminhoServidor)) {
//         // Se o move falhar, usa a imagem padrão
//         $destino = "/trail/imagens/pessoas/placeholder.jpg";
//     }
// } else {
//     $foto = null;
//     $destino = "/trail/imagens/pessoas/placeholder.jpg";
// }
if (isset($fotoIndigente) && $fotoIndigente['error'] === UPLOAD_ERR_OK) {
    $foto = $fotoIndigente;
    $nomeArquivo = md5(time() . $foto['size']) . ".jpg";
    $caminhoServidor = $_SERVER['DOCUMENT_ROOT'] . "/trail/imagens/pessoas/indigentes/" . $nomeArquivo;
    $caminhoParaBanco = "/trail/imagens/pessoas/indigentes/" . $nomeArquivo;
    
    if (move_uploaded_file($foto['tmp_name'], $caminhoServidor)) {
        $destino = $caminhoParaBanco;
    } else {
        $_SESSION['msg'] = "Erro ao salvar a foto.";
        header("Location: ../cadastrarIndigente.php");
        exit();
    }
} else {
    $destino = "/trail/imagens/pessoas/placeholder.jpg";
}

// Inserir endereço
$queryEnd = "INSERT INTO endereco (cep, estado, cidade, bairro, rua, numero, numApartamento) 
             VALUES ('$cep', '$estado', '$cidade', '$bairro', '$rua', '$num', '$numApt')";

if (mysqli_query($con, $queryEnd)) {
    $id_endereco = mysqli_insert_id($con);

    // Inserir aparência
    $queryAparencia = "INSERT INTO aparencia (corPele, corOlhos, tipoCabelo, corCabelo, altura, genero, caracteristicasUnicas) 
                       VALUES ('$corPele', '$corOlhos', '$tipoCabelo', '$corCabelo', '$altura', '$genero', '$caracteristicasUnicas')";

    if (mysqli_query($con, $queryAparencia)) {
        $id_aparencia = mysqli_insert_id($con);

        // Inserir indigente
        $queryIndig = "INSERT INTO indigente (idadeAparente, dataEncontrado, localEncontrado, localAtual, telContato, fotoIndigente, idEndereco, idAdm, idAparencia) 
                       VALUES ('$idadeAparente', '$dataEncontrado', '$localEncontrado', '$localAtual', '$telContato', '$destino', '$id_endereco', '{$_SESSION['codAdm']}', '$id_aparencia')";

        if (mysqli_query($con, $queryIndig)) {
            $id =mysqli_insert_id($con);
            $_SESSION['msg'] = "Indigente cadastrado com sucesso!";
            registrarLog($con,$_SESSION['codAdm'], 'cadastro', 'indigente',$id);
        } else {
            $_SESSION['msg'] = "Erro ao cadastrar indigente.";
        }
    } else {
        $_SESSION['msg'] = "Erro ao cadastrar aparência.";
    }
} else {
    $_SESSION['msg'] = "Erro ao cadastrar endereço.";
}

header("Location: ../cadastrarIndigente.php");
