<?php
require("header.php");
require("admLogado.php");
require_once("connect.php");

// Verifica nível do admin
$nivelAdmin = $_SESSION['nivel'];
if ($nivelAdmin < 3) {
    $_SESSION['msg'] = "Acesso restrito a administradores de Nível 3.";
    header("location: ../index.php");
    exit;
}

// Quantidade por página
$limite = 20;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;
$offset = ($pagina - 1) * $limite;

// Filtros
$where = [];
if (!empty($_GET['acao'])) {
    $acao = mysqli_real_escape_string($con, $_GET['acao']);
    $where[] = "acao = '$acao'";
}
if (!empty($_GET['tabela'])) {
    $tabela = mysqli_real_escape_string($con, $_GET['tabela']);
    $where[] = "tabelaAfetada LIKE '%$tabela%'";
}
if (!empty($_GET['data_inicio'])) {
    $data_inicio = mysqli_real_escape_string($con, $_GET['data_inicio']);
    $where[] = "dataHora >= '$data_inicio 00:00:00'";
}
if (!empty($_GET['data_fim'])) {
    $data_fim = mysqli_real_escape_string($con, $_GET['data_fim']);
    $where[] = "dataHora <= '$data_fim 23:59:59'";
}
if (!empty($_GET['idAdm'])) {
    $idAdm = intval($_GET['idAdm']);
    $where[] = "idAdm = $idAdm";
}

$condicoes = implode(" AND ", $where);

// Consulta total para paginação
$sqlTotal = "SELECT COUNT(*) AS total FROM log_acoes";
if (!empty($condicoes)) {
    $sqlTotal .= " WHERE $condicoes";
}
$resTotal = mysqli_query($con, $sqlTotal);
$totalRegistros = mysqli_fetch_assoc($resTotal)['total'];
$totalPaginas = ceil($totalRegistros / $limite);

// Consulta paginada com filtros
$sql = "SELECT * FROM log_acoes";
if (!empty($condicoes)) {
    $sql .= " WHERE $condicoes";
}
$sql .= " ORDER BY dataHora DESC LIMIT $limite OFFSET $offset";
$queryL = mysqli_query($con, $sql);
?>

