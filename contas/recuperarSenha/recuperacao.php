<!-- HEADER -->
<?php require("../../servidor/header.php"); ?>
<?php extract($_GET); ?>

    <!-- CONTEÚDO -->
    <main>
        <form id="formRecp" action="recuperacao.act.php" method="post">
            <h1>Redefinir Senha</h1>
            <div class="input">
                <label for="senha">Nova senha:</label>
                <input id="senha" name="senha" type="password" placeholder="Senha" required>
            </div>
            
            <div class="input">
                <label for="senhaConfirm">Confirme a nova senha:</label>
                <input id="senhaConfirm" name="senhaConfirm" type="password" placeholder="Confirme a senha" required>
            </div>
            
            <input type="hidden" name="email" value="<?php echo $_GET['email'] ?>">

            
            <div class="logo"></div>
            <p>*Iremos redefinir a sua senha*</p>

            <button type="submit">Redefinir</button>
        </form>
    </main>

<!-- FOOTER -->
<?php require("../../servidor/footer.php");?>