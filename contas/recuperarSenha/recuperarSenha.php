<!-- HEADER -->
<?php require("../../servidor/header.php"); ?>

    <!-- CONTEÚDO -->
    <main>
        <form id="formRecp" action="recuperarSenha.act.php" method="post">
            <h1>Recuperação de Senha</h1>
            <div class="input">
                <label for="email">Email Cadastrado</label>
                <input id="email" name="email" type="email" placeholder="exemploemail@gmail.com" required>
            </div>

            
            <div class="logo"></div>
            
            <p>*Iremos enviar um email para a recuperação da senha*</p>
            
            <button type="submit">Enviar</button>
        </form>
    </main>

<!-- FOOTER -->
<?php require("../../servidor/footer.php");?>