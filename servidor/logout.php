<?php
require("connect.php");
require("functions.php");
session_start();

// --- cria um log no histórico caso seja adm--- //
if (isset($_SESSION["codAdm"]) && $_SESSION["ativo"] > 0) {
    registrarLog($con, $_SESSION['codAdm'], 'logout', 'administrador', $_SESSION['codAdm']);
}

// ----- reset nos dados da sessão ----- //
$_SESSION['logado'] = false;
$_SESSION['codAdm'] = "";
$_SESSION['codUser'] = "";

$_SESSION['nivel'] = 0;
$_SESSION['ativo'] = 0;

$_SESSION['msg'] = "Deslogado.";


// volta pro index
header("location:../cadastros/cadastrarUsuario.php");
