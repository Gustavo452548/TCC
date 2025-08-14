<!-- HEADER -->
<?php require("../servidor/header.php"); ?>
<?php require("../servidor/admLogado.php");
// somente ads de nivel 2 ou maior podem entrar
$nivelAdmin = $_SESSION['nivel'];
if ($nivelAdmin < 2) {
    $_SESSION['msg'] = "Acesso restrito a administradores de Nivel 2 ou superior.";
    header("location: ../index.php");
    exit;
}
?>

<!-- CONTEÚDO -->
<main>

    <div id="confirmBox" class="hidden">
        <div class="confirm-content">
            <div>
                <h2 class="logo"></h2>
            </div>
            <p id="msng"></p>
            <div>
                <button onclick="confirmYes()">Sim</button>
                <button onclick="confirmNo()">Não</button>
            </div>
        </div>
    </div>


    <div id="contentPesquisar">

        <div>
            <h1 class="titulo">USUÁRIOS</h1>
        </div>

        <div id="pesquisa">

            <div>
                <label for="nome">Nome:</label>
                <input type="text" name="nome" id="nome" placeholder="Nome do Usuário">
            </div>

            <div>
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" placeholder="Email Usuário">
            </div>

            <div>
                <label for="idU">ID:</label>
                <input type="number" name="idU" id="idU" placeholder="ID Usuário">
            </div>

            <div>
                <input type="hidden" name="ativo" value="0">
                <label for="ativo">Ativo:</label>
                <input id="ativo" type="checkbox" value="1" name="ativo" class="checkboxx" checked>
            </div>

            <div>
                <a href="pesquisarUsuario.php" class="limpar"><button type="button">&#128465;</button></a>
            </div>

            <input type="hidden" id="paginaAtual" value="1">

        </div>

    </div>

    <div id="retorno"></div>

</main>

<script>
    function carregarResultados(pagina = 1) {
        const nome = $('#nome').val();
        const email = $('#email').val();
        const idU = $('#idU').val();
        const ativo = $('#ativo').is(':checked') ? 1 : 0;
        const paginaAtual = $('#paginaAtual').val();

        // Atualiza o valor da página
        $('#paginaAtual').val(pagina);

        $.ajax({
            type: "GET",
            url: "/trail/pesquisar/act/pesquisarUsuario.act.php",
            data: {
                nome: nome,
                email: email,
                idU: idU,
                ativo: ativo,
                pagina: paginaAtual
            },
            success: function(response) {
                $('#retorno').html(response);
            }
        });
    }

    // Carregar os resultados ao carregar a página
    $(document).ready(function() {
        carregarResultados();

        // Atualiza a pesquisa quando qualquer filtro é alterado
        $('#nome, #email, #idU').on('input change', function() {
            carregarResultados();
        });
        $('#ativo').on('change', function() {
            carregarResultados();
        });

        // Paginação dinâmica
        $(document).on('click', '.paginacao a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            const params = new URLSearchParams(url.split('?')[1]);
            const pagina = params.get('pagina');
            carregarResultados(pagina);
        });
    });
</script>

<!-- FOOTER -->
<?php require("../servidor/footer.php"); ?>