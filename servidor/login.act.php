<?php

extract($_POST);

require('../servidor/connect.php');
require("functions.php");

session_start();

// Inicialização
$msg = "";
$destino = "location: /trail/cadastros/cadastrarUsuario.php";

//Proteção
$email = mysqli_real_escape_string($con, $email);
$senha = mysqli_real_escape_string($con, $senha);

if (!empty($email) && !empty($senha)) {
    // Tenta login como usuário
    $queryUser = mysqli_query($con, "SELECT * FROM `usuario` WHERE `emailUser` = '$email'");
    if ($queryUser && $queryUser->num_rows === 1) {
        $user = mysqli_fetch_assoc($queryUser);
        if (password_verify($senha, $user['senhaUser'])) {
            // guarda as informações na sessão
            $_SESSION['logado'] = true;
            $_SESSION['codUser'] = $user['idUser'];
            $msg = "Bem-vindo, " . $user['nome'];
            
            $destino = "location: ../index.php";
        } else {
            $msg = "Email ou senha incorretos.";
        }
    } else {
        // Tenta login como administrador
        $queryAdm = mysqli_query($con, "SELECT * FROM `administrador` WHERE `emailAdm` = '$email'");
        if ($queryAdm && $queryAdm->num_rows === 1) {
            $adm = mysqli_fetch_assoc($queryAdm);
            if (password_verify($senha, $adm['senhaAdm'])) {
                // guarda as informações na sessão
                $_SESSION['logado'] = true;
                $_SESSION['codAdm'] = $adm['idAdm'];
                $_SESSION['ativo'] = $adm['ativoAdm'];
                $_SESSION['nivel'] = $adm['nivelAdm'];

                // registra no historico
                registrarLog($con, $_SESSION['codAdm'], 'login', 'administrador', $_SESSION['codAdm']);

                $msg = "Bem-vindo, " . $adm['nomeAdm'];
                
                $destino = "location: ../index.php";
            } else {
                $msg = "Email ou senha incorretos.";
            }
        } else {
            $msg = "Email ou senha incorretos.";
        }
    }
} else {
    $msg = "Preencha os dois campos corretamente.";
}

$_SESSION['msg'] = $msg;
header($destino);
