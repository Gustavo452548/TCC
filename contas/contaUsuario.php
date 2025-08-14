<!-- HEADER -->
<?php require("../servidor/header.php"); 

    @session_start();
    require('../servidor/connect.php');
    // Buscando o usuario no banco de dados
    $query = mysqli_query( $con, "SELECT * FROM `usuario` WHERE `idUsuario` = $_SESSION[codUser]");
    $user = mysqli_fetch_assoc($query);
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

        <div class="content-left">

            <h1>USUÁRIO</h1>
            <div id="infoUser">
                <!-- Nome -->
                <div>
                    <h1>Nome:</h1>
                    <p> <?php echo $user['nomeUser'];?> </p>
                </div>

                <!-- Email -->
                <div>
                    <h1>Email:</h1>
                    <p> <?php echo $user['emailUser'];?> </p>
                </div>

                <!-- Telefone -->
                <div>
                    <h1>Telefone:</h1>
                    <p> <?php echo $user['telUser'];?> </p>
                </div>

                <!-- CPF -->
                <div>
                    <h1>CPF:</h1>
                    <p> <?php echo $user['cpfUser'];?> </p>
                </div>

                <!-- Data de Nascimento -->
                <div>
                    <h1>Data de Nascimento:</h1>
                    <p> <?php echo $user['dataNascUser'];?> </p>
                </div>

            </div>

            <div id="btns">
                <a href="../editar/editarUsuario.php?pag=conta&id=<?php echo $user['idUsuario'];?>"> Editar </a>
                <a href="#" onclick=" return confirmTrail('/trail/servidor/logout.php', 'sair', '<?php $user['nomeUser'] ?>', event)"> Sair </a>
            </div>

        </div>

        <div class="content-rigth">
            <div class="imagem">

            </div>
        </div>

    </main>

<!-- FOOTER -->
<?php require("../servidor/footer.php");?>