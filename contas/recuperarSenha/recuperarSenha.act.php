<?php
require("../../servidor/connect.php");
// plugin email
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

ob_start();

// informações
extract($_POST);
session_start();

//Proteção contra sql injection
$email = mysqli_real_escape_string($con, $email);

//verifica se o input do email está vazio
if (!empty($email)){

    $queryUser = mysqli_query($con, "SELECT * FROM `usuario` WHERE `emailUser` = '$email'");
    if ($queryUser && $queryUser->num_rows === 1) {
        $conta = mysqli_fetch_array($queryUser);
        $nomeConta = $conta["nomeUser"];

        $msg="Recuperação da senha Enviado em seu email";
        $destino = "location:/trail/index.php";

        sendEmail($email,$nomeConta);
    } else {
        $queryAdm = mysqli_query($con, "SELECT * FROM `administrador` WHERE `emailAdm` = '$email'");
        if ($queryAdm && $queryAdm->num_rows === 1) {
            $conta = mysqli_fetch_assoc($queryAdm);
            $nomeConta = $conta["nomeAdm"];
                
            $msg="Recuperação da senha Enviado em seu email";
            $destino = "location:/trail/index.php";

            sendEmail($email,$nomeConta);
        } else {
            $msg="Email não valido";
            $destino = "location:recuperarSenha.php";
        }
    }

} else {
    $msg="Preencha com seu email corretamente!";
    $destino = "location:recuperarSenha.php";

}

// Função para enviar o email de recuperação
function sendEmail($email,$nomeConta){ 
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
    $mail->addAddress($email);
    
    $mail->isHTML(true);
    $mail->SMTPDebug = 3;  // Para debug mais detalhado
    $mail->Debugoutput = 'html';  // Output em formato HTML
    
    $mail->Subject = 'Recuperação de senha';
    $recuperacao = "http://localhost/trail/contas/recuperarSenha/recuperacao.php?email=$email";
    $mail->Body = "
                        Contas Trail:<br>
                        Alguem está tentando recuperar a senha do seu email <strong>$nomeConta</strong> <br>
                        Clique no link para recuperar sua senha: 
                        <a href='$recuperacao'> Recuperar senha </a>
                        <br><br>
                        <strong>Caso não seja você tantando mudar sua senha, ignorar este email!</strong>
                ";
    
    $mail->send();
}

$_SESSION["msg"] = $msg;
header($destino);
