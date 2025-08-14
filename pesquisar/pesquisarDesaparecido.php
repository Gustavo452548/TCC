<!-- HEADER -->
<?php require("../servidor/header.php"); ?>
<?php require("../servidor/logado.php"); ?>

<!-- CONTEÚDO -->
<main>
    <?php
    if (isset($_SESSION['codAdm']) && $_SESSION['codAdm'] != 0) {
        echo "  <div id=confirmBox class=hidden>
        <div class=confirm-content>
            <div>
                <h2 class=logo></h2>
            </div>
            <p id=msng></p>
            <div>
                <button onclick=confirmYes()>Sim</button>
                <button onclick=confirmNo()>Não</button>
            </div>
        </div>
    </div>";
    }
    ?>


    <div id="contentPesquisar">

        <div>
            <h1 class="titulo">DESAPARECIDOS</h1>
        </div>

        <div id="pesquisa">
            <input type="hidden" id="paginaAtual" value="1">

            <div>
                <label for="txtPesq">Nome:</label>
                <input type="text" name="textoPesquisa" id="txtPesq" placeholder="Nome do desaparecido">
            </div>

            <div>
                <label for="filtroData">Desaparecimento:</label>
                <select id="filtroData">
                    <option value="">Todos</option>
                    <option value="esse_mes">Esse mês</option>
                    <option value="menos_6_meses">Menos de 6 meses</option>
                    <option value="mais_6_meses">Mais de 6 meses</option>
                    <option value="1_ano">Mais de 1 ano</option>
                    <option value="mais_2_anos">Mais de 2 anos</option>
                    <option value="mais_5_anos">Mais de 5 anos</option>
                    <option value="mais_10_anos">Mais de 10 anos</option>
                </select>
            </div>

            <div>
                <label for="filtroEstado">Estado:</label>
                <select id="filtroEstado">
                    <option value="">Todos os Estados</option>
                    <option value="AC">Acre</option>
                    <option value="AL">Alagoas</option>
                    <option value="AP">Amapá</option>
                    <option value="AM">Amazonas</option>
                    <option value="BA">Bahia</option>
                    <option value="CE">Ceará</option>
                    <option value="DF">Distrito Federal</option>
                    <option value="ES">Espírito Santo</option>
                    <option value="GO">Goiás</option>
                    <option value="MA">Maranhão</option>
                    <option value="MT">Mato Grosso</option>
                    <option value="MS">Mato Grosso do Sul</option>
                    <option value="MG">Minas Gerais</option>
                    <option value="PA">Pará</option>
                    <option value="PB">Paraíba</option>
                    <option value="PR">Paraná</option>
                    <option value="PE">Pernambuco</option>
                    <option value="PI">Piauí</option>
                    <option value="RJ">Rio de Janeiro</option>
                    <option value="RN">Rio Grande do Norte</option>
                    <option value="RS">Rio Grande do Sul</option>
                    <option value="RO">Rondônia</option>
                    <option value="RR">Roraima</option>
                    <option value="SC">Santa Catarina</option>
                    <option value="SP">São Paulo</option>
                    <option value="SE">Sergipe</option>
                    <option value="TO">Tocantins</option>
                </select>
            </div>

            <div>
                <button class="btnPesqA">Pesquisa Avançada</button>
            </div>

            <div>
                <a href="pesquisarDesaparecido.php" class="limpar"><button type="button">&#128465;</button></a>
            </div>

        </div>

    </div>

    <div class="pesqAvancada">

        <?php
        if (isset($_SESSION["nivel"]) && $_SESSION["nivel"] > 1) {
            echo "<div>";
            echo "<label for=historico> Ativo </label>";
            echo "<input id=historico class=checkboxx type=checkbox name=historico value=true>";
            echo "</div>";

            echo "<div>";
            echo "<label for=idd> ID </label>";
            echo "<input id=idd type=number name=idd placeholder=\"Num do Identificador\" >";
            echo "</div>";
        }
        ?>

        <!-- Endereço -->

        <div>
            <label for="rua">Rua:</label>
            <input type="text" name="rua" id="rua" placeholder="Rua">
        </div>

        <div>
            <label for="cidade">Cidade:</label>
            <input type="text" name="cidade" id="cidade" placeholder="cidade">
        </div>

        <div>
            <label for="bairro">Bairro:</label>
            <input type="text" name="bairro" id="bairro" placeholder="bairro">
        </div>

        <!-- aparência -->
        <div>
            <label for="mediaIdade">Média Idade:</label>
            <select id="mediaIdade">
                <option value="">Todas</option>
                <option value="0-7">0-7</option>
                <option value="8-12">8-12</option>
                <option value="13-16">13-16</option>
                <option value="17-18">17-18</option>
                <option value="19-25">19-25</option>
                <option value="26-25">26-35</option>
                <option value="36-55">36-55</option>
                <option value="56-60">56-60</option>
                <option value="60+">Mais de 60</option>
            </select>
        </div>

        <div>
            <div>
                <label for="altura">Média Altura:</label>
                <select id="altura">
                    <option value="">Todas</option>
                    <option value="-1m">Menos de 1m</option>
                    <option value="1m-1.20m">1m-1.20m</option>
                    <option value="1.21m-1.40m">1.21m-1.40m</option>
                    <option value="1.41m-1.60m">1.41m-1.60m</option>
                    <option value="1.61m-1.70m">1.61m-1.70m</option>
                    <option value="1.71m-1.80m">1.71m-1.80m</option>
                    <option value="1.81m-1.90m">1.81m-1.90m</option>
                    <option value="1.91m-2m">1.91m-2m</option>
                    <option value="+2m">Mais de 2m</option>
                </select>
            </div>
        </div>

        <div>
            <label for="genero">Gênero:</label>
            <select id="genero">
                <option value="">Todos</option>
                <option value="Masculino">Masculino</option>
                <option value="Feminino">Feminino</option>
                <option value="Outro">Outro</option>
            </select>
        </div>

        <div>
            <label for="corPele">Cor da Pele:</label>
            <select id="corPele">
                <option value="">Todas</option>
                <option value="Branca">Branca</option>
                <option value="Negra">Negra</option>
                <option value="Parda">Parda</option>
                <option value="Amarela">Amarela</option>
                <option value="Indígena">Indígena</option>
            </select>
        </div>

        <div>
            <label for="corolhos">Cor dos Olhos:</label>
            <select id="corOlhos">
                <option value="">Todos</option>
                <option value="Pretos">Preto</option>
                <option value="Castanhos">Castanho</option>
                <option value="Verdes">Verdes</option>
                <option value="Azuis">Azuis</option>
            </select>
        </div>

        <div>
            <label for="tipoCabelo">Tipo de Cabelo:</label>
            <select id="tipoCabelo">
                <option value="">Todos</option>
                <option value="Liso">Liso</option>
                <option value="Ondulado">Ondulado</option>
                <option value="Crespo">Crespo</option>
                <option value="Careca">Careca</option>
            </select>
        </div>

        <div>
            <label for="corCabelo">Cor do Cabelo:</label>
            <select id="corCabelo">
                <option value="">Todos</option>
                <option value="Preto">Preto</option>
                <option value="Castanho">Castanho</option>
                <option value="Loiro">Loiro</option>
                <option value="Ruivo">Ruivo</option>
                <option value="Grisalho">Grisalho</option>
                <option value="Outro">Outro</option>
            </select>
        </div>

    </div>

    <div id="retorno"></div>

