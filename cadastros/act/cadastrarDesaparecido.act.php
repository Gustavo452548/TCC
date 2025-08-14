<?php
require("../../servidor/connect.php");
require("../../servidor/functions.php");
session_start();

extract($_POST);
extract($_FILES);

// Protegendo campos principais
$estado = mysqli_real_escape_string($con, $estado);
$cidade = mysqli_real_escape_string($con, $cidade);
$bairro = mysqli_real_escape_string($con, $bairro);
$rua = mysqli_real_escape_string($con, $rua);
$ultimoLocal = mysqli_real_escape_string($con, $ultimoLocal);
$caracteristicasUnicas = mysqli_real_escape_string($con, $caracteristicasUnicas);
$nomeDesap = mysqli_real_escape_string($con, $nomeDesap);

if (isset($fotoDesaparecido) && $fotoDesaparecido['error'] === UPLOAD_ERR_OK) {
    $foto = $fotoDesaparecido;
    $nomeArquivo = md5(time() . $foto['size']) . ".jpg";
    $caminhoServidor = $_SERVER['DOCUMENT_ROOT'] . "/trail/imagens/pessoas/desaparecidos/" . $nomeArquivo;
    $caminhoParaBanco = "/trail/imagens/pessoas/desaparecidos/" . $nomeArquivo;
    
    if (move_uploaded_file($foto['tmp_name'], $caminhoServidor)) {
        $destino = $caminhoParaBanco;
    } else {
        $_SESSION['msg'] = "Erro ao salvar a foto.";
        header("Location: ../cadastrarDesaparecido.php");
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

        // Inserir desaparecido
        $queryDesap = "INSERT INTO desaparecido (nomeDesap ,dataNascDesap, dataDesaparecimento, ultimoLocal, rgDesaparecido, cpfDesaparecido, telContato, fotoDesaparecido, idEndereco, idAdm, idAparencia) 
                       VALUES ('$nomeDesap','$dataNascDesap', '$dataDesaparecimento', '$ultimoLocal', '$rgDesaparecido', '$cpfDesaparecido', '$telContato', '$destino', '$id_endereco', '{$_SESSION['codAdm']}', '$id_aparencia')";

        if (mysqli_query($con, $queryDesap)) {
            $id =mysqli_insert_id($con);
            $_SESSION['msg'] = "Desaparecido cadastrado com sucesso!";
            registrarLog($con,$_SESSION['codAdm'], 'cadastro', 'desaparecido',$id);
        } else {
            $_SESSION['msg'] = "Erro ao cadastrar desaparecido.";
        }
    } else {
        $_SESSION['msg'] = "Erro ao cadastrar aparência.";
    }
} else {
    $_SESSION['msg'] = "Erro ao cadastrar endereço.";
}

// Redirecionar
header("Location: ../cadastrarDesaparecido.php");
