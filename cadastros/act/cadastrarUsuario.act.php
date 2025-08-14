<?php
require("../../servidor/connect.php");
extract($_POST);

session_start();

// Protegendo campos principais
$nomeUser = mysqli_real_escape_string($con, $nomeUser);
$emailUser = mysqli_real_escape_string($con, $emailUser);

if (isset($_POST['emailUser'])) {
    $query = "SELECT * FROM usuario WHERE emailUser = '$emailUser'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $msg="Email ja cadastrado! Ultilize outro.";
        $destino = "location:/trail/cadastros/cadastrarUsuario.php";
    } else {
        // Hash da senha antes de inserir no banco
        $senhaUser = password_hash($senhaUser, PASSWORD_BCRYPT);
        
        $queryUs = "INSERT INTO `usuario`(`nomeUser`, `dataNascUser`, `telUser`, `emailUser`, `senhaUser`, `cpfUser`)
            VALUES ('$nomeUser', '$dataNascUser', '$telUser', '$emailUser', '$senhaUser', '$cpfUser')";
        
        
        if (mysqli_query($con, $queryUs)) {
            $idUser = mysqli_insert_id($con);
            $_SESSION['codUser'] = $idUser;
            $_SESSION['logado'] = true;
            $_SESSION['ativo'] = 1;
            $_SESSION['msg'] = 'Usuário cadastrado com sucesso!';
        } else {
            $_SESSION['msg'] = 'Erro ao cadastrar usuário!';
        }
        
        $msg = "Cadastro de Usuario realizado com sucesso!";
        $destino = "location:/trail/index.php";
    
    }
}
$_SESSION['msg'] = $msg;
header($destino);