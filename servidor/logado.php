<?php

@session_start();

ob_start();

if (
   !isset($_SESSION['logado'])
   || !$_SESSION['logado']
) {
   header("location:/trail/cadastros/cadastrarUsuario.php");
   $_SESSION['msg'] = 'Por favor, faça login antes de acessar essa página.';
}
