<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

extract($_POST);

session_start();
require("../../servidor/connect.php");
require("../../servidor/functions.php");


// Protegendo campos principais
$estado = mysqli_real_escape_string($con, $estado);
$cidade = mysqli_real_escape_string($con, $cidade);
$bairro = mysqli_real_escape_string($con, $bairro);
$rua = mysqli_real_escape_string($con, $rua);
$nomeAdm = mysqli_real_escape_string($con, $nomeAdm);
$emailAdm = mysqli_real_escape_string($con, $emailAdm);

// Verificando se o email ja esta cadastrado no banco de dados
$queryEmail = "SELECT * FROM `administrador` WHERE emailAdm = '$emailAdm'";
$result = mysqli_query($con, $queryEmail);

if (mysqli_num_rows($result) > 0) {
    $msg = "Email ja cadastrado! Ultilize outro.";
    $destino = "location:/trail/cadastros/cadastrarAdm.php";
} else {

    //dados do endereço
    $queryEm = "INSERT INTO `endereco`
        (`cep`, `estado`, `cidade`, `bairro`, `rua`, `numero`, `numApartamento`)
            VALUES 
        ('$cep', '$estado', '$cidade', '$bairro', '$rua', '$num', '$numApt')";

    //adicionando o endereço no BD
    if (mysqli_query($con, $queryEm)) {
        //pegando o id do endereço
        $id_endereco = mysqli_insert_id($con);
        //dados do ADM
        $senhaAdm = password_hash($senhaAdm, PASSWORD_DEFAULT);

        $queryAdm = "INSERT INTO `administrador`
            (`nomeAdm`, `emailAdm`, `senhaAdm`, `telAdm`, `cpfAdm`, `dataNascAdm`, `idEndereco`)
                 VALUES
            ('$nomeAdm','$emailAdm','$senhaAdm', '$telAdm', '$cpfAdm', '$dataAdm', '$id_endereco')";
        //adicionando o ADM no BD
        if (mysqli_query($con, $queryAdm)) {

            $id_adm = mysqli_insert_id($con);

            // Envia e-mail para o responsável
            require '../../PHPMailer/src/PHPMailer.php';
            require '../../PHPMailer/src/SMTP.php';
            require '../../PHPMailer/src/Exception.php';

            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'trail.hope.tcc1@gmail.com';
            $mail->Password = 'pxla jpuk bdqv sslu';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom('trail.hope.tcc1@gmail.com', 'Sistema Trail');
            $mail->addAddress('fernandes.oliver.gabriel@gmail.com');

            $mail->isHTML(true);
            $mail->SMTPDebug = 3;  // Para debug mais detalhado
            $mail->Debugoutput = 'html';  // Output em formato HTML

            $mail->Subject = 'Novo admin aguardando aprovação';
            $aprovacao = "http://localhost/trail/servidor/aprovarAdm.php?id=$id_adm";
            $mail->Body = "
                     Novo administrador se cadastrou:<br>
                    <strong>Nome:</strong> $nomeAdm<br>
                    <strong>Email:</strong> $emailAdm<br><br>
                    <a href='$aprovacao'>Aprovar ou Rejeitar</a>
            ";

            $mail->send();

            // dados na session
            $_SESSION['logado'] = true;
            $_SESSION['codAdm'] = $id_adm;
            $_SESSION['ativo'] = 0;
            $_SESSION['nAdm'] = 1;

            // log no histórico
            registrarLog($con, $_SESSION['codAdm'], 'cadastro', 'administrador', $id_adm);

            // redirecionamento
            $msg = "Obrigado por se cadastrar! suas informações estão em analize.";
            $destino = "location:../../index.php";
        } else {
            $msg = "Erro ao cadastrar o administrador! " . mysqli_error($con);
            $destino = "location:../cadastrarAdm.php";
        }
    }
}

$_SESSION['msg'] = $msg;
header($destino);
