<!-- HEADER -->
<?php require("../servidor/header.php"); ?>

        <!-- CONTEÚDO -->
        <main>
            <div class="containerCadastroU" id="container">
            <div class="form-container sign-up-container">
                <form id="formCadastro" action="../cadastros/act/cadastrarUsuario.act.php" method="post" enctype="multipart/form-data">
                    <h1>Criar Conta</h1>
                    <!-- <div class="social-container">
                        <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social"><i class="fab fa-google-plus-g"></i></a>
                        <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                    </div> -->
                    <span>Use seu email para se cadastrar</span>
                    <input type="text" placeholder="Nome*" name="nomeUser" required/>
                    <label for="dn">Data de Nascimento:</label>
                    <input type="date" id="dn" placeholder="Data de Nascimento" name="dataNascUser" required/>
                    <input type="text" class="cpf" placeholder="CPF*" name="cpfUser" required/>
                    <input type="text" class="tel" placeholder="Telefone*" name="telUser" required/>
                    <input type="email" id="emailUser" placeholder="Email*" name="emailUser" required/>
                    <input type="password" placeholder="Senha*" name="senhaUser" required/>
                    <i class="bi bi-eye-fill" id="olhoCadastro" onclick="mostrarSenhaCadastro()"></i>
                    <a href="cadastrarAdm.php">*Criar conta de Administrador*</a>

                    <div id="erroEmail" style="color: red; margin-top: 10px;"></div>

                    <button>Criar Conta</button>
                </form>
            </div>
            <div class="form-container sign-in-container">
                <form action="../servidor/login.act.php" method="post">
                    <h1>Logar</h1>
                    <!-- <div class="social-container">
                        <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social"><i class="fab fa-google-plus-g"></i></a>
                        <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                    </div> -->
                    <span>Use sua conta</span>
                    <input type="email" placeholder="Email" name="email"/>
                    <input type="password" placeholder="Password" name="senha"/>
                    <i class="bi bi-eye-fill" id="olhoLogin" onclick="mostrarSenhaLogin()"></i>

                    <a href="../contas/recuperarSenha/recuperarSenha.php">Esqueceu sua senha?</a>
                    <button>Logar</button>
                </form>
            </div>
            <div class="overlay-container">
                <div class="overlay">
                    <div class="overlay-panel overlay-left">
                        <h1>Bem Vindo de Volta!</h1>
                        <p>Para se conectar preencha com suas informações</p>
                        <button class="ghost" id="signIn">Logar</button>
                    </div>
                    <div class="overlay-panel overlay-right">
                        <h1>Olá!</h1>
                        <p>Junte se ao projeto Trail, Cadastre-se!</p>
                        <button class="ghost" id="signUp">Criar Conta</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // ------ CADASTRO USUARIO -----//
        document.addEventListener('DOMContentLoaded', () => {
            const signUpButton = document.getElementById('signUp');
            const signInButton = document.getElementById('signIn');
            const container = document.getElementById('container');

            if (signUpButton && signInButton && container) {
                signUpButton.addEventListener('click', () => {
                    container.classList.add("right-panel-active");
                });

                signInButton.addEventListener('click', () => {
                    container.classList.remove("right-panel-active");
                });
            } else {
                console.error('Elementos não encontrados no DOM.');
            }
        });
    </script>

<!-- FOOTER -->
<?php require("../servidor/footer.php");?>