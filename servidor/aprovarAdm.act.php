<?php

session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require('connect.php');
require('functions.php');

extract($_POST);

var_dump($_POST);


if ($acao === 'aprovar') {

  if (isset($_POST["nivelAdministrador"])) {
    $nivel = $_POST["nivelAdministrador"];
    $sql = "UPDATE administrador SET ativoAdm = 1, nivelAdm = '$nivelAdministrador' WHERE idAdm = '$codAdm'";
  } else {
    $sql = "UPDATE administrador SET ativoAdm = 1 WHERE idAdm = '$codAdm'";
  }
  $query = "SELECT * FROM `administrador` WHERE `emailAdm` = '$emailAdm'";
  $res = mysqli_query($con,$query);
  $a = mysqli_fetch_assoc($res);
  // log no histórico
  registrarLog($con, $_SESSION['codAdm'], 'edicao', 'administrador', $a['idAdm'], "ativo=0", "ativo=1");

  // envia email
  require '../PHPMailer/src/PHPMailer.php';
  require '../PHPMailer/src/SMTP.php';
  require '../PHPMailer/src/Exception.php';

  $mail = new PHPMailer(true);
  $mail->isSMTP();
  $mail->Host = 'smtp.gmail.com';
  $mail->SMTPAuth = true;
  $mail->Username = 'trail.hope.tcc1@gmail.com';
  $mail->Password = 'kkmn rwby swqo kuef';
  $mail->SMTPSecure = 'tls';
  $mail->Port = 587;
  $mail->CharSet = 'UTF-8';

  $mail->setFrom('trail.hope.tcc1@gmail.com', 'Sistema Trail');
  $mail->addAddress($emailAdm);

  $mail->isHTML(true);
  $mail->SMTPDebug = 2; // ou 3 para mais detalhes
  $mail->Debugoutput = 'html';

  $mail->Subject = 'Novo admin aguardando aprovação';
  $mail->Body = "
          Sua conta foi <strong>Aprovada</strong> com administrador!<br>
          caso tenha alguma duvida entre em contato por este mesmo email.
      ";

  try {
    $mail->send();
  } catch (Exception $e) {
    echo "Erro ao enviar o e-mail: {$mail->ErrorInfo}";
  }
} else if ($acao === 'rejeitar') {
  require '../PHPMailer/src/PHPMailer.php';
  require '../PHPMailer/src/SMTP.php';
  require '../PHPMailer/src/Exception.php';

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
  $mail->addAddress($emailAdm);

  $mail->isHTML(true);
  $mail->SMTPDebug = 2; // ou 3 para mais detalhes
  $mail->Debugoutput = 'html';

  $mail->Subject = 'Rejeição Adm';
  $mail->Body = "
          Sua conta foi <strong>rejeitada</strong> com administrador!<br>
          caso tenha alguma duvida entre em contato por este mesmo email.
      ";

  try {
    $mail->send();
  } catch (Exception $e) {
    echo "Erro ao enviar o e-mail: {$mail->ErrorInfo}";
  }

  $sql = "DELETE FROM administrador WHERE idAdm = '$codAdm'";
  // log no histórico
  registrarLog($con, $_SESSION['codAdm'], 'exclusao', 'administrador', $id, "ativo=0","rejeitado");
}

if ($con->query($sql) === TRUE) {
  $msg = "Ação '$acao' realizada com sucesso!";
} else {
  $msg = "Erro: " . $con->error;
}

// fazendo update da msg na session e trocando de pag
$_SESSION['msg'] = $msg;

header("Location: ../pesquisar/pesquisarAdm.php");
