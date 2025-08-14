<?php
@session_start();
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'modoClaro';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/trail/styles/style.css">
    <link rel="stylesheet" href="/trail/styles/styleHeader.css">
    <link rel="stylesheet" href="/trail/styles/styleFooter.css">
    <link rel="stylesheet" href="/trail/styles/styleResponsividade.css">

    <?php
    // Pega o style de acordo com a pagina atual
    $paginaAtual = basename($_SERVER['PHP_SELF']);

    // Pagina => style
    $estilos = [
        "adm.php"                   => "/trail/styles/stylePessoas.css",
        "aprovarAdm.php"            => "/trail/styles/styleAprovarAdm.css",
        "cadastrarDesaparecido.php" => "/trail/styles/styleCadastros.css",
        "cadastrarIndigente.php"    => "/trail/styles/styleCadastros.css",
        "cadastrarAdm.php"          => "/trail/styles/styleCadastros.css",
        "desaparecido.php"          => "/trail/styles/styleDetalhes.css",
        "indigente.php"             => "/trail/styles/styleDetalhes.css",
        "editarAdm.php"             => "/trail/styles/styleCadastros.css",
        "editarDesaparecido.php"    => "/trail/styles/styleCadastros.css",
        "editarIndigente.php"       => "/trail/styles/styleCadastros.css",
        "editarUsuario.php"         => "/trail/styles/styleCadastros.css",
        "registrarCaso.php"         => "/trail/styles/styleCadastros.css",
        "contaAdm.php"              => "/trail/styles/styleContaAdm.css",
        "contaUsuario.php"          => "/trail/styles/styleContaUsuario.css",
        "pesquisarIndigente.php"    => "/trail/styles/stylePesquisar.css",
        "pesquisarDesaparecido.php" => "/trail/styles/stylePesquisar.css",
        "pesquisarUsuario.php"      => "/trail/styles/stylePesquisar.css",
        "pesquisarAdm.php"          => "/trail/styles/stylePesquisar.css",
        "trail.php"                 => "/trail/styles/styleTrail.css",
        "usuario.php"               => "/trail/styles/stylePessoas.css",
        "cadastrarUsuario.php"      => "/trail/styles/styleCadastros2.css",
        "recuperarSenha.php"        => "/trail/styles/styleRecuperarSenha.css",
        "recuperacao.php"           => "/trail/styles/styleRecuperarSenha.css",
        "historicoLogs.php"         => "/trail/styles/styleHistorico.css",
        "index.php"                 => "/trail/styles/stylePrincipal.css"
    ];

    if (isset($estilos[$paginaAtual])) {
        echo "<link rel='stylesheet' href='{$estilos[$paginaAtual]}'>";
    }
    ?>


    <script src="/trail/javaScript/jquery.js"></script>
    <script src="/trail/javaScript/jquery.mask.js"></script>

    <title>Trail</title>
    <link rel="shortcut icon" href="/trail/imagens/icons/maoAzul.png" type="image/x-icon">

</head>
<!-- verifica qual é o tema da sessão -->

<body class="<?php echo $theme; ?>">

    <header <?php if (isset($_SESSION['nivel'])) {
                echo "class=nivel" . $_SESSION['nivel'];
            } ?>>

        <nav id="menu" class="open">

            <!-- Imagem da logo -->
            <a href="/trail/index.php" class="logo"></a>
            <!-- Botão de detalhes/cadastrar alguém -->
            <?php
            if (isset($_SESSION['codAdm']) && $_SESSION['codAdm'] != "") {
                echo '<button class="menuItem" id="btnCadastrar"> 
                    <p> Cadastrar Alguém </p> <div id="iCadastrar"></div>
                    </button>';
            } else {
                echo '<a class="menuItem" href=/trail/menu/informacoes.php> 
                    <p> Informações </p> <div id="iCadastrar"> </div>
                    </a>';
            }
            ?>
            <!-- Botão de procurar -->
            <button class="menuItem" id="btnPesquisarM">
                <p> Pesquisar </p>
                <div id="iPesq"></div>
            </button>

            <!-- Botão de Logar/conta -->
            <?php
            if (isset($_SESSION['codAdm']) && $_SESSION['codAdm'] != "") {
                echo "<a href=/trail/contas/contaAdm.php class=menuItem> 
                    <p> Conta  </p> 
                    <div id=iPerfil></div></a>";
            } else if (isset($_SESSION['codUser']) && $_SESSION['codUser'] != "") {
                echo "<a href=/trail/contas/contaUsuario.php class=menuItem> 
                    <p> Conta  </p> 
                    <div id=iPerfil></div></a>";
            } else {
                echo "<a href=/trail/cadastros/cadastrarUsuario class=menuItem> 
                    <p> Logar-se  </p> 
                    <div id=iPerfil></div></a>";
            }
            ?>
            <!-- Botão de Configurações -->
            <button class="menuItem" id="btnConfig">
                <p> Configurações </p>
                <div id="iConfig"></div>
            </button>

        </nav>

        <!-- Menu Cadastrar -->
        <nav id="cadastros" class="close">
            <a href="/trail/cadastros/cadastrarDesaparecido.php" class="menuItem">
                <p> Cadastrar Desaparecido </p>
            </a>
            <a href="/trail/cadastros/cadastrarIndigente.php" class="menuItem">
                <p> Cadastrar Indigente </p>
            </a>
        </nav>
        <!-- Menu Pesquisar -->
        <nav id="pesquisar" class="close">
            <a href="/trail/pesquisar/pesquisarDesaparecido.php" class="menuItem">
                <p> Desaparecido </p>
            </a>
            <a href="/trail/pesquisar/pesquisarIndigente.php" class="menuItem">
                <p> Indigente </p>
            </a>

            <?php
            if (isset($_SESSION["nivel"])) {
                if ($_SESSION["nivel"] >= 2) {
                    echo " <a href=/trail/pesquisar/pesquisarUsuario.php class=menuItem> <p>  Usuário </p></a>";
                    if ($_SESSION["nivel"] == 3) {
                        echo " <a href=/trail/pesquisar/pesquisarAdm.php class=menuItem> <p>  Administrador </p></a>";
                    }
                }
            }
            ?>

        </nav>

        <!-- Menu Configurações -->
        <nav id="configuracoes">
            <h1>Fonte</h1>
            <div>
                <button onclick="alterarTamanhoFonte('-')">Aa-</button>
                <span id="displayTamanho" style="margin: 0 10px;">normal</span>
                <button onclick="alterarTamanhoFonte('+')">Aa+</button>
            </div>


            <h1>Cor Tema</h1>
            <!-- Container do botão  do tema -->
            <div class="alternarTema">
                <!-- Checkbox oculto -->
                <input type="checkbox" id="alternar">
                <!-- Slider estilizado -->
                <label class="slider" for="alternar"></label>
            </div>

        </nav>
    </header>

    <div vw class="enabled">
        <div vw-access-button class="active"></div>
        <div vw-plugin-wrapper>
            <div class="vw-plugin-top-wrapper"></div>
        </div>
    </div>


    <?php
    if (isset($_SESSION["msg"])) {
        echo "<p id='msg' role='alert' aria-live='assertive'>";
        echo "$_SESSION[msg]";
        echo "</p>";
        unset($_SESSION['msg']);
    }
    ?>