</main>

<script>
    function carregarResultados(pagina = 1) {
        const texto = $('#txtPesq').val();
        const tempo = $('#filtroData').val();
        const estado = $('#filtroEstado').val();
        const historico = $('#historico').is(':checked') ? 1 : 0;

        const idd = $('#idd').val();
        const rua = $('#rua').val();
        const cidade = $('#cidade').val();
        const bairro = $('#bairro').val();

        const mediaIdade = $('#mediaIdade').val();
        const altura = $('#altura').val();
        const genero = $('#genero').val();
        const corPele = $('#corPele').val();
        const corOlhos = $('#corOlhos').val();
        const tipoCabelo = $('#tipoCabelo').val();
        const corCabelo = $('#corCabelo').val();

        const paginaAtual = $('#paginaAtual').val();

        // Atualiza o valor da página
        $('#paginaAtual').val(pagina);

        $.ajax({
            type: "GET",
            url: "/trail/pesquisar/act/pesquisarDesaparecido.act.php",
            data: {
                texto: texto,
                tempo: tempo, // Alterado para 'tempo' no lugar de 'filtroData'
                estado: estado,
                idd: idd,
                rua: rua,
                cidade: cidade,
                bairro: bairro,
                mediaIdade: mediaIdade,
                altura: altura,
                genero: genero,
                corPele: corPele,
                corOlhos: corOlhos,
                corCabelo: corCabelo,
                tipoCabelo: tipoCabelo,
                historico: historico,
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
        $('#txtPesq, #filtroData, #filtroEstado').on('input change', function() {
            carregarResultados();
        });

        $('#historico, #idd, #rua, #cidade, #bairro, #altura, #mediaIdade, #genero, #corPele, #corOlhos, #corCabelo, #tipoCabelo').on('change', function() {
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