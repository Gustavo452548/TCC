<?php
require("../../servidor/connect.php");
// plugin email
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// informações
extract($_POST);
session_start();

var_dump($_POST);

if (!empty($senha) && !empty($senhaConfirm)) {
    if ($senha == $senhaConfirm) {
        $senha = password_hash($senha, PASSWORD_DEFAULT);
        // verifica se a nova senha é igual a antiga
        // se for um usuario
        $queryUser = mysqli_query($con, "SELECT * FROM `usuario` WHERE `emailUser` = '$email'");
        if ($queryUser && $queryUser->num_rows === 1) {
            $conta = mysqli_fetch_array($queryUser);
            
            if (password_verify($senha, $conta['senhaUser'])) {
                $msg = "A nova senha não pode ser igual a Senha Antiga!";
                $destino = "location:recuperarSenha.php";
            } else {
                $querySenha = "UPDATE `usuario` SET `senhaUser` = '$senha'   WHERE `emailUser` = '$email'";
                mysqli_query($con, $querySenha);

                $msg = "Senha Alterada com Sucesso!";
                $destino = "location:../../cadastros/cadastrarUsuario.php";
                sendEmail($email);
            }
        } else {
            // se for um adm
            $queryAdm = mysqli_query($con, "SELECT * FROM `administrador` WHERE `emailAdm` = '$email'");
            if ($queryAdm && $queryAdm->num_rows === 1) {
                $conta = mysqli_fetch_array($queryAdm);
                if (password_verify($senha, $conta['senhaAdm'])) {
                    $msg = "A nova senha não pode ser igual a Senha Antiga!";
                    $destino = "location:recuperarSenha.php";
                } else {
                    $querySenha = "UPDATE `administrador` SET `senhaAdm` = '$senha' WHERE `emailAdm` = '$email'";
                    mysqli_query($con, $querySenha);

                    $msg = "Senha Alterada com Sucesso!";
                    $destino = "location:../../cadastros/cadastrarUsuario.php";
                    sendEmail($email);
                }
            } else {
                $msg = "Email não encontrado no banco de dados!";
                $destino = "location:../../index.php";
            }
        }
    } else {
        $msg = "Confirme Corretamente a senha!";
        $destino = "location:recuperacao.php";
    }
} else {
    $msg = "Preencha todos os campos!";
    $destino = "location:recuperacao.php";
}

// Função para enviar o email de sucesso
function sendEmail($email){ 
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
    
    $mail->Subject = 'Senha Alterada com Sucesso!';
    $mail->Body = "
                        Contas Trail:<br>
                        <strong>Senha Redefinida com sucesso!</strong> <br>
                ";
    
    $mail->send();
}

$_SESSION["msg"] = $msg;
header($destino);