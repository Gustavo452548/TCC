<?php
session_start();
require_once("connect.php");
require_once("functions.php");
require('header.php');

// verifica se o nivel do ADM é 3
if (!isset($_SESSION['nivel']) || $_SESSION['nivel'] != 3) {
    $_SESSION['msg'] = 'Você não tem permissão para acessar essa página!';
    header('location:/trail/index.php');
}

echo "<main>";

if (isset($_GET['id'])) {
    $idAdm = intval($_GET['id']);

    $sql = "SELECT * FROM administrador WHERE idAdm = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $idAdm);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin) {

        echo "<div id=confirmBox class=hidden>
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

        echo "<div class=content>";
        //informações do ADM
        echo "<h2>Aprovação de Administrador</h2>";
        echo "<div>";
        echo "<p><strong>Nome:</strong> {$admin['nomeAdm']}</p>";
        echo "<p><strong>Email:</strong> {$admin['emailAdm']}</p>";
        echo "<p><strong>CPF:</strong> {$admin['cpfAdm']}</p>";
        echo "<p><strong>Tel:</strong> {$admin['telAdm']}</p>";
        echo "<p><strong>Data de Nascimento:</strong> {$admin['dataNascAdm']}</p>";
        echo "</div>";

        echo '
        <form id="formAdm" method="post" action="aprovarAdm.act.php">
            <input type="hidden" name="codAdm" value="' . $idAdm . '">
            <input type="hidden" name="emailAdm" value="' . $admin['emailAdm'] . '">
            <input type="hidden" name="acao" id="acaoInput" value="">

            <h1>Nível de permissão do Administrador:</h1>
            <div class="niveis">
                <input type="radio" id="nivel1" name="nivelAdministrador" value="1" checked>
                <label for="nivel1">Nível 1</label>

                <input type="radio" id="nivel2" name="nivelAdministrador" value="2">
                <label for="nivel2">Nível 2</label>

                <input type="radio" id="nivel3" name="nivelAdministrador" value="3">
                <label for="nivel3">Nível 3</label>
            </div>

            <div class="btns">
                <button type="button" onclick="return confirmTrailAction(\'aprovar\')">APROVAR</button>
                <button type="button" onclick="return confirmTrailAction(\'rejeitar\')">REJEITAR</button>
            </div>
        </form>';
        echo "</div>";
    } else {
        echo "<p class=alerta>Administrador não encontrado.</p>";
    }

    $stmt->close();
} else {
    echo "<p class=alerta>ID do administrador não fornecido.</p>";
}

echo "</main>";
require('footer.php');