<main>

    <h2>Logs de Ações</h2>

    <!-- FILTRO -->
    <form method="get" id="filtroLogs">
        <label>Ação:
            <select name="acao">
                <option value="">Todas</option>
                <option value="cadastro" <?= ($_GET['acao'] ?? '') == 'cadastro' ? 'selected' : '' ?>>Cadastro</option>
                <option value="edicao" <?= ($_GET['acao'] ?? '') == 'edicao' ? 'selected' : '' ?>>Edição</option>
                <option value="exclusao" <?= ($_GET['acao'] ?? '') == 'exclusao' ? 'selected' : '' ?>>Exclusão</option>
                <option value="restauracao" <?= ($_GET['acao'] ?? '') == 'restauracao' ? 'selected' : '' ?>>Restauração</option>
                <option value="login" <?= ($_GET['acao'] ?? '') == 'login' ? 'selected' : '' ?>>Login</option>
                <option value="logout" <?= ($_GET['acao'] ?? '') == 'logout' ? 'selected' : '' ?>>Logout</option>
            </select>
        </label>

        <label>Admin ID: <input type="number" name="idAdm" value="<?= htmlspecialchars($_GET['idAdm'] ?? '') ?>"></label>
        <label>Tabela: <input type="text" name="tabela" value="<?= htmlspecialchars($_GET['tabela'] ?? '') ?>"></label>
        <label>Data Início: <input type="date" name="data_inicio" value="<?= htmlspecialchars($_GET['data_inicio'] ?? '') ?>"></label>
        <label>Data Fim: <input type="date" name="data_fim" value="<?= htmlspecialchars($_GET['data_fim'] ?? '') ?>"></label>

        <a href="historicoLogs.php"><button type="button">Limpar</button></a>
    </form>


    <!-- TABELA -->
    <?php if (mysqli_num_rows($queryL) > 0): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Admin</th>
                    <th>Ação</th>
                    <th>Tabela</th>
                    <th>ID Registro</th>
                    <th>Antes</th>
                    <th>Depois</th>
                    <th>Data/Hora</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($log = mysqli_fetch_assoc($queryL)) {
                    // pega os dados do adm para o nome
                    $query = mysqli_query($con, "SELECT * FROM administrador WHERE idAdm = '{$log['idAdm']}'");
                    $a = mysqli_fetch_assoc($query);

                    echo "<tr>";

                    // Coluna ID
                    echo "<td>" . htmlspecialchars($log['idAcao']) . "</td>";

                    // Coluna Admin
                    if ($a) {
                        echo "<td>" . htmlspecialchars($a['nomeAdm']) . " - " . htmlspecialchars($log['idAdm']) . "</td>";
                    } else {
                        echo "<td>Administrador não encontrado - " . htmlspecialchars($log['idAdm']) . "</td>";
                    }

                    // Coluna Ação
                    echo "<td>" . htmlspecialchars($log['acao']) . "</td>";

                    // Coluna Tabela
                    echo "<td>" . htmlspecialchars($log['tabelaAfetada']) . "</td>";

                    // Coluna ID Registro
                    echo "<td>" . htmlspecialchars($log['idRegistro']) . "</td>";

                    // Colunas Antes / Depois
                    if (!is_null($log['antes'])) {
                        echo "<td><span class='truncado'>" . nl2br(htmlspecialchars($log['antes'])) . "</span></td>";
                        echo "<td><span class='truncado'>" . nl2br(htmlspecialchars($log['depois'])) . "</span></td>";
                    } else {
                        echo "<td>NULL</td>";
                        echo "<td>NULL</td>";
                    }

                    // Coluna Data/Hora
                    echo "<td>" . htmlspecialchars($log['dataHora']) . "</td>";

                    // Coluna IP
                    echo "<td>" . htmlspecialchars($log['ipOrigem']) . "</td>";

                    echo "</tr>";
                }
                ?>

            </tbody>
        </table>

        <!-- PAGINAÇÃO -->
        <div class="paginacao">
            <?php
            // Mostrar "Primeira página"
            if ($pagina > 3) {
                $filtros = $_GET;
                $filtros['pagina'] = 1;
                $queryString = http_build_query($filtros);
                echo "<a href='?{$queryString}'>1</a>";
                if ($pagina > 4) {
                    echo "<span>...</span>";
                }
            }

            // Janela dinâmica: de $pagina -2 até $pagina +2
            $start = max(1, $pagina - 2);
            $end = min($totalPaginas, $pagina + 2);

            for ($i = $start; $i <= $end; $i++) {
                $filtros = $_GET;
                $filtros['pagina'] = $i;
                $queryString = http_build_query($filtros);

                $classe = ($i == $pagina) ? 'ativo' : '';

                echo "<a href='?{$queryString}' class='$classe'>$i</a>";
            }

            // Mostrar "Última página"
            if ($pagina < $totalPaginas - 2) {
                if ($pagina < $totalPaginas - 3) {
                    echo "<span>...</span>";
                }
                $filtros = $_GET;
                $filtros['pagina'] = $totalPaginas;
                $queryString = http_build_query($filtros);
                echo "<a href='?{$queryString}'>$totalPaginas</a>";
            }
            ?>
        </div>


    <?php else: ?>
        <p>Nenhum log encontrado com os filtros aplicados.</p>
    <?php endif; ?>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('filtroLogs');
        const inputs = form.querySelectorAll('input, select');

        inputs.forEach(function(input) {
            input.addEventListener('change', function() {
                form.submit();
            });
        });

        // Expandir/contrair colunas
        const truncados = document.querySelectorAll('.truncado');
        truncados.forEach(function(elem) {
            elem.addEventListener('click', function() {
                elem.classList.toggle('expandido');
            });
        });
    });
</script>


<?php require("footer.php"); ?>