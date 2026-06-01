<?php

include_once('config.php');

if(isset($_POST['submit']))
{
    $nome = trim($_POST['nome']);

    $senha = password_hash(
        $_POST['senha'],
        PASSWORD_DEFAULT
    );

    $email = trim($_POST['email']);

    $telefone = trim($_POST['telefone']);

    $genero = $_POST['genero'];

    $data_nascimento = $_POST['data_nascimento'];

    $cidade = trim($_POST['cidade']);

    $estado = trim($_POST['estado']);

    $endereco = trim($_POST['endereco']);

    $stmt = $conexao->prepare(
        "INSERT INTO usuarios
        (nome, senha, email, telefone, genero,
        data_nascimento, cidade, estado, endereco)

        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssssss",
        $nome,
        $senha,
        $email,
        $telefone,
        $genero,
        $data_nascimento,
        $cidade,
        $estado,
        $endereco
    );

    $stmt->execute();

    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Cadastro | LOGIPRO</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="formulario.css">

</head>

<body>

<div class="container mt-5">

    <div class="card p-4 shadow">

        

        <h1 class="text-center mb-4">
            Formulário de Cadastro
        </h1>

        <form action="formulario.php" method="post">

            <input type="text"
                   name="nome"
                   class="form-control mb-3"
                   placeholder="Nome Completo"
                   minlength="3"
                   required>

            <input type="password"
                   name="senha"
                   class="form-control mb-3"
                   placeholder="Senha"
                   required>

            <input type="email"
                   name="email"
                   class="form-control mb-3"
                   placeholder="E-mail"
                   required>

            <input type="tel"
                   name="telefone"
                   class="form-control mb-3"
                   placeholder="Telefone"
                   required>

            <div class="mb-3">

                <label>
                    <input type="radio"
                           name="genero"
                           value="feminino"
                           required>

                    Feminino
                </label>

                <label class="ms-3">

                    <input type="radio"
                           name="genero"
                           value="masculino">

                    Masculino
                </label>

                <label class="ms-3">

                    <input type="radio"
                           name="genero"
                           value="outro">

                    Outro
                </label>

            </div>

            <input type="date"
                   name="data_nascimento"
                   class="form-control mb-3"
                   required>

            <input type="text"
                   name="cidade"
                   class="form-control mb-3"
                   placeholder="Cidade"
                   required>

            <input type="text"
                   name="estado"
                   class="form-control mb-3"
                   placeholder="Estado"
                   required>

            <input type="text"
                   name="endereco"
                   class="form-control mb-3"
                   placeholder="Endereço"
                   required>

            <input type="submit"
                   name="submit"
                   value="Cadastrar"
                   class="btn btn-success w-100">

        </form>

        <a href="home.html"
           class="btn btn-secondary mt-3">
            Voltar
        </a>

    </div>

</div>

</body>
</html>
