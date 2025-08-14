    <footer>
        <div id="content-left">
            <h1>Pessoas</h1>
            <a href="/trail/pesquisar/pesquisarDesaparecido.php">Desaparecidos</a>
            <a href="/trail/pesquisar/pesquisarIndigente.php">Indigentes</a>
            <a href="/trail/menu/ajudadosTrail.php">Ajudados</a>
            <h1>Informações</h1>
            <a href="/trail/menu/informacoes.php">Gráficos</a>
            <a href="/trail/menu/contato.php">Contato</a> <!-- se não der tempo tirar -->
            <a href="/trail/menu/trail.php">Sobre Nós</a>
        </div>

        <div id="content-middle">
            <a href="/trail/menu/trail.php" class="logo"></a>
        </div>

        <div id="content-right">
            <h1>EMAIL:</h1>
            <p>trail.hope.tcc1@gmail.com</p>
            <h1>Telefone:</h1>
            <p>+999999999999</p>
            <h1>Social Mídia:</h1>
            <p>trail.hope.tcc1@gmail.com</p>
            <span>&copy; 2025 Trail. Todos os direitos reservados.</span>
        </div>
    </footer>


    <script src="/trail/javaScript/app.js"></script>
    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        new window.VLibras.Widget('https://vlibras.gov.br/app');

        if (localStorage.getItem('librasAtivo') === 'true') {
            const intervalo = setInterval(() => {
                const botao = document.querySelector('.vw-access-button');
                if (botao) {
                    botao.click();  // Abre o menu do VLibras
                    clearInterval(intervalo);
                }
            }, 500);
        }
    });
    </script>

</body>

</html>