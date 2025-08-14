<?php

@session_start();

$paginaAtual = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['codAdm'])
   || !$_SESSION['logado'] == true) {
   header("location:/trail/cadastros/cadastrarUsuario.php");

} else
if ($paginaAtual != 'contaAdm.php'){
   if(!$_SESSION['ativo']
   || $_SESSION['ativo'] != 1){
      header('location:/trail/contas/contaAdm.php');
   }
}

   // // Acessar nível do admin
   // $nivelAdmin = $_SESSION['nivel_admin'];

   // // Exemplo: permitir apenas admins master (nível 2)
   // if ($nivelAdmin < 2) {
   //    $msg = "Acesso restrito a administradores master.";
   //    exit;
   // }
