<?php
session_start();
include_once('config.php');

/* =========================
   VALIDAÇÃO DE SESSÃO
========================= */
if (!isset($_SESSION['email']) || !isset($_SESSION['senha'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}

$logado = $_SESSION['email'];

/* =========================
   BUSCA SEGURA
========================= */
$data = $_GET['search'] ?? '';

if (!empty($data)) {

    $sql = $conexao->prepare("
        SELECT * FROM usuarios
        WHERE id LIKE ?
        OR nome LIKE ?
        OR email LIKE ?
        ORDER BY id DESC
    ");

    $search = "%$data%";

    $sql->bind_param("sss", $search, $search, $search);

    $sql->execute();

    $result = $sql->get_result();

} else {

    $sql = "SELECT * FROM usuarios ORDER BY id DESC";

    $result = $conexao->query($sql);
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <!-- RESPONSIVIDADE -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FAVICON -->
    <link rel="icon" type="image/png" href="logo-SENAI.png">

    <title>CRUD de Usuários | LOGIPRO</title>

</head>

<body class="bg-light">

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-dark">

        <div class="container-fluid">

            <span class="navbar-brand">
                LOGIPRO
            </span>

            <a href="sair.php" class="btn btn-warning">
                Sair
            </a>

        </div>

    </nav>

    <!-- CONTAINER -->
    <div class="container mt-4">

        <!-- USUÁRIO LOGADO -->
        <h6>
            Bem-vindo,
            <u><?= htmlspecialchars($logado) ?></u>
        </h6>

        <!-- FORMULÁRIO DE BUSCA -->
        <form method="GET" class="d-flex gap-2 my-4">

            <input
                type="search"
                name="search"
                value="<?= htmlspecialchars($data) ?>"
                class="form-control w-25"
                placeholder="Pesquisar">

            <button class="btn btn-primary">
                Buscar
            </button>

        </form>

        <!-- TABELA RESPONSIVA -->
        <div class="table-responsive">

            <table class="table table-dark table-striped table-hover align-middle">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>NOME</th>
                        <th>EMAIL</th>
                        <th>TELEFONE</th>
                        <th>GENERO</th>
                        <th>NASCIMENTO</th>
                        <th>CIDADE</th>
                        <th>ESTADO</th>
                        <th>ENDEREÇO</th>
                        <th>AÇÕES</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0) { ?>

                        <?php while ($user = $result->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($user['id']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['nome']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['email']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['telefone']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['genero']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['data_nascimento']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['cidade']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['estado']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['endereco']) ?>
                                </td>

                                <td>

                                    <!-- BOTÃO EDITAR -->
                                    <a
                                        href="edit.php?id=<?= $user['id'] ?>"
                                        class="btn btn-primary btn-sm">

                                        Editar

                                    </a>

                                    <!-- BOTÃO EXCLUIR -->
                                    <a
                                        href="delete.php?id=<?= $user['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir este usuário?')">

                                        Excluir

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <!-- MENSAGEM SEM RESULTADOS -->
                        <tr>

                            <td colspan="10" class="text-center">

                                Nenhum usuário encontrado

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- LOGO COM ALT -->
    <div class="text-center mt-4 mb-3">

        

    </div>

</body>

</html>